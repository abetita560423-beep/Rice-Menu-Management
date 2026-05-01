@extends('layouts.app-bootstrap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><i class="bi bi-basket2-fill text-success me-1"></i>Rice Menu Management</h3>
    <a href="{{ route('rice-items.create') }}" class="btn btn-success">Add Rice Product</a>
</div>

<div class="card border-0 shadow-soft">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price/Kg</th>
                    <th>Stock (Kg)</th>
                    <th>Description</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riceItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ number_format($item->price_per_kg, 2) }}</td>
                        <td>{{ number_format($item->stock_quantity, 2) }}</td>
                        <td>{{ $item->description }}</td>
                        <td class="text-end">
                            <a href="{{ route('rice-items.edit', $item) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('rice-items.destroy', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this rice item?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No rice items yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
