<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gym Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@auth
<div class="d-flex">
    <div class="bg-dark text-white p-3" style="min-width:230px; min-height:100vh;">
        <h5 class="mb-4">💪 Gym Management</h5>
        <nav class="nav flex-column">
            <a class="nav-link text-white" href="{{ route('dashboard') }}">Dashboard</a>
            @if(auth()->user()->isAdmin())
                <a class="nav-link text-white" href="{{ route('members.index') }}">Member</a>
                <a class="nav-link text-white" href="{{ route('packages.index') }}">Paket</a>
                <a class="nav-link text-white" href="{{ route('subscriptions.index') }}">Langganan</a>
                <a class="nav-link text-white" href="{{ route('checkins.index') }}">Check-in</a>
                <a class="nav-link text-white" href="{{ route('payments.index') }}">Pembayaran</a>
            @endif
        </nav>
        <hr class="border-secondary">
        <div class="small text-white-50 mb-2">{{ auth()->user()->name }} ({{ auth()->user()->role }})</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Logout</button>
        </form>
    </div>
    <div class="flex-grow-1 p-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </div>
</div>
@else
    @yield('content')
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
