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

    public function edit($id)
    {
        $pawn = Pawn::with(['customer', 'items'])->findOrFail($id);
        $customers = Customer::orderBy('id', 'asc')->get();
        $next_customer_id = Customer::count() + 1;
        
        return view('admin.pawn.edit', compact('pawn', 'customers', 'next_customer_id'));
    }

    public function update(Request $request, $id)
    {
        try {
            $pawn = Pawn::findOrFail($id);
            
            $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'pawn_date' => 'required|date',
                'ticket_no' => 'required|string|unique:pawns,ticket_no,' . $id,
                'total_interest' => 'required|numeric',
                'total_amount' => 'nullable|numeric',
                'items' => 'required|array|min:1',
                'items.*.product_name' => 'required|string',
                'items.*.weight' => 'required|numeric',
                'items.*.rate' => 'required|numeric',
                'items.*.total' => 'required|numeric',
                'items.*.interest' => 'required|numeric',
                'items.*.tenure' => 'required|integer',
            ]);

            \DB::beginTransaction();

            $totalAmount = $request->total_amount;
            if (!$totalAmount) {
                $totalAmount = 0;
                foreach ($request->items as $item) {
                    $totalAmount += $item['total'];
                }
            }

            // 1. Update pawn main record
            $pawn->update([
                'ticket_no' => $request->ticket_no,
                'customer_id' => $request->customer_id,
                'pawn_date' => $request->pawn_date,
                'total_amount' => $totalAmount,
                'total_interest' => $request->total_interest,
                'interest_rate' => $request->items[0]['interest'],
                'tenure_months' => $request->items[0]['tenure'],
            ]);

            // 2. Remove existing items and create new ones
            $pawn->items()->delete();
            
            foreach ($request->items as $item) {
                $pawn->items()->create([
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'] ?? 1,
                    'weight' => $item['weight'],
                    'rate' => $item['rate'],
                    'total' => $item['total'],
                ]);
            }

            \DB::commit();
            return response()->json([
                'success' => true, 
                'message' => 'Pawn entry updated successfully!',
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
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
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
            $itemIds = $request->item_ids;

            \DB::beginTransaction();

            if ($itemIds && is_array($itemIds) && count($itemIds) > 0) {
                // Partial Redemption Check
                $activeItemsCount = $pawn->items()->where('status', 'active')->count();
                if (count($itemIds) < $activeItemsCount) {
                    // Mark selected items as redeemed
                    $pawn->items()->whereIn('id', $itemIds)->update([
                        'status' => 'redeemed',
                        'redeemed_at' => now()
                    ]);

                    // Subtract the total of redeemed items from the pawn's principal
                    $redeemedPrincipal = $pawn->items()->whereIn('id', $itemIds)->sum('total');
                    $pawn->total_amount -= $redeemedPrincipal;
                    $pawn->notes = ($pawn->notes ? $pawn->notes . "\n" : "") . "Partial Redemption on " . now()->format('d/m/Y') . " for ₹" . $redeemedPrincipal;
                    $pawn->save();

                    \DB::commit();
                    return response()->json(['success' => true, 'message' => 'Selected items redeemed successfully!']);
                }
            }

            // Full Redemption (Either all items selected or no specific item IDs provided)
            $pawn->items()->update(['status' => 'redeemed', 'redeemed_at' => now()]);
            
            $pawn->update([
                'status' => 'redeemed',
                'redeemed_at' => now(),
                'pawn_date' => $request->pawn_date ?? $pawn->pawn_date,
                'tenure_months' => $request->tenure_months ?? $pawn->tenure_months,
                'interest_rate' => $request->interest_rate ?? $pawn->interest_rate,
                'notes' => $request->notes ?: 'Full Redemption'
            ]);

            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Pawn fully redeemed successfully!']);
        } catch (\Exception $e) {
            \DB::rollBack();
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
            $itemId = $request->get('item_id');

            $paymentDate = $request->get('payment_date', now());

            foreach ($months as $month) {
                PawnPayment::create([
                    'pawn_id' => $pawn->id,
                    'pawn_item_id' => $itemId ?: null,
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
            $itemId = $request->get('item_id');

            $payment = PawnPayment::where('pawn_id', $pawn->id)
                ->where('month_number', $month)
                ->where('payment_type', 'interest')
                ->when($itemId, function($query) use ($itemId) {
                    $query->where('pawn_item_id', $itemId);
                })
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

    public function recordPrincipalPayment(Request $request)
    {
        try {
            $pawn = Pawn::where('ticket_no', $request->ticket_no)->firstOrFail();
            $payAmount = (float)$request->amount;
            $itemId = $request->get('item_id');

            if ($payAmount <= 0) {
                return response()->json(['success' => false, 'message' => 'Invalid payment amount.']);
            }

            \DB::beginTransaction();

            // 1. Create a principal payment record
            \App\Models\PawnPayment::create([
                'pawn_id' => $pawn->id,
                'pawn_item_id' => $itemId ?: null,
                'amount' => $payAmount,
                'payment_date' => now(),
                'month_number' => null,
                'payment_type' => 'principal',
                'notes' => "Principal payment / அசல் செலுத்துகை: ₹" . number_format($payAmount, 2)
            ]);

            // 2. Reduce the principal
            if ($itemId) {
                // If specific item is provided, reduce ONLY that item's total
                $item = $pawn->items()->findOrFail($itemId);
                if ($payAmount > $item->total) {
                    return response()->json(['success' => false, 'message' => 'Payment amount cannot exceed the item principal.']);
                }
                $item->total = max(0, $item->total - $payAmount);
                $item->save();

                // Sync main pawn's total_amount as the sum of all its items
                $pawn->total_amount = $pawn->items()->sum('total');
            } else {
                // Otherwise, scale globally across all items
                if ($payAmount > $pawn->total_amount) {
                    return response()->json(['success' => false, 'message' => 'Payment amount cannot exceed current principal.']);
                }
                $pawn->total_amount = max(0, $pawn->total_amount - $payAmount);
                
                if ($pawn->total_amount > 0 && $pawn->items()->count() > 0) {
                    $oldSum = $pawn->items()->sum('total');
                    if ($oldSum > 0) {
                        $factor = $pawn->total_amount / $oldSum;
                        foreach ($pawn->items as $item) {
                            $item->update([
                                'total' => round($item->total * $factor, 2)
                            ]);
                        }
                    }
                }
            }

            $pawn->notes = ($pawn->notes ? $pawn->notes . "\n" : "") . "Principal reduced by ₹" . number_format($payAmount, 2) . " on " . now()->format('d/m/Y');
            $pawn->save();

            \DB::commit();

            return response()->json(['success' => true, 'message' => 'Principal payment recorded successfully!']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function undoPrincipalPayment(Request $request)
    {
        try {
            $pawn = Pawn::where('ticket_no', $request->ticket_no)->firstOrFail();
            $itemId = $request->get('item_id');

            $payment = \App\Models\PawnPayment::where('pawn_id', $pawn->id)
                ->where('payment_type', 'principal')
                ->when($itemId, function($query) use ($itemId) {
                    $query->where('pawn_item_id', $itemId);
                })
                ->latest('id')
                ->first();

            if ($payment) {
                \DB::beginTransaction();

                $refundAmount = $payment->amount;

                // 1. Restore the principal
                if ($itemId) {
                    $item = $pawn->items()->findOrFail($itemId);
                    $item->total += $refundAmount;
                    $item->save();

                    // Sync parent total_amount
                    $pawn->total_amount = $pawn->items()->sum('total');
                } else {
                    $pawn->total_amount += $refundAmount;
                    if ($pawn->total_amount > 0 && $pawn->items()->count() > 0) {
                        $newSum = $pawn->total_amount;
                        $oldSum = $pawn->items()->sum('total');
                        if ($oldSum > 0) {
                            $factor = $newSum / $oldSum;
                            foreach ($pawn->items as $item) {
                                $item->update([
                                    'total' => round($item->total * $factor, 2)
                                ]);
                            }
                        }
                    }
                }

                $pawn->notes = ($pawn->notes ? $pawn->notes . "\n" : "") . "Principal payment of ₹" . number_format($refundAmount, 2) . " undone on " . now()->format('d/m/Y');
                $pawn->save();

                // 2. Delete the payment record
                $payment->delete();

                \DB::commit();

                return response()->json(['success' => true, 'message' => 'Principal payment of ₹' . number_format($refundAmount, 2) . ' undone and balance restored!', 'refund_amount' => $refundAmount]);
            }

            return response()->json(['success' => false, 'message' => 'No principal payment record found to undo.'], 404);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function recordAdditionalLoan(Request $request)
    {
        try {
            $pawn = Pawn::where('ticket_no', $request->ticket_no)->firstOrFail();
            $addAmount = (float)$request->amount;
            $itemId = $request->get('item_id');

            if ($addAmount <= 0) {
                return response()->json(['success' => false, 'message' => 'Invalid additional loan amount.']);
            }

            \DB::beginTransaction();

            // 1. Adjust previously paid principal payments
            $principalPayments = \App\Models\PawnPayment::where('pawn_id', $pawn->id)
                ->where('payment_type', 'principal')
                ->when($itemId, function($query) use ($itemId) {
                    $query->where('pawn_item_id', $itemId);
                })
                ->get();

            $remainingToAdjust = $addAmount;
            $adjustedDetails = [];
            foreach ($principalPayments->sortByDesc('id') as $payment) {
                if ($remainingToAdjust <= 0) break;

                $paymentAmount = (float)$payment->amount;
                if ($paymentAmount <= 0) continue;

                if ($paymentAmount <= $remainingToAdjust) {
                    $remainingToAdjust -= $paymentAmount;
                    $payment->amount = 0;
                    $payment->notes = ($payment->notes ? $payment->notes . "\n" : "") . "Adjusted: ₹" . number_format($paymentAmount, 2) . " taken back as additional loan on " . now()->format('d/m/Y');
                    $payment->save();
                    $adjustedDetails[] = "₹" . number_format($paymentAmount, 2) . " from Payment #" . $payment->id;
                } else {
                    $payment->amount = $paymentAmount - $remainingToAdjust;
                    $payment->notes = ($payment->notes ? $payment->notes . "\n" : "") . "Adjusted: ₹" . number_format($remainingToAdjust, 2) . " taken back as additional loan on " . now()->format('d/m/Y');
                    $payment->save();
                    $adjustedDetails[] = "₹" . number_format($remainingToAdjust, 2) . " from Payment #" . $payment->id;
                    $remainingToAdjust = 0;
                }
            }

            // 2. Log a principal payment with negative amount representing drawdown (excess amount)
            // This ensures that the sum('amount') of principal payments perfectly decreases by the full additional loan amount.
            \App\Models\PawnPayment::create([
                'pawn_id' => $pawn->id,
                'pawn_item_id' => $itemId ?: null,
                'amount' => -$remainingToAdjust,
                'payment_date' => now(),
                'month_number' => null,
                'payment_type' => 'principal',
                'notes' => "Additional Loan / கூடுதல் கடன்: ₹" . number_format($addAmount, 2) . ($adjustedDetails ? " (Adjusted previous payments: " . implode(', ', $adjustedDetails) . ")" : "")
            ]);

            // 3. Increase the principal balance on the item and/or pawn
            if ($itemId) {
                $item = $pawn->items()->findOrFail($itemId);
                $item->total += $addAmount;
                $item->save();

                // Sync parent total_amount
                $pawn->total_amount = $pawn->items()->sum('total');
            } else {
                $pawn->total_amount += $addAmount;
                if ($pawn->total_amount > 0 && $pawn->items()->count() > 0) {
                    $newSum = $pawn->total_amount;
                    $oldSum = $pawn->items()->sum('total');
                    if ($oldSum > 0) {
                        $factor = $newSum / $oldSum;
                        foreach ($pawn->items as $item) {
                            $item->update([
                                'total' => round($item->total * $factor, 2)
                            ]);
                        }
                    }
                }
            }

            $pawn->notes = ($pawn->notes ? $pawn->notes . "\n" : "") . "Principal increased by ₹" . number_format($addAmount, 2) . " on " . now()->format('d/m/Y');
            $pawn->save();

            \DB::commit();

            return response()->json(['success' => true, 'message' => 'Additional loan recorded and principal balance updated successfully!']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function undoAdditionalLoan(Request $request)
    {
        try {
            $pawn = Pawn::where('ticket_no', $request->ticket_no)->firstOrFail();
            $itemId = $request->get('item_id');

            $payment = \App\Models\PawnPayment::where('pawn_id', $pawn->id)
                ->where('payment_type', 'principal')
                ->where('notes', 'like', 'Additional Loan / கூடுதல் கடன்%')
                ->when($itemId, function($query) use ($itemId) {
                    $query->where('pawn_item_id', $itemId);
                })
                ->latest('id')
                ->first();

            if ($payment) {
                \DB::beginTransaction();

                $notes = $payment->notes;
                
                // Parse the total additional loan amount from the notes (e.g. "Additional Loan / கூடுதல் கடன்: ₹1,500.00")
                $addAmount = 0.0;
                if (preg_match('/கூடுதல் கடன்: ₹([0-9,.]+)/u', $notes, $matches)) {
                    $addAmount = (float)str_replace(',', '', $matches[1]);
                }

                if ($addAmount <= 0) {
                    \DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Could not determine additional loan amount from payment notes.']);
                }

                // Parse previous adjusted payments from notes (e.g. "(Adjusted previous payments: ₹1,500.00 from Payment #15)")
                if (preg_match_all('/₹([0-9,.]+) from Payment #(\d+)/u', $notes, $adjustMatches, PREG_SET_ORDER)) {
                    foreach ($adjustMatches as $match) {
                        $adjVal = (float)str_replace(',', '', $match[1]);
                        $payId = (int)$match[2];

                        $adjPayment = \App\Models\PawnPayment::find($payId);
                        if ($adjPayment) {
                            $adjPayment->amount += $adjVal;
                            
                            // Remove the last line from the adjusted payment's notes
                            $lines = explode("\n", $adjPayment->notes);
                            if (count($lines) > 0) {
                                // Pop the last line if it matches "Adjusted:"
                                if (strpos(end($lines), 'Adjusted:') !== false) {
                                    array_pop($lines);
                                }
                                $adjPayment->notes = implode("\n", $lines);
                            }
                            $adjPayment->save();
                        }
                    }
                }

                // Restore/Decrease the item principal
                if ($itemId) {
                    $item = $pawn->items()->findOrFail($itemId);
                    $item->total = max(0, $item->total - $addAmount);
                    $item->save();

                    // Sync parent total_amount
                    $pawn->total_amount = $pawn->items()->sum('total');
                } else {
                    $pawn->total_amount = max(0, $pawn->total_amount - $addAmount);
                    if ($pawn->total_amount > 0 && $pawn->items()->count() > 0) {
                        $newSum = $pawn->total_amount;
                        $oldSum = $pawn->items()->sum('total');
                        if ($oldSum > 0) {
                            $factor = $newSum / $oldSum;
                            foreach ($pawn->items as $item) {
                                $item->update([
                                    'total' => round($item->total * $factor, 2)
                                ]);
                            }
                        }
                    }
                }

                $pawn->notes = ($pawn->notes ? $pawn->notes . "\n" : "") . "Additional loan of ₹" . number_format($addAmount, 2) . " undone on " . now()->format('d/m/Y');
                $pawn->save();

                // Delete the drawdown payment record
                $payment->delete();

                \DB::commit();

                return response()->json(['success' => true, 'message' => 'Additional loan of ₹' . number_format($addAmount, 2) . ' undone and balance restored!', 'refund_amount' => $addAmount]);
            }

            return response()->json(['success' => false, 'message' => 'No additional loan payment record found to undo.'], 404);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

