<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Transaction;
use App\Models\PawnItem;
use Carbon\Carbon;

class ReportController extends Controller
{


    public function pawn(Request $request)
    {
        $period = $request->get('period', 'all');
        $search = $request->get('search');
        $start = $request->get('start_date');
        $end = $request->get('end_date');

        $query = \App\Models\Pawn::with(['customer', 'items'])
            ->whereIn('status', ['active', 'Active', 'ACTIVE']);

        // Apply Search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('ticket_no', 'LIKE', "%{$search}%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('name', 'LIKE', "%{$search}%"));
            });
        }

        // Apply Filters
        $query->when($period === 'daily', fn($q) => $q->whereDate('pawn_date', now()))
              ->when($period === 'weekly', fn($q) => $q->whereBetween('pawn_date', [now()->startOfWeek(), now()->endOfWeek()]))
              ->when($period === 'monthly', fn($q) => $q->whereMonth('pawn_date', now()->month)->whereYear('pawn_date', now()->year))
              ->when($period === 'yearly', fn($q) => $q->whereYear('pawn_date', now()->year))
              ->when($period === 'custom' && $start && $end, fn($q) => $q->whereBetween('pawn_date', [$start, $end]));

        $pawns = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.pawn', compact('pawns', 'period', 'search'));
    }

    public function redemption(Request $request)
    {
        $period = $request->get('period', 'all');
        $search = $request->get('search');
        $start = $request->get('start_date');
        $end = $request->get('end_date');

        $query = \App\Models\Pawn::with(['customer', 'items', 'payments'])
            ->whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('ticket_no', 'LIKE', "%{$search}%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('name', 'LIKE', "%{$search}%"));
            });
        }

        $query->when($period === 'daily', fn($q) => $q->whereDate('updated_at', now()))
              ->when($period === 'weekly', fn($q) => $q->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()]))
              ->when($period === 'monthly', fn($q) => $q->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year))
              ->when($period === 'yearly', fn($q) => $q->whereYear('updated_at', now()->year))
              ->when($period === 'custom' && $start && $end, fn($q) => $q->whereBetween('updated_at', [$start, $end]));

        $pawns = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.redemption', compact('pawns', 'period', 'search'));
    }

    public function customerSummary(Request $request)
    {
        $search = $request->get('search');
        
        $query = \App\Models\Customer::withCount(['pawns as active_pawns' => function($q) {
            $q->whereIn('status', ['active', 'Active', 'ACTIVE']);
        }])->withCount(['pawns as redeemed_pawns' => function($q) {
            $q->whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED']);
        }]);

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.reports.customers', compact('customers', 'search'));
    }

    public function salesRegistry(Request $request)
    {
        $period = $request->get('period', 'all');
        $search = $request->get('search');
        $start = $request->get('start_date');
        $end = $request->get('end_date');

        $query = \App\Models\Sale::with(['customer', 'items']);

        if ($search) {
            $query->whereHas('customer', fn($q) => $q->where('name', 'LIKE', "%{$search}%"));
        }

        $query->when($period === 'daily', fn($q) => $q->whereDate('sale_date', now()))
              ->when($period === 'weekly', fn($q) => $q->whereBetween('sale_date', [now()->startOfWeek(), now()->endOfWeek()]))
              ->when($period === 'monthly', fn($q) => $q->whereMonth('sale_date', now()->month)->whereYear('sale_date', now()->year))
              ->when($period === 'yearly', fn($q) => $q->whereYear('sale_date', now()->year))
              ->when($period === 'custom' && $start && $end, fn($q) => $q->whereBetween('sale_date', [$start, $end]));

        $sales = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.sales', compact('sales', 'period', 'search'));
    }

    public function closedAccounts(Request $request)
    {
        $period = $request->get('period', 'all');
        $search = $request->get('search');

        $query = \App\Models\Pawn::with(['customer', 'payments'])
            ->whereIn('status', ['redeemed', 'Redeemed', 'REDEEMED']);

        if ($search) {
            $query->where('ticket_no', 'LIKE', "%{$search}%");
        }

        $pawns = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.closed', compact('pawns', 'period', 'search'));
    }

    public function dueAnalysis(Request $request)
    {
        $threshold = $request->get('threshold', 0);
        $today = now();
        
        // 1. Fetch Pawn Dues (Interest Analysis)
        $pawns = \App\Models\Pawn::with(['customer', 'items', 'payments'])
            ->whereIn('status', ['active', 'Active', 'ACTIVE'])
            ->get()
            ->map(function($p) use ($today) {
                $pawnDate = $p->pawn_date;
                $monthsPaid = $p->payments->where('payment_type', 'interest')->count();
                
                $monthsElapsed = 0;
                $tempDate = clone $pawnDate;
                
                while (true) {
                    $nextDueDate = (clone $tempDate)->addMonths($monthsElapsed + 1);
                    $overdueStartDate = (clone $nextDueDate)->addDay();
                    
                    if ($today->lt($overdueStartDate)) {
                        break;
                    }
                    $monthsElapsed++;
                    if ($monthsElapsed > 60) break;
                }
                
                $p->months_due = max(0, $monthsElapsed - $monthsPaid);
                $p->next_due_date = (clone $pawnDate)->addMonths($monthsPaid + 1);
                $p->overdue_start = (clone $p->next_due_date)->addDay();
                $p->interest_per_month = ($p->total_amount * $p->interest_rate / 100);
                $p->total_due_amount = $p->months_due * $p->interest_per_month;
                $p->type = 'Pawn';
                
                return $p;
            });

        // 2. Fetch Sale Dues (Credit Analysis)
        // Assumption: Overdue = sale_date + credit_days < today
        $sales = \App\Models\Sale::with(['customer', 'items'])
            ->where('due_amount', '>', 0)
            ->get()
            ->map(function($s) use ($today) {
                $s->next_due_date = $s->sale_date->addDays($s->credit_days);
                $s->overdue_start = (clone $s->next_due_date)->addDay();
                $s->is_overdue = $today->gt($s->next_due_date);
                
                // For threshold logic, we treat overdue sales as "1 month" due if past credit days
                $s->months_due = $s->is_overdue ? 1 : 0; 
                $s->total_due_amount = $s->due_amount;
                $s->interest_per_month = 0; // Sales don't have monthly interest here
                $s->type = 'Sale';
                $s->ticket_no = 'INV-' . str_pad($s->id, 6, '0', STR_PAD_LEFT);
                
                return $s;
            });

        // Combine and Filter
        $allDues = $pawns->concat($sales)
            ->filter(fn($item) => $item->months_due >= $threshold)
            ->sortByDesc('months_due');

        $page = $request->get('page', 1);
        $perPage = 15;
        $sliced = $allDues->slice(($page - 1) * $perPage, $perPage);
        $paginatedDues = new \Illuminate\Pagination\LengthAwarePaginator(
            $sliced->values(),
            $allDues->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $totalDueAmount = $allDues->sum('total_due_amount');
        $totalCount = $allDues->count();

        return view('admin.reports.due_analysis', [
            'pawns' => $paginatedDues,
            'threshold' => $threshold,
            'total_due_amount' => $totalDueAmount,
            'total_count' => $totalCount
        ]);
    }
}
