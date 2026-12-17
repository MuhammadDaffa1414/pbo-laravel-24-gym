@extends('layouts.app')

@section('title', 'Dashboard Member - Gym Management')

@section('content')
<h3 class="mb-4">Halo, {{ $member?->name ?? auth()->user()->name }} 👋</h3>

@if($member && $member->activeSubscription())
    @php $sub = $member->activeSubscription(); @endphp
    <div class="alert alert-success">
        Membership aktif: <strong>{{ $sub->package->name }}</strong> — berlaku sampai
        <strong>{{ $sub->end_date->format('d/m/Y') }}</strong>
    </div>
@elseif($member)
    <div class="alert alert-warning">Anda belum memiliki langganan aktif. Silakan hubungi admin.</div>
@else
    <div class="alert alert-warning">Akun Anda belum tertaut ke data member. Hubungi admin.</div>
@endif

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Riwayat Langganan</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Paket</th><th>Mulai</th><th>Berakhir</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($mySubscriptions as $s)
                    <tr>
                        <td>{{ $s->package->name }}</td>
                        <td>{{ $s->start_date->format('d/m/Y') }}</td>
                        <td>{{ $s->end_date->format('d/m/Y') }}</td>
                        <td><span class="badge bg-{{ $s->status === 'active' ? 'success' : 'secondary' }}">{{ $s->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada langganan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-bold">Riwayat Check-in</div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($myCheckins as $c)
                    <tr>
                        <td>{{ $c->checked_in_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $c->checked_out_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td><span class="badge bg-{{ $c->status === 'in' ? 'success' : 'secondary' }}">{{ $c->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Belum ada check-in.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
