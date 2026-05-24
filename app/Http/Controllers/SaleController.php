<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Pawn;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('search');

        $salesQuery = Sale::with(['customer', 'items']);
        $pawnsQuery = Pawn::with(['customer', 'items']);

        // Filter by Status
        if ($status === 'active') {
            $pawnsQuery->whereIn('status', ['active', 'Active', 'ACTIVE']);
            $salesQuery->whereRaw('1 = 0');
        } elseif ($status === 'redeemed') {
            $pawnsQuery->whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED']);
            $salesQuery->whereRaw('1 = 0');
        }

        $sales = $salesQuery->get()->map(function($item) {
            $item->type = 'Sale';
            $item->reference = '#INV-' . str_pad($item->id, 8, '0', STR_PAD_LEFT);
            $item->amount = $item->net_amount;
            $item->date = $item->sale_date;
            return $item;
        });

        $pawns = $pawnsQuery->get()->map(function($item) {
            $item->type = 'Pawn';
            $item->reference = $item->ticket_no;
            $item->amount = $item->total_amount;
            // Prioritize redemption date for sorting and display in the Sale Register
            $item->date = ($item->status === 'redeemed' && $item->redeemed_at) ? $item->redeemed_at : $item->pawn_date;
            return $item;
        });

        $merged = $sales->concat($pawns);

        if ($search) {
            $merged = $merged->filter(function($item) use ($search) {
                $term = strtolower($search);
                return str_contains(strtolower($item->customer->name ?? ''), $term) || 
                       str_contains(strtolower($item->customer->phone ?? ''), $term) || 
                       str_contains(strtolower($item->reference), $term);
            });
        }

        $merged = $merged->sortByDesc('id');

        // Pagination
        $perPage = 15;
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

        return view('admin.sales.index', compact('transactions', 'status', 'search'));
    }

    public function create()
    {
        $customers = \App\Models\Customer::orderBy('name')->get();
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        return view('admin.sales.create', compact('customers', 'settings'));
    }

    public function show(Request $request, $id)
    {
        $type = $request->get('type', 'Sale');
        
        if ($type === 'Pawn') {
            $transaction = Pawn::with(['customer', 'items'])->find($id);
            if ($transaction) {
                // Calculate whole months due
                $months_due = (int) \Carbon\Carbon::parse($transaction->pawn_date)->diffInMonths(now());
                $interest_per_month = ($transaction->total_amount * $transaction->interest_rate) / 100;
                $transaction->months_due = $months_due;
                $transaction->total_interest_due = $months_due * $interest_per_month;
            }
        } else {
            $transaction = Sale::with(['customer', 'items'])->find($id);
            if ($transaction && $transaction->due_amount > 0) {
                $transaction->months_due = (int) \Carbon\Carbon::parse($transaction->sale_date)->diffInMonths(now());
            }
        }
        
        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        return view('admin.sales.show', [
            'transaction' => $transaction,
            'type' => $type,
            'id' => $id
        ]);
    }

    public function store(Request $request)
    {
        try {
            $sale = Sale::create([
                'customer_id' => $request->customer_id ?: null,
                'total_amount' => collect($request->items)->sum('total'),
                'discount' => 0,
                'net_amount' => $request->paid_amount + $request->due_amount,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $request->due_amount,
                'payment_status' => $request->due_amount > 0 ? ($request->paid_amount > 0 ? 'partial' : 'due') : 'paid',
                'sale_date' => $request->sale_date ?: now(),
            ]);

            foreach ($request->items as $item) {
                $sale->items()->create([
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'rate' => $item['rate'],
                    'total' => $item['total'],
                ]);
            }

            return response()->json(['success' => true, 'id' => $sale->id]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function updateTransaction(Request $request, $id)
    {
        $type = $request->get('type', 'Sale');
        try {
            \DB::beginTransaction();
            if ($type === 'Pawn') {
                $pawn = Pawn::findOrFail($id);
                $pawn->update([
                    'pawn_date' => $request->date ?? $pawn->pawn_date,
                    'total_amount' => $request->amount ?? $pawn->total_amount,
                    'status' => $request->status ?? $pawn->status,
                ]);
            } else {
                $sale = Sale::findOrFail($id);
                $sale->update([
                    'sale_date' => $request->date ?? $sale->sale_date,
                    'net_amount' => $request->amount ?? $sale->net_amount,
                    'paid_amount' => $request->amount ?? $sale->paid_amount,
                    'payment_status' => $request->status ?? $sale->payment_status,
                ]);
            }
            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Transaction updated successfully!']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request, $id)
    {
        $type = $request->get('type', 'Sale');
        try {
            \DB::beginTransaction();
            if ($type === 'Pawn') {
                $pawn = Pawn::findOrFail($id);
                // Delete associated payments
                $pawn->payments()->delete();
                // Delete associated items
                $pawn->items()->delete();
                // Delete pawn
                $pawn->delete();
            } else {
                $sale = Sale::findOrFail($id);
                // Delete associated items
                $sale->items()->delete();
                // Delete sale
                $sale->delete();
            }
            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Transaction deleted successfully!']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
