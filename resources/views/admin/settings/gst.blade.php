@extends('layouts.admin')

@section('title', 'GST Configuration')
@section('page_title', 'GST Master Configuration')

@section('content')
<div class="row g-4">
    <!-- GST Rates List -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <h5 class="mb-0 fw-bold">Configured GST Rates</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">Label</th>
                                <th class="py-3">Rate (%)</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Default</th>
                                <th class="pe-4 py-3 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4 fw-bold">Jewelry Standard</td>
                                <td>3%</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span></td>
                                <td><i class="fa-solid fa-circle-check text-primary"></i></td>
                                <td class="pe-4 text-end">
                                    <button class="btn btn-sm btn-icon hover-primary"><i class="fa-solid fa-pen"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-bold">General Goods</td>
                                <td>5%</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span></td>
                                <td></td>
                                <td class="pe-4 text-end">
                                    <button class="btn btn-sm btn-icon hover-primary"><i class="fa-solid fa-pen"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4 fw-bold">Exempted</td>
                                <td>0%</td>
                                <td><span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span></td>
                                <td></td>
                                <td class="pe-4 text-end">
                                    <button class="btn btn-sm btn-icon hover-primary"><i class="fa-solid fa-pen"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add New GST Rate -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <h5 class="mb-0 fw-bold">Add New Rate</h5>
            </div>
            <div class="card-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Rate Label</label>
                        <input type="text" class="form-control border-0 bg-light py-2" placeholder="e.g. Luxury Goods">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Tax Percentage (%)</label>
                        <div class="input-group">
                            <input type="number" class="form-control border-0 bg-light py-2" placeholder="0.00">
                            <span class="input-group-text border-0 bg-light">%</span>
                        </div>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="setDefault">
                        <label class="form-check-label small" for="setDefault">Set as default rate for billing</label>
                    </div>
                    <div class="d-grid">
                        <button type="button" class="btn btn-primary py-2 fw-bold shadow-sm rounded-3">Save Configuration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        color: #6c757d;
        border: none;
        transition: all 0.2s;
    }
    .hover-primary:hover { background: #e7f1ff; color: #0d6efd; }
</style>
@endsection
