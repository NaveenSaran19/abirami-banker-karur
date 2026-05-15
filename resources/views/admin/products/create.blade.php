@extends('layouts.admin')

@section('title', 'Add Product')
@section('page_title', 'Add New Jewelry Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Product Details</h5>
            </div>
            <div class="card-body p-4">
                <form action="#" method="POST">
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium">Product Name</label>
                            <input type="text" class="form-control" placeholder="e.g. Traditional Gold Necklace" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium">Category</label>
                            <select class="form-select py-2 border-radius-8">
                                <option selected>Select Category</option>
                                <option value="1">Necklaces</option>
                                <option value="2">Rings</option>
                                <option value="3">Earrings</option>
                                <option value="4">Bracelets</option>
                                <option value="5">Bangles</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-medium">Purity (Karat)</label>
                            <select class="form-select py-2">
                                <option value="24">24K</option>
                                <option value="22" selected>22K</option>
                                <option value="18">18K</option>
                                <option value="14">14K</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-medium">Gold Weight (Grams)</label>
                            <div class="input-group">
                                <input type="number" step="0.001" class="form-control" placeholder="0.000">
                                <span class="input-group-text">g</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-medium">Base Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Product Description</label>
                            <textarea class="form-control" rows="4" placeholder="Enter product details, certifications, and special features..."></textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-medium">Product Image</label>
                            <input type="file" class="form-control">
                            <div class="form-text">Recommended size: 800x800px. Max 2MB.</div>
                        </div>
                        <div class="col-12">
                            <hr class="my-4">
                            <div class="d-flex justify-content-end gap-3">
                                <button type="button" class="btn btn-light px-4 border">Cancel</button>
                                <button type="submit" class="btn btn-primary px-5">Save Product</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
