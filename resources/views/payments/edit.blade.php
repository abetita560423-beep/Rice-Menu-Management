@extends('layouts.app-bootstrap')

@section('content')
<div class="page-hero p-4 mb-4 shadow-soft">
    <h3 class="mb-1 fw-bold"><i class="bi bi-credit-card-2-front-fill me-2"></i>Update Payment #{{ $payment->id }}</h3>
    <p class="mb-0">Mark this order payment as paid or unpaid.</p>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body p-4">
        <div class="row mb-3">
            <div class="col-md-4"><strong>Order #:</strong> {{ $payment->order_id }}</div>
            <div class="col-md-4"><strong>Amount:</strong> {{ number_format($payment->amount, 2) }}</div>
            <div class="col-md-4"><strong>Current:</strong> {{ $payment->status }}</div>
        </div>

        <form action="{{ route('payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Payment Status</label>
                <select name="status" class="form-select form-select-lg" required>
                    <option value="Unpaid" @selected(old('status', $payment->status) === 'Unpaid')>Unpaid</option>
                    <option value="Paid" @selected(old('status', $payment->status) === 'Paid')>Paid</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success" type="submit">Save Changes</button>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
