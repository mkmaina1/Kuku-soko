@extends('layouts.starter')

@section('content')

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Veterinary Officers</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($veterinaries as $vet)
                    <tr>
                        <td>{{ $vet->name }}</td>
                        <td>{{ $vet->specialization }}</td>
                        <td>{{ $vet->location }}</td>
                        <td>
                            <span class="badge bg-success">Active</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No veterinary officers registered
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
