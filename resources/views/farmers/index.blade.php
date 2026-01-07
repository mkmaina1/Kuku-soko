@extends('layouts.starter')

@section('content')

<div class="card shadow">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Registered Farmers</h5>
        <a href="{{ route('farmers.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Add Farmer
        </a>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Total Birds</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($farmers as $farmer)
                    <tr>
                        <td>{{ $farmer['name'] }}</td>
                        <td>{{ $farmer['location'] }}</td>
                        <td>{{ $farmer['birds'] }}</td>
                        <td>
                            @if($farmer['status'] === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No farmers registered yet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
