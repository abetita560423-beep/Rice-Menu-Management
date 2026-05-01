@extends('layouts.app-bootstrap')

@section('content')
<div class="page-hero p-4 mb-4 shadow-soft">
    <h3 class="mb-1 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Rice Product</h3>
    <p class="mb-0">Update rice details, pricing, stock, and description.</p>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body p-4">
        <form action="{{ route('rice-items.update', $riceItem) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Rice Name</label>
                <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name', $riceItem->name) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Price per Kg</label>
                <input type="number" step="0.01" name="price_per_kg" class="form-control form-control-lg" value="{{ old('price_per_kg', $riceItem->price_per_kg) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Stock Quantity</label>
                <input type="number" step="0.01" name="stock_quantity" class="form-control form-control-lg" value="{{ old('stock_quantity', $riceItem->stock_quantity) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $riceItem->description) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('rice-items.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
