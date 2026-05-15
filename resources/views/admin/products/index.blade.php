@extends('layouts.admin')

@section('title', 'Product List')
@section('page_title', 'Product List')

@section('content')
<div class="container-fluid px-0">
    <!-- Analytical Inventory Metrics -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                        <i class="fa-solid fa-gem fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Total Products</h6>
                        <h4 class="fw-bold text-dark mb-0">24 Items</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 me-3">
                        <i class="fa-solid fa-scale-balanced fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Total Weight</h6>
                        <h4 class="fw-bold text-dark mb-0">1,245.500g</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                        <i class="fa-solid fa-chart-line fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Inventory Value</h6>
                        <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>6.4M</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 me-3">
                        <i class="fa-solid fa-boxes-stacked fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small text-uppercase fw-bold mb-0">Stock Status</h6>
                        <h4 class="fw-bold text-dark mb-0">Healthy</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Ledger Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 py-4 px-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="input-group search-group border rounded-pill overflow-hidden">
                        <span class="input-group-text bg-white border-0 ps-3"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" class="form-control border-0 py-2" placeholder="Search inventory ledger...">
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-8 text-md-end d-flex justify-content-md-end gap-2 align-items-center">
                    <select class="form-select border-0 bg-light rounded-pill px-4 py-2 w-auto small fw-bold">
                        <option selected>All Categories</option>
                        <option>Necklace</option>
                        <option>Ring</option>
                        <option>Bangle</option>
                    </select>
                    <button type="button" class="btn btn-primary btn-sm px-4 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="fa-solid fa-plus me-2"></i> Add Item
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead class="bg-light text-muted small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 py-3" width="80">ID</th>
                            <th class="py-3">Asset Description</th>
                            <th class="py-3 text-center">Net Weight</th>
                            <th class="py-3 text-center">Current Rate</th>
                            <th class="py-3 text-end"><i class="fa-solid fa-indian-rupee-sign me-1"></i> Asset Valuation</th>
                            <th class="pe-4 py-3 text-end" width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="product-row">
                            <td class="ps-4 text-muted fw-bold small">#0001</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <i class="fa-solid fa-gem"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">Gold Necklace</div>
                                        <div class="text-muted x-small">Category: Necklace | 22K Hallmarked</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-3 fw-bold">10.000g</span>
                            </td>
                            <td class="text-center">
                                <div class="text-muted small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>5,000 / g</div>
                            </td>
                            <td class="text-end">
                                <div class="fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>50,000.00</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-icon hover-primary shadow-sm"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="btn btn-sm btn-icon hover-danger shadow-sm"><i class="fa-solid fa-trash-can"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr class="product-row">
                            <td class="ps-4 text-muted fw-bold small">#0002</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-success-subtle text-success rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <i class="fa-solid fa-ring"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">Gold Ring</div>
                                        <div class="text-muted x-small">Category: Ring | 22K Stone Studded</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-3 fw-bold">5.000g</span>
                            </td>
                            <td class="text-center">
                                <div class="text-muted small"><i class="fa-solid fa-indian-rupee-sign x-small me-1"></i>5,200 / g</div>
                            </td>
                            <td class="text-end">
                                <div class="fw-bold text-dark"><i class="fa-solid fa-indian-rupee-sign small me-1"></i>26,000.00</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-icon hover-primary shadow-sm"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="btn btn-sm btn-icon hover-danger shadow-sm"><i class="fa-solid fa-trash-can"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white border-0 py-4 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">Showing <span class="fw-bold text-dark">1 to 2</span> of <span class="fw-bold text-dark">24</span> Inventory Assets</div>
                <nav>
                    <ul class="pagination pagination-sm mb-0 custom-pagination gap-1">
                        <li class="page-item disabled"><a class="page-link rounded-pill px-3 border-0" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link rounded-pill px-3 border-0" href="#">1</a></li>
                        <li class="page-item"><a class="page-link rounded-pill px-3 border-0" href="#">2</a></li>
                        <li class="page-item"><a class="page-link rounded-pill px-3 border-0" href="#">3</a></li>
                        <li class="page-item"><a class="page-link rounded-pill px-3 border-0" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<style>
    .search-group .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .custom-table tbody td {
        padding: 1.2rem 0.75rem;
        border-bottom: 1px solid #f8fafc;
    }
    .product-row:hover {
        background-color: rgba(13, 110, 253, 0.01);
    }
    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        border: none;
        transition: all 0.2s;
    }
    .hover-primary:hover { background: #e0f2fe; color: #0284c7; transform: translateY(-2px); }
    .hover-danger:hover { background: #fee2e2; color: #dc2626; transform: translateY(-2px); }
    
    .custom-pagination .page-link {
        background: #f1f5f9;
        color: #64748b;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .custom-pagination .page-item.active .page-link {
        background-color: #0d6efd;
        color: #fff;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2);
    }
</style>
@endsection
@endsection
