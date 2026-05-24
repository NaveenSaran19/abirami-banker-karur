<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = Customer::withCount(['pawns' => function($q) {
            $q->whereIn('status', ['active', 'Active', 'ACTIVE']);
        }])->withSum('sales', 'net_amount')->withSum('pawns', 'total_amount');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('id', 'LIKE', "%{$search}%");
            });
        }

        $customers = $query->paginate(15)->withQueryString();
        
        // Analytical Stats
        $stats = [
            'total' => Customer::count(),
            'new_month' => Customer::whereMonth('created_at', now()->month)->count(),
            'kyc_verified' => Customer::whereNotNull('kyc_no')->count(),
            'total_portfolio' => \App\Models\Pawn::whereIn('status', ['active', 'Active', 'ACTIVE'])->sum('total_amount'),
        ];
        
        $next_customer_id = Customer::count() + 1;
        
        return view('admin.customers.index', compact('customers', 'next_customer_id', 'search', 'stats'));
    }
    
    public function audit(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $status = $request->get('status', 'all');

        $salesQuery = $customer->sales()->with('items');
        $pawnsQuery = $customer->pawns()->with('items');

        // Apply Pawn Status Filters
        if ($status === 'active') {
            $pawnsQuery->whereIn('status', ['active', 'Active', 'ACTIVE']);
            $salesQuery->whereRaw('1 = 0'); // Hide sales when looking at active pawns
        } elseif ($status === 'redeemed') {
            $pawnsQuery->whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED']);
            $salesQuery->whereRaw('1 = 0'); // Hide sales when looking at redeemed pawns
        }

        $sales = $salesQuery->get()->map(function($item) {
            $item->type = 'Sale';
            $item->reference = '#INV-' . str_pad($item->id, 8, '0', STR_PAD_LEFT);
            $item->amount = $item->net_amount;
            $item->date = $item->sale_date;
            $item->pawn_status = 'N/A';
            return $item;
        });
        
        $pawns = collect();
        foreach ($pawnsQuery->with(['items', 'payments'])->get() as $pawn) {
            foreach ($pawn->items as $item) {
                $item->type = 'Pawn';
                $item->reference = $pawn->ticket_no;
                $item->date = $pawn->pawn_date;
                $item->tenure = $pawn->tenure_months ?: 12;
                $item->pawn_status = strtolower($pawn->status);
                
                // Compounding Logic (12-month cycles) specific to individual item principal
                $originalPrincipal = floatval($item->total);
                $rate = $pawn->interest_rate;
                $originalTenure = $pawn->tenure_months ?: 12;
                
                $start = $pawn->pawn_date;
                $due = now()->startOfDay();
                
                $totalMonthsElapsed = ($due->year - $start->year) * 12 + ($due->month - $start->month);
                if ($due->day < $start->day) {
                    $totalMonthsElapsed--;
                }
                $totalMonthsElapsed = max(0, $totalMonthsElapsed);
                
                $cycleMonths = $originalTenure;
                $cycles = (int)floor($totalMonthsElapsed / $cycleMonths);
                $compoundedPrincipal = $originalPrincipal;
                $cycleRate = ($rate * $cycleMonths) / 100;
                
                for ($i = 0; $i < $cycles; $i++) {
                    $compoundedPrincipal += ($compoundedPrincipal * $cycleRate);
                }
                
                $lastCycleDate = $start->copy()->addMonths($cycles * $cycleMonths);
                $remainingDays = max(0, $lastCycleDate->diffInDays($due));
                
                $isLeap = false;
                for ($y = $start->year; $y <= $due->year; $y++) {
                    if (($y % 4 == 0 && $y % 100 != 0) || ($y % 400 == 0)) {
                        $isLeap = true;
                        break;
                    }
                }
                $yearDays = $isLeap ? 366 : 365;
                $dailyRate = ($rate * 12) / $yearDays;
                $currentCycleInterest = ($compoundedPrincipal * ($dailyRate * $remainingDays)) / 100;
                
                $totalAccruedInterest = ($compoundedPrincipal - $originalPrincipal) + $currentCycleInterest;
                
                // Calculate paid months specifically for this product item
                $paidMonths = $pawn->payments()
                    ->where('payment_type', 'interest')
                    ->where(function($query) use ($item) {
                        $query->where('pawn_item_id', $item->id)
                              ->orWhereNull('pawn_item_id');
                    })
                    ->pluck('month_number')
                    ->toArray();

                // Compute paid amount specifically for this product item
                $parentTotal = floatval($pawn->total_amount);
                if ($parentTotal <= 0) {
                    $parentTotal = 1.0;
                }
                $itemRatio = floatval($item->total) / $parentTotal;
                
                $specificPaidAmount = $pawn->payments()
                    ->where('payment_type', 'interest')
                    ->where('pawn_item_id', $item->id)
                    ->sum('amount');
                    
                $globalPaidAmount = $pawn->payments()
                    ->where('payment_type', 'interest')
                    ->whereNull('pawn_item_id')
                    ->sum('amount') * $itemRatio;
                    
                $paidAmount = $specificPaidAmount + $globalPaidAmount;
                
                $remainingMonths = max(0, $originalTenure - count($paidMonths));
                $monthsDue = ($pawn->status === 'active' || $pawn->status === 'Active' || $pawn->status === 'ACTIVE')
                    ? max(0, $totalMonthsElapsed - count($paidMonths))
                    : 0;
                
                $pawns->push((object)[
                    'id' => $pawn->id,
                    'ticket_no' => $pawn->ticket_no,
                    'pawn_item_id' => $item->id,
                    'product_name' => $item->product_name,
                    'type' => 'Pawn',
                    'reference' => $pawn->ticket_no,
                    'date' => $pawn->pawn_date,
                    'tenure' => $originalTenure,
                    'pawn_status' => strtolower($pawn->status),
                    'amount' => $originalPrincipal,
                    'interest_rate' => $rate,
                    'paid_count' => count($paidMonths),
                    'remaining_months' => $remainingMonths,
                    'months_due' => $monthsDue,
                    'monthly_interest' => ($compoundedPrincipal * $rate) / 100,
                    'total_interest' => max(0, $totalAccruedInterest - $paidAmount),
                    'final_redemption' => $compoundedPrincipal + max(0, $totalAccruedInterest - $paidAmount),
                    'items' => collect([$item]) // Pass only this item's details for rendering
                ]);
            }
        }
        
        $merged = $sales->concat($pawns)->sortByDesc('date');

        // Manual Pagination
        $perPage = 10;
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $perPage;
        $paginatedItems = $merged->slice($offset, $perPage)->values();
        
        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems,
            $merged->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        // Calculate Totals from the full collection (not just paginated)
        $totalSaleAmount = $merged->where('type', 'Sale')->sum('amount');
        $totalPawnAmount = $merged->where('type', 'Pawn')->sum('amount');
        
        return view('admin.customers.audit', compact('customer', 'transactions', 'status', 'totalSaleAmount', 'totalPawnAmount'));
    }

    public function calculateInterest(Request $request)
    {
        $id = $request->get('id');
        $ticket = $request->get('ticket');

        if ($ticket) {
            $pawn = \App\Models\Pawn::where('ticket_no', $ticket)->first();
            if (!$pawn) {
                return redirect()->route('admin.customers.index')->with('error', 'Pawn ticket not found.');
            }
            $id = $pawn->customer_id;
        }

        if (!$id) {
            return redirect()->route('admin.customers.index')->with('error', 'Please select a customer first to view interest analysis.');
        }

        $customer = Customer::with(['pawns.items', 'pawns.payments'])->find($id);
        if (!$customer) {
            return redirect()->route('admin.customers.index')->with('error', 'Customer not found.');
        }
        $allPawns = $customer->pawns()
            ->whereIn('status', ['active', 'Active', 'ACTIVE', 'redeemed', 'Redeemed', 'REDEEMED'])
            ->get();
        
        $pawns = collect();
        foreach ($allPawns as $pawn) {
            foreach ($pawn->items as $item) {
                // Compute accurate principal payments made for this specific item
                $principalPaid = floatval($pawn->payments()
                    ->where('payment_type', 'principal')
                    ->where(function($query) use ($item) {
                        $query->where('pawn_item_id', $item->id)
                              ->orWhereNull('pawn_item_id');
                    })
                    ->sum('amount'));

                $currentPrincipal = floatval($item->total);
                $originalPrincipal = $currentPrincipal + $principalPaid;
                $rate = $pawn->interest_rate;
                $originalTenure = $pawn->tenure_months ?: 12;
                
                $now = now();
                $totalMonths = max(1, (int)$pawn->pawn_date->diffInMonths($now));
                $cycles = (int)floor($totalMonths / $originalTenure);
                
                $calculatedPrincipal = $currentPrincipal;
                $ratePerCycle = ($rate * $originalTenure) / 100;
                
                for ($i = 0; $i < $cycles; $i++) {
                    $calculatedPrincipal += ($calculatedPrincipal * $ratePerCycle);
                }
                
                $remainderMonths = $totalMonths % $originalTenure;
                $monthlyInterest = ($calculatedPrincipal * $rate) / 100;
                $remainderInterest = $monthlyInterest * $remainderMonths;
                
                $totalInterest = ($calculatedPrincipal - $currentPrincipal) + $remainderInterest;
                
                // Calculate paid months specifically for this product item
                $paidMonths = $pawn->payments()
                    ->where('payment_type', 'interest')
                    ->where(function($query) use ($item) {
                        $query->where('pawn_item_id', $item->id)
                              ->orWhereNull('pawn_item_id');
                    })
                    ->pluck('month_number')
                    ->toArray();

                // Compute paid amount specifically for this product item (scale global payments, take 100% of item-specific ones)
                $parentTotal = floatval($pawn->total_amount);
                if ($parentTotal <= 0) {
                    $parentTotal = 1.0;
                }
                $itemRatio = floatval($item->total) / $parentTotal;
                
                $specificPaidAmount = $pawn->payments()
                    ->where('payment_type', 'interest')
                    ->where('pawn_item_id', $item->id)
                    ->sum('amount');
                    
                $globalPaidAmount = $pawn->payments()
                    ->where('payment_type', 'interest')
                    ->whereNull('pawn_item_id')
                    ->sum('amount') * $itemRatio;
                    
                $paidAmount = $specificPaidAmount + $globalPaidAmount;
                
                // --- Granular Live Daily Prorated Interest Calculation ---
                $start = $pawn->pawn_date;
                $due = now()->startOfDay();
                
                $totalMonthsElapsed = ($due->year - $start->year) * 12 + ($due->month - $start->month);
                if ($due->day < $start->day) {
                    $totalMonthsElapsed--;
                }
                $totalMonthsElapsed = max(0, $totalMonthsElapsed);
                
                $cycleMonths = $originalTenure;
                $cycles = (int)floor($totalMonthsElapsed / $cycleMonths);
                $compoundedPrincipal = $originalPrincipal;
                $cycleRate = ($rate * $cycleMonths) / 100;
                
                for ($i = 0; $i < $cycles; $i++) {
                    $compoundedPrincipal += ($compoundedPrincipal * $cycleRate);
                }
                
                $lastCycleDate = $start->copy()->addMonths($cycles * $cycleMonths);
                $remainingDays = max(0, $lastCycleDate->diffInDays($due));
                
                $isLeap = false;
                for ($y = $start->year; $y <= $due->year; $y++) {
                    if (($y % 4 == 0 && $y % 100 != 0) || ($y % 400 == 0)) {
                        $isLeap = true;
                        break;
                    }
                }
                $yearDays = $isLeap ? 366 : 365;
                $dailyRate = ($rate * 12) / $yearDays;
                $currentCycleInterest = ($compoundedPrincipal * ($dailyRate * $remainingDays)) / 100;
                
                $totalAccruedInterest = ($compoundedPrincipal - $originalPrincipal) + $currentCycleInterest;
                $netInterestDue = max(0, $totalAccruedInterest - $paidAmount);
                
                // DYNAMIC MONTHLY INTEREST TIMELINE (ADUKU)
                $monthlySchedule = [];
                $cumulativeRemainingInterest = 0;
                $tenure = $pawn->tenure_months ?: 12;

                for ($m = 1; $m <= $tenure; $m++) {
                    // Start of Month $m
                    $monthStartDate = $pawn->pawn_date->copy()->addMonths($m - 1);
                    
                    // Sum principal payments made BEFORE Month $m start
                    $principalPaidBeforeMonth = floatval($pawn->payments()
                        ->where('payment_type', 'principal')
                        ->where(function($query) use ($item) {
                            $query->where('pawn_item_id', $item->id)
                                  ->orWhereNull('pawn_item_id');
                        })
                        ->where('payment_date', '<', $monthStartDate)
                        ->sum('amount'));

                    $outstandingPrincipalAtStart = max(0, $originalPrincipal - $principalPaidBeforeMonth);
                    $interestForMonth = ($outstandingPrincipalAtStart * $rate) / 100;
                    
                    $monthlySchedule[$m] = $interestForMonth;
                    
                    // Accumulate unpaid months to remaining interest
                    if (!in_array($m, $paidMonths)) {
                        $cumulativeRemainingInterest += $interestForMonth;
                    }
                }

                $isRedeemed = (strtolower($pawn->status) === 'redeemed' || strtolower($item->status ?? '') === 'redeemed');

                $pawns->push((object)[
                    'id' => $pawn->id,
                    'ticket_no' => $pawn->ticket_no,
                    'pawn_date' => $pawn->pawn_date,
                    'principal' => $isRedeemed ? 0 : $currentPrincipal, // True current uncompounded principal
                    'compounded_principal' => $isRedeemed ? 0 : $calculatedPrincipal, // Compounded fallback
                    'original_principal' => $originalPrincipal,
                    'principal_paid' => $isRedeemed ? $originalPrincipal : $principalPaid,
                    'rate' => $pawn->interest_rate,
                    'months' => $isRedeemed ? 0 : $totalMonths,
                    'monthly_interest' => $isRedeemed ? 0 : $monthlyInterest, // current latest interest
                    'total_interest' => $isRedeemed ? 0 : $totalInterest,
                    'grand_total' => $isRedeemed ? 0 : ($calculatedPrincipal + $remainderInterest),
                    'tenure' => $tenure,
                    'status' => $item->status ?? $pawn->status, // Use individual item status
                    'paid_months' => $paidMonths,
                    'paid_amount' => $paidAmount,
                    'items' => collect([$item]), // Single item collection for view compat
                    'monthly_schedule' => $monthlySchedule,
                    'remaining_interest_custom' => $isRedeemed ? 0 : $netInterestDue
                ]);
            }
        }

        $totalPrincipal = $pawns->sum('principal');
        $totalRemainingInterest = $pawns->sum('remaining_interest_custom');

        return view('admin.customers.interest_analysis', compact('customer', 'pawns', 'totalPrincipal', 'totalRemainingInterest'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:customers,phone,' . $request->id,
            'kyc_type' => 'nullable|string|max:50',
            'kyc_no' => 'nullable|string|max:50|unique:customers,kyc_no,' . $request->id,
        ];

        $request->validate($rules);

        $customer = Customer::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'phone' => $request->phone,
                'kyc_type' => $request->kyc_type,
                'kyc_no' => $request->filled('kyc_no') ? $request->kyc_no : null,
                'address' => $request->address,
            ]
        );

        return response()->json([
            'success' => true,
            'customer' => $customer,
            'message' => $request->id ? 'Customer updated successfully' : 'Customer added successfully'
        ]);
    }

    public function destroy($id)
    {
        try {
            $customer = Customer::withCount(['pawns' => function($q) {
                $q->whereIn('status', ['active', 'Active', 'ACTIVE']);
            }])->findOrFail($id);

            if ($customer->pawns_count > 0) {
                return response()->json([
                    'success' => false, 
                    'message' => "Cannot delete customer with {$customer->pawns_count} active pawn(s). Please close or redeem them first."
                ], 422);
            }

            $customer->delete();
            return response()->json(['success' => true, 'message' => 'Customer registry deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
