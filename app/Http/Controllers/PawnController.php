<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Pawn;
use App\Models\PawnPayment;

class PawnController extends Controller
{
    public function create()
    {
        $customers = Customer::orderBy('id', 'asc')->get();
        $pawn_prefix = \App\Models\Setting::where('key', 'pawn_prefix')->value('value') ?? 'PWN-01';
        $next_customer_id = Customer::count() + 1;
        
        return view('admin.pawn.create', compact('customers', 'pawn_prefix', 'next_customer_id'));
    }

    public function store(Request $request)
    {
        try {
            \Log::info('Pawn Store Request:', $request->all());
            $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'pawn_date' => 'required|date',
                'ticket_no' => 'nullable|string|unique:pawns,ticket_no',
                'total_interest' => 'required|numeric',
                'total_amount' => 'nullable|numeric',
                'items' => 'required|array|min:1',
                'items.*.product_name' => 'required|string',
                'items.*.weight' => 'required|numeric',
                'items.*.rate' => 'required|numeric',
                'items.*.total' => 'required|numeric',
                'items.*.interest' => 'required|numeric',
                'items.*.tenure' => 'required|integer',
            ], [
                'ticket_no.unique' => 'This Ticket Number already exists. Please use a unique number.'
            ]);

            \DB::beginTransaction();

            $totalAmount = $request->total_amount;
            if (!$totalAmount) {
                $totalAmount = 0;
                foreach ($request->items as $item) {
                    $totalAmount += $item['total'];
                }
            }

            $prefix = \App\Models\Setting::where('key', 'pawn_prefix')->value('value') ?? 'PWN-';
            $totalCount = Pawn::count();
            
            // Handle empty ticket number string as null to trigger auto-generation
            $ticket_no = $request->ticket_no;
            if (empty($ticket_no)) {
                $ticket_no = $prefix . str_pad($totalCount + 1, 3, '0', STR_PAD_LEFT);
                // Ensure the auto-generated one is also unique (rare but possible collision)
                while (Pawn::where('ticket_no', $ticket_no)->exists()) {
                    $totalCount++;
                    $ticket_no = $prefix . str_pad($totalCount + 1, 3, '0', STR_PAD_LEFT);
                }
            }

            $pawn = Pawn::create([
                'ticket_no' => $ticket_no,
                'customer_id' => $request->customer_id,
                'pawn_date' => $request->pawn_date,
                'total_amount' => $totalAmount,
                'total_interest' => $request->total_interest,
                'interest_rate' => $request->items[0]['interest'],
                'tenure_months' => $request->items[0]['tenure'],
                'status' => 'active'
            ]);

            foreach ($request->items as $item) {
                $pawn->items()->create([
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'] ?? 1,
                    'weight' => $item['weight'],
                    'rate' => $item['rate'],
                    'total' => $item['total']
                ]);
            }

            \DB::commit();
            return response()->json([
                'success' => true, 
                'message' => 'Pawn entry saved successfully!',
                'id' => $pawn->id
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Pawn Store Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save pawn entry: ' . $e->getMessage()
            ], 500);
        }
    }

    public function redemption(Request $request)
    {
        $search = $request->query('ticket');
        $pawn = null;
        
        // Fetch all active pawns for the search dropdown
        $activePawns = Pawn::with('customer')
            ->where('status', 'active')
            ->latest()
            ->get();

        if ($search) {
            $pawn = Pawn::with(['customer', 'items'])
                ->where(function($q) use ($search) {
                    $q->where('ticket_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('customer', function($cq) use ($search) {
                          $cq->where('phone', 'LIKE', "%{$search}%")
                            ->orWhere('name', 'LIKE', "%{$search}%");
                      });
                })
                ->where('status', 'active')
                ->latest()
                ->first();
                
            if ($pawn) {
                // Calculate elapsed months for information only
                $days = $pawn->pawn_date->diffInDays(now());
                $pawn->months_elapsed = max(1, (int)ceil($days / 30));
                
                // Track interest payments
                $pawn->paid_months_count = $pawn->payments()->where('payment_type', 'interest')->count();
                $pawn->total_paid_interest = $pawn->payments()->where('payment_type', 'interest')->sum('amount');
                
                // Logic change: Redemption now includes ALL remaining contract interest
                $pawn->contract_remaining = max(0, $pawn->tenure_months - $pawn->paid_months_count);
                
                $pawn->monthly_interest_amount = ($pawn->total_amount * $pawn->interest_rate / 100);
                $pawn->interest_due = $pawn->monthly_interest_amount * $pawn->contract_remaining;
                
                $pawn->grand_total = $pawn->total_amount + $pawn->interest_due;
                $pawn->is_overdue = $pawn->months_elapsed > $pawn->tenure_months;
            }
        }

        return view('admin.pawn.redemption', compact('pawn', 'search', 'activePawns'));
    }

    public function redeem(Request $request, $id)
    {
        try {
            $pawn = Pawn::findOrFail($id);
            $pawn->update([
                'status' => 'redeemed',
                'redeemed_at' => now(),
                'pawn_date' => $request->pawn_date ?? $pawn->pawn_date,
                'tenure_months' => $request->tenure_months ?? $pawn->tenure_months,
                'interest_rate' => $request->interest_rate ?? $pawn->interest_rate,
                'notes' => $request->notes ?: 'Manual Redemption'
            ]);

            return response()->json(['success' => true, 'message' => 'Pawn redeemed successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function renew(Request $request, $id)
    {
        try {
            $pawn = Pawn::findOrFail($id);
            $oldPrincipal = $pawn->total_amount;
            $newPrincipal = $request->new_principal;
            
            // Calculate distribution factor if we have items
            $factor = $oldPrincipal > 0 ? ($newPrincipal / $oldPrincipal) : 1;

            // Start Transaction for data integrity
            \DB::beginTransaction();

            // 1. Update the items proportionally (Total and Rate)
            foreach ($pawn->items as $item) {
                $item->update([
                    'rate' => round($item->rate * $factor, 2),
                    'total' => round($item->total * $factor, 2)
                ]);
            }

            // 2. Update the main pawn record
            $pawn->update([
                'total_amount' => $newPrincipal,
                'pawn_date' => $request->new_date ?? now(),
                'tenure_months' => $request->new_tenure ?? $pawn->tenure_months,
                'interest_rate' => $request->new_rate ?? $pawn->interest_rate,
                'notes' => ($pawn->notes ? $pawn->notes . "\n" : "") . "Renewed on " . now()->format('d/m/Y') . ". Previous final was ₹" . $newPrincipal
            ]);

            \DB::commit();

            return response()->json(['success' => true, 'message' => 'Pawn and Items updated for new cycle!']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function recordInterestPayment(Request $request)
    {
        try {
            $pawn = Pawn::where('ticket_no', $request->ticket_no)->firstOrFail();
            $months = is_array($request->month_number) ? $request->month_number : [$request->month_number];
            $amountPerMonth = $request->amount / count($months);

            $paymentDate = $request->get('payment_date', now());

            foreach ($months as $month) {
                PawnPayment::create([
                    'pawn_id' => $pawn->id,
                    'amount' => $amountPerMonth,
                    'payment_date' => $paymentDate,
                    'month_number' => $month,
                    'payment_type' => 'interest',
                    'notes' => "Payment for Month " . $month . ($request->notes ? " - " . $request->notes : "")
                ]);
            }

            return response()->json(['success' => true, 'message' => count($months) . ' Month(s) interest payment recorded!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function undoInterestPayment(Request $request)
    {
        try {
            $pawn = Pawn::where('ticket_no', $request->ticket_no)->firstOrFail();
            $month = $request->month_number;

            $payment = PawnPayment::where('pawn_id', $pawn->id)
                ->where('month_number', $month)
                ->where('payment_type', 'interest')
                ->latest()
                ->first();

            if ($payment) {
                $payment->delete();
                return response()->json(['success' => true, 'message' => 'Interest payment for Month ' . $month . ' has been undone.']);
            }

            return response()->json(['success' => false, 'message' => 'Payment record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
