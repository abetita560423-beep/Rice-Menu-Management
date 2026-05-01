@extends('layouts.app-bootstrap')

@section('content')
<h3 class="mb-3"><i class="bi bi-cash-coin text-success me-1"></i>Payment Management</h3>

<div class="card border-0 shadow-soft">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Payment #</th>
                    <th>Order #</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Paid At</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>{{ $payment->order_id }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            <span class="badge {{ $payment->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $payment->status }}</span>
                        </td>
                        <td>{{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : '-' }}</td>
                        <td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('payments.edit', $payment) }}">Update</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
