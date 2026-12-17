@extends('layouts.app')

@section('title', 'Dashboard - Gym Management')

@section('content')
<h3 class="mb-4">Dashboard Admin</h3>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card text-center p-3"><div class="fs-3 fw-bold">{{ $stats['members'] }}</div><div class="text-muted">Total Member</div></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="fs-3 fw-bold text-success">{{ $stats['active_subscriptions'] }}</div><div class="text-muted">Langganan Aktif</div></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="fs-3 fw-bold text-primary">{{ $stats['checkins_today'] }}</div><div class="text-muted">Check-in Hari Ini</div></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="fs-3 fw-bold text-info">{{ $stats['members_inside'] }}</div><div class="text-muted">Di Dalam Gym</div></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="fs-3 fw-bold text-warning">{{ $stats['expiring'] }}</div><div class="text-muted">Habis ≤7 Hari</div></div></div>
    <div class="col-md-2"><div class="card text-center p-3"><div class="fs-3 fw-bold text-danger">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div><div class="text-muted">Total Pendapatan</div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header fw-bold">Check-in Terakhir</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Member</th><th>Code</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentCheckins as $c)
                    <tr>
                        <td>{{ $c->member?->name ?? 'Member tidak ditemukan' }}</td>
                        <td>{{ $c->member?->member_code ?? '-' }}</td>
                        <td>{{ $c->checked_in_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $c->checked_out_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td><span class="badge {{ $c->status === 'in' ? 'bg-success' : 'bg-secondary' }}">{{ $c->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada check-in.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header fw-bold">Langganan Hampir Habis</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Member</th><th>Paket</th><th>Berakhir</th></tr></thead>
                <tbody>
                @forelse($expiringSubs as $s)
                    <tr>
                        <td>{{ $s->member?->name ?? 'Member tidak ditemukan' }}</td>
                        <td>{{ $s->package?->name ?? '-' }}</td>
                        <td>{{ $s->end_date->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Tidak ada.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
