@extends('layouts.app-bootstrap')

@section('content')
<h3 class="mb-3">Profile Settings</h3>

<div class="row g-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Update Profile Information</h5>
                <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
                    @csrf
                    @method('PATCH')

                    <div class="col-md-6">
                        <label class="form-label" for="name">Name</label>
                        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-success">Save Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Update Password</h5>
                <form method="POST" action="{{ route('password.update') }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-4">
                        <label class="form-label" for="update_password_current_password">Current Password</label>
                        <input id="update_password_current_password" name="current_password" type="password" class="form-control" required>
                        @error('current_password', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="update_password_password">New Password</label>
                        <input id="update_password_password" name="password" type="password" class="form-control" required>
                        @error('password', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="update_password_password_confirmation">Confirm New Password</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-danger">Delete Account</h5>
                <p class="text-muted">This action is permanent. Please confirm your password to continue.</p>

                <form method="POST" action="{{ route('profile.destroy') }}" class="row g-3" onsubmit="return confirm('Are you sure you want to delete your account?');">
                    @csrf
                    @method('DELETE')

                    <div class="col-md-6">
                        <label class="form-label" for="delete_password">Password</label>
                        <input id="delete_password" name="password" type="password" class="form-control" required>
                        @error('password', 'userDeletion')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-danger">Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
