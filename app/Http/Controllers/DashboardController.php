<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Pawn;
use App\Models\PawnItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        $start = $request->get('start_date');
        $end = $request->get('end_date');

        $startDate = null;
        $endDate = null;

        if ($period === 'daily') {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
        } elseif ($period === 'weekly') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($period === 'monthly') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        } elseif ($period === 'yearly') {
            $startDate = now()->startOfYear();
            $endDate = now()->endOfYear();
        } elseif ($period === 'custom' && $start && $end) {
            $startDate = \Carbon\Carbon::parse($start)->startOfDay();
            $endDate = \Carbon\Carbon::parse($end)->endOfDay();
        }

        $saleFilter = function($q) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                return $q->whereBetween('sale_date', [$startDate, $endDate]);
            }
            return $q;
        };

        $pawnFilter = function($q) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                return $q->whereBetween('pawn_date', [$startDate, $endDate]);
            }
            return $q;
        };

        $stats = [
            'total_products' => Product::count(), // Catalog is usually global
            'total_customers' => Customer::count(), // Customers are global
            
            'total_sales_revenue' => Sale::where($saleFilter)->sum('paid_amount') + 
                                    \App\Models\PawnPayment::whereHas('pawn', $pawnFilter)->sum('amount') + 
                                    Pawn::whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED'])->where($pawnFilter)->sum('total_amount'),
            'total_sales_due' => Sale::where($saleFilter)->sum('due_amount'),
            'total_principal_paid' => \App\Models\PawnPayment::where('payment_type', 'principal')
                                    ->when($startDate && $endDate, function($q) use ($startDate, $endDate) {
                                        return $q->whereBetween('payment_date', [$startDate, $endDate]);
                                    })
                                    ->sum('amount'),
            
            'active_pawns' => Pawn::whereIn('status', ['active', 'Active', 'ACTIVE'])->count(),
            'redeemed_pawns' => Pawn::whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED', 'REDEEM', 'Redeem'])->where($pawnFilter)->count(),
            
            'in_product_value' => Pawn::whereIn('status', ['active', 'Active', 'ACTIVE'])->sum('total_amount'),
            'out_product_value' => Sale::where($saleFilter)->sum('paid_amount'),
            
            'total_interest_due' => Pawn::whereIn('status', ['active', 'Active', 'ACTIVE'])->withCount(['payments' => function($q) {
                $q->where('payment_type', 'interest');
            }])->get()->sum(function($p) {
                $elapsed = max(0, (int)$p->pawn_date->diffInMonths(now()));
                $dueMonths = max(0, $elapsed - $p->payments_count);
                return $dueMonths * (($p->total_amount * $p->interest_rate) / 100);
            }),
            
            'total_count' => Sale::where($saleFilter)->count() + Pawn::where($pawnFilter)->count(),
        ];

        $top_products = Product::take(3)->get();
        if ($top_products->isEmpty()) {
            // Fallback to most recent high-value pawn items from any status
            $top_products = PawnItem::latest()->take(5)->get()->map(function($item) {
                return (object)[
                    'name' => $item->product_name,
                    'weight' => $item->weight
                ];
            });
        }
        // Fetch recent sales and pawns, merge and sort them
        $recent_sales_list = Sale::with('customer')->latest()->take(5)->get()->map(function($item) {
            $item->type = 'Sale';
            $item->reference = '#INV-' . str_pad($item->id, 5, '0', STR_PAD_LEFT);
            $item->date_raw = $item->sale_date;
            return $item;
        });
        
        $recent_pawns_list = Pawn::with('customer')->latest()->take(5)->get()->map(function($item) {
            $item->type = 'Pawn';
            $item->reference = $item->ticket_no;
            $item->date_raw = $item->pawn_date;
            return $item;
        });

        $recent_transactions = $recent_sales_list->concat($recent_pawns_list)
            ->sortByDesc('date_raw')
            ->take(5);

        return view('admin.dashboard', compact('stats', 'recent_transactions', 'top_products'));
    }
}
