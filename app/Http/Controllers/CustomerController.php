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
        
        $pawns = $pawnsQuery->with('payments')->get()->map(function($item) {
            $item->type = 'Pawn';
            $item->reference = $item->ticket_no;
            $item->date = $item->pawn_date;
            $item->tenure = $item->tenure_months;
            $item->pawn_status = strtolower($item->status);
            
            // Compounding Logic (12-month cycles)
            $originalPrincipal = $item->total_amount;
            $rate = $item->interest_rate;
            $originalTenure = $item->tenure_months ?: 12;
            
            $now = now();
            $totalMonths = (int)$item->date->diffInMonths($now);
            $cycles = (int)floor($totalMonths / $originalTenure);
            
            $calculatedPrincipal = $originalPrincipal;
            $ratePerCycle = ($rate * originalTenure) / 100;
            
            for ($i = 0; $i < $cycles; $i++) {
                $calculatedPrincipal += ($calculatedPrincipal * $ratePerCycle);
            }
            
            // Remainder interest on the new base
            $remainderMonths = $totalMonths % originalTenure;
            $monthlyIntOnNewBase = ($calculatedPrincipal * $rate) / 100;
            $remainderInterest = $monthlyIntOnNewBase * $remainderMonths;
            
            $item->amount = $calculatedPrincipal; // This is the compounded principal
            $item->interest_due = ($calculatedPrincipal * $ratePerCycle * $cycles) + $remainderInterest; // This is illustrative
            
            $item->paid_months_list = $item->payments->where('payment_type', 'interest')->pluck('month_number')->toArray();
            $item->paid_count = count($item->paid_months_list);
            
            $item->final_redemption = $calculatedPrincipal + $remainderInterest;
            
            return $item;
        });
        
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
            $pawn = \App\Models\Pawn::where('ticket_no', $ticket)->firstOrFail();
            $id = $pawn->customer_id;
        }

        if (!$id) {
            abort(404, 'Customer or Ticket not specified');
        }

        $customer = Customer::with(['pawns.items', 'pawns.payments'])->findOrFail($id);
        $allPawns = $customer->pawns()
            ->whereIn('status', ['active', 'Active', 'ACTIVE', 'redeemed', 'Redeemed', 'REDEEMED'])
            ->get();
        
        $pawns = $allPawns->map(function($pawn) {
            $originalPrincipal = $pawn->total_amount;
            $rate = $pawn->interest_rate;
            $originalTenure = $pawn->tenure_months ?: 12;
            
            $now = now();
            $totalMonths = max(1, (int)$pawn->pawn_date->diffInMonths($now));
            $cycles = (int)floor($totalMonths / $originalTenure);
            
            $calculatedPrincipal = $originalPrincipal;
            $ratePerCycle = ($rate * originalTenure) / 100;
            
            for ($i = 0; $i < $cycles; $i++) {
                $calculatedPrincipal += ($calculatedPrincipal * $ratePerCycle);
            }
            
            $remainderMonths = $totalMonths % originalTenure;
            $monthlyInterest = ($calculatedPrincipal * $rate) / 100;
            $remainderInterest = $monthlyInterest * $remainderMonths;
            
            $totalInterest = ($calculatedPrincipal - $originalPrincipal) + $remainderInterest;
            
            return (object)[
                'id' => $pawn->id,
                'ticket_no' => $pawn->ticket_no,
                'pawn_date' => $pawn->pawn_date,
                'principal' => $calculatedPrincipal, // Compounded
                'original_principal' => $originalPrincipal,
                'rate' => $pawn->interest_rate,
                'months' => $totalMonths,
                'monthly_interest' => $monthlyInterest,
                'total_interest' => $totalInterest,
                'grand_total' => $calculatedPrincipal + $remainderInterest,
                'tenure' => $pawn->tenure_months,
                'status' => $pawn->status,
                'paid_months' => $pawn->payments()->where('payment_type', 'interest')->pluck('month_number')->toArray(),
                'paid_amount' => $pawn->payments()->where('payment_type', 'interest')->sum('amount'),
                'items' => $pawn->items
            ];
        });

        $totalPrincipal = $pawns->sum('principal');
        $totalRemainingInterest = $pawns->reduce(function($sum, $p) {
            $remainingM = $p->tenure - count($p->paid_months);
            return $sum + ($p->monthly_interest * $remainingM);
        }, 0);

        return view('admin.customers.interest_analysis', compact('customer', 'pawns', 'totalPrincipal', 'totalRemainingInterest'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'kyc_no' => 'nullable|unique:customers,kyc_no,' . $request->id,
        ]);

        $customer = Customer::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'phone' => $request->phone,
                'kyc_type' => $request->kyc_type,
                'kyc_no' => $request->kyc_no,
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
