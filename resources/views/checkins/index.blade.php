@extends('layouts.app')

@section('title', 'Check-in - Gym Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Check-in Member</h3>
    <a href="{{ route('checkins.create') }}" class="btn btn-primary">+ Check-in Baru</a>
</div>

@if($inside->isNotEmpty())
<div class="card mb-4 border-success">
    <div class="card-header bg-success text-white fw-bold">Sedang di dalam gym ({{ $inside->count() }})</div>
    <div class="card-body">
        @foreach($inside as $c)
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <strong>{{ $c->member?->name ?? 'Member tidak ditemukan' }}</strong> <small class="text-muted">({{ $c->member?->member_code ?? '-' }})</small>
                <span class="text-muted ms-2">Masuk: {{ $c->checked_in_at->format('H:i') }}</span>
            </div>
            <form method="POST" action="{{ route('checkins.checkout', $c) }}">
                @csrf
                <button class="btn btn-sm btn-outline-success">Check-out</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endif

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input type="text" name="q" class="form-control" placeholder="Cari nama / kode member" value="{{ request('q') }}"></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="in" @selected(request('status') === 'in')>Masuk</option>
            <option value="out" @selected(request('status') === 'out')>Keluar</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>

<div class="card">
    <table class="table table-hover mb-0">
        <thead><tr><th>Member</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($checkins as $c)
            <tr>
                <td>{{ $c->member?->name ?? 'Member tidak ditemukan' }}<br><small class="text-muted">{{ $c->member?->member_code ?? '-' }}</small></td>
                <td>{{ $c->checked_in_at->format('d/m/Y H:i') }}</td>
                <td>{{ $c->checked_out_at?->format('d/m/Y H:i') ?? '-' }}</td>
                <td><span class="badge bg-{{ $c->status === 'in' ? 'success' : 'secondary' }}">{{ $c->status }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada check-in.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $checkins->links() }}</div>
@endsection
