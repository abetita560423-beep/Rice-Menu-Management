@extends('layouts.app-bootstrap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><i class="bi bi-receipt me-1 text-success"></i>Order Details #{{ $order->id }}</h3>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="card border-0 shadow-soft mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Created By:</strong> {{ $order->user->email }}</div>
            <div class="col-md-4"><strong>Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</div>
            <div class="col-md-4"><strong>Total:</strong> <span class="badge text-bg-success">{{ number_format($order->total_amount, 2) }}</span></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Rice Name</th>
                    <th>Quantity (kg)</th>
                    <th>Price</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->riceItem->name }}</td>
                        <td>{{ number_format($item->quantity_kg, 2) }}</td>
                        <td>{{ number_format($item->price_per_kg, 2) }}</td>
                        <td>{{ number_format($item->total_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
