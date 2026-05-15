@extends('admin.reports.layout')

@section('title', 'Redeemed Report (அடகு முடிப்பு அறிக்கை)')
@section('report_title', 'Redeemed Report (அடகு முடிப்பு அறிக்கை)')
@section('report_icon', 'fa-solid fa-folder-closed')
@section('report_description', 'முழுமையாக முடிவடைந்த அடகு விவரங்கள் மற்றும் மீட்பு வரலாற்றின் பதிவேடு (Registry of closed pawns).')

@section('report_content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">முடிக்கப்பட்ட கணக்குகள் <small class="ms-1 opacity-50">Closed Account History</small></h6>
        <div class="col-md-4">
            <form action="{{ route('admin.reports.closed') }}" method="GET">
                <div class="input-group input-group-sm rounded-pill overflow-hidden border">
                    <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control bg-light border-0" placeholder="தேடுக (Search...)">
                </div>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table">
                <thead class="bg-light text-muted x-small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">சீட்டு எண் <br><small>Ticket ID</small></th>
                        <th class="py-3">வாடிக்கையாளர் <br><small>Customer</small></th>
                        <th class="py-3">அசல் <br><small>Principal</small></th>
                        <th class="py-3">மொத்த கட்டணம் <br><small>Total Paid</small></th>
                        <th class="py-3">முறை <br><small>Method</small></th>
                        <th class="pe-4 py-3 text-end">தேதி <br><small>Redemption Date</small></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pawns as $p)
                    @php
                        $totalPaid = $p->total_amount + $p->payments->where('payment_type', 'interest')->sum('amount');
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark x-small">{{ $p->ticket_no }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $p->customer->name ?? 'Unknown' }}</div>
                        </td>
                        <td>
                            <div class="small text-muted">₹{{ number_format($p->total_amount, 2) }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-success small">₹{{ number_format($totalPaid, 2) }}</div>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 fw-bold" style="font-size: 10px;">FULL SETTLEMENT</span>
                        </td>
                        <td class="pe-4 text-end text-muted small">{{ $p->updated_at->format('d M, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted small">முடிவடைந்த பதிவுகள் ஏதும் இல்லை (No closed records found).</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pawns->hasPages())
    <div class="card-footer bg-white border-0 py-3 px-4 border-top">
        {{ $pawns->links() }}
    </div>
    @endif
</div>

<style>
    .custom-table tbody td {
        padding: 1.1rem 0.75rem;
        border-bottom: 1px solid #f8fafc;
    }
</style>
@endsection
