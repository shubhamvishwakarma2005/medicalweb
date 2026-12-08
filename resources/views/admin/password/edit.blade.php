@extends('layouts.admin')

@section('title', 'Change Password')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Change Administrator Password</h1>
        <p class="small text-muted mb-0">Update your login credentials for the CityCare Admin Console.</p>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="cc-card p-4">
                <form method="POST" action="{{ route('admin.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Current Password *</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">New Password *</label>
                        <input type="password" id="password" name="password" class="form-control" required minlength="8">
                        <div class="form-text small">Minimum 8 characters.</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8">
                    </div>

                    <button type="submit" class="btn btn-cc-primary">
                        <i class="fa-solid fa-key me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
