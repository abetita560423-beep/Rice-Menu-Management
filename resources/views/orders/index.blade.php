@extends('layouts.app-bootstrap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><i class="bi bi-receipt-cutoff text-success me-1"></i>Order Management</h3>
    <a href="{{ route('orders.create') }}" class="btn btn-success">Create New Order</a>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Created By</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->email }}</td>
                        <td>{{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            <span class="badge {{ optional($order->payment)->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ optional($order->payment)->status ?? 'Unpaid' }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                        <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
