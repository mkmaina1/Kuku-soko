@extends('layouts.starter')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Clients</h4>
        <a href="#" class="btn btn-info">Add Client</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Business</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="text-center">No clients found</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
