@extends('layouts.starter')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Agents</h4>
        <a href="#" class="btn btn-primary">Add Agent</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Region</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="text-center">No agents available</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
