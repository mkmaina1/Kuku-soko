@extends('layouts.starter')

@section('content')

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Registered Orders</h5>
        <a href="{{ route('orders.create') }}" class="btn btn-warning text-dark btn-sm">
            <i class="fas fa-plus"></i> Add Order
        </a>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order Name</th> <!-- Changed from Order ID -->
                    <th>Client</th>
                    <th>Agent</th>
                    <th>Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->name ?? 'N/A' }}</td> <!-- Show name/type -->
                        <td>{{ $order->client->name ?? 'N/A' }}</td>
                        <td>{{ $order->agent->name ?? 'N/A' }}</td>
                        <td>
                            @if($order->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($order->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-secondary">Cancelled</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No orders registered yet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
