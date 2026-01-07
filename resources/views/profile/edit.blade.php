@extends('layouts.starter')

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">My Profile</h4>

    <div class="card col-md-6">
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                </div>

                <button class="btn btn-success">Update Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection
