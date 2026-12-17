@extends('layouts.app')

@section('title', 'Login - Gym Management')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow" style="width: 400px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-1">💪 Gym Management</h3>
            <p class="text-center text-muted mb-4">Silakan login untuk melanjutkan</p>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</div>
@endsection
