@extends('layouts.app-bootstrap')

@section('content')
<div class="page-hero p-4 p-md-5 mb-4 shadow-soft">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">Welcome to Rice Sales System</h2>
            <p class="mb-0">Manage products, orders, and payments in one clean and efficient workspace.</p>
        </div>
        <div class="col-md-4 mt-3 mt-md-0">
            <div class="row g-2 text-center">
                <div class="col-4">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <div class="fw-semibold">{{ $riceCount }}</div>
                        <small>Products</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <div class="fw-semibold">{{ $orderCount }}</div>
                        <small>Orders</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <div class="fw-semibold">{{ $paidCount }}</div>
                        <small>Paid</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-basket2-fill text-success me-1"></i>Rice Menu</h5>
                <p class="card-text text-muted">Manage products, price per kilogram, and stock.</p>
                <a href="{{ route('rice-items.index') }}" class="btn btn-success btn-sm">Open Rice Menu</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-receipt-cutoff text-success me-1"></i>Orders</h5>
                <p class="card-text text-muted">Create and review customer rice orders.</p>
                <a href="{{ route('orders.index') }}" class="btn btn-success btn-sm">Open Orders</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-soft h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-cash-coin text-success me-1"></i>Payments</h5>
                <p class="card-text text-muted">Track paid and unpaid order transactions.</p>
                <a href="{{ route('payments.index') }}" class="btn btn-success btn-sm">Open Payments</a>
            </div>
        </div>
    </div>
</div>
@endsection
