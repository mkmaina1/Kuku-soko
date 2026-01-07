@extends('layouts.starter')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        <h5 class="mb-0">Orders Management</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Client</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#KS-0012</td>
                    <td>FreshMart</td>
                    <td>120 Chickens</td>
                    <td><span class="badge bg-info">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
