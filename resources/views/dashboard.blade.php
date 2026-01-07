@extends('layouts.starter')

@section('content')

{{-- Welcome Section --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-success text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">Welcome back, {{ Auth::user()->name }} 👋</h3>
                    <p class="mb-0">Manage poultry supply, farmers, and orders efficiently.</p>
                </div>
                <i class="fas fa-drumstick-bite fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row g-4">

    <div class="col-md-3">
        <div class="card shadow-sm text-white bg-success">
            <div class="card-body">
                <h5>Farmers</h5>
                <h2>{{ $farmers }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-white bg-primary">
            <div class="card-body">
                <h5>Agents</h5>
                <h2>{{ $agents }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-white bg-warning">
            <div class="card-body">
                <h5>Clients</h5>
                <h2>{{ $clients }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-white bg-info">
            <div class="card-body">
                <h5>Orders</h5>
                <h2>{{ $orders }}</h2>
            </div>
        </div>
    </div>

    {{-- Veterinaries --}}
    <div class="col-md-3">
        <div class="card shadow-sm text-white bg-dark">
            <div class="card-body">
                <h5>Veterinaries</h5>
                <h2>{{ $veterinaries }}</h2>
            </div>
        </div>
    </div>

</div>


{{-- Orders Graph --}}
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Weekly Orders Overview</h5>
            </div>
            <div class="card-body">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Chicken Cards --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">Poultry Status</h6>
            </div>
            <div class="card-body">
                <p><i class="fas fa-egg text-success"></i> Layers: <strong>560</strong></p>
                <p><i class="fas fa-drumstick-bite text-warning"></i> Broilers: <strong>420</strong></p>
                <p><i class="fas fa-warehouse text-info"></i> Stock Ready: <strong>780</strong></p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('ordersChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{
            label: 'Orders',
            data: [12,19,8,15,22,30,25],
            borderWidth: 2,
            fill: false
        }]
    }
});
</script>
@endpush
