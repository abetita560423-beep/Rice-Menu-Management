@extends('layouts.app-bootstrap')

@section('content')
<div class="page-hero p-4 mb-4 shadow-soft">
    <h3 class="mb-1 fw-bold"><i class="bi bi-cart-plus-fill me-2"></i>Create New Order</h3>
    <p class="mb-0">Pick rice items and enter quantity in kilograms.</p>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body p-4">
        <form action="{{ route('orders.store') }}" method="POST" class="row g-3">
            @csrf
            @foreach ($riceItems as $index => $item)
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>{{ $item->name }}</strong>
                            <span class="badge text-bg-success">{{ number_format($item->price_per_kg, 2) }}/kg</span>
                        </div>
                        <small class="text-muted d-block mb-2">Stock: {{ number_format($item->stock_quantity, 2) }} kg</small>
                        <input type="hidden" name="items[{{ $index }}][rice_item_id]" value="{{ $item->id }}">
                        <label class="form-label">Quantity (kg)</label>
                        <input type="number" step="0.01" min="0" name="items[{{ $index }}][quantity_kg]" value="{{ old('items.'.$index.'.quantity_kg', 0) }}" class="form-control">
                    </div>
                </div>
            @endforeach

            <div class="col-12 d-flex gap-2">
                <button class="btn btn-success" type="submit">Save Order</button>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
