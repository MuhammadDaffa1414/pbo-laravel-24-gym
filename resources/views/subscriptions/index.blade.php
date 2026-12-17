@extends('layouts.app')

@section('title', 'Langganan - Gym Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Langganan Member</h3>
    <a href="{{ route('subscriptions.create') }}" class="btn btn-primary">+ Buat Langganan</a>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="active" @selected(request('status') === 'active')>Aktif</option>
            <option value="expired" @selected(request('status') === 'expired')>Expired</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary">Filter</button></div>
</form>

<div class="card">
    <table class="table table-hover mb-0">
        <thead><tr><th>Member</th><th>Paket</th><th>Mulai</th><th>Berakhir</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($subscriptions as $s)
            <tr>
                <td>{{ $s->member?->name ?? 'Member tidak ditemukan' }}<br><small class="text-muted">{{ $s->member?->member_code ?? '-' }}</small></td>
                <td>{{ $s->package?->name ?? '-' }}</td>
                <td>{{ $s->start_date->format('d/m/Y') }}</td>
                <td>{{ $s->end_date->format('d/m/Y') }}</td>
                <td>Rp {{ number_format($s->price, 0, ',', '.') }}</td>
                <td><span class="badge bg-{{ $s->status === 'active' ? 'success' : ($s->status === 'expired' ? 'warning' : 'secondary') }}">{{ $s->status }}</span></td>
                <td>
                    @if($s->status === 'active')
                    <form method="POST" action="{{ route('subscriptions.destroy', $s) }}" onsubmit="return confirm('Batalkan langganan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Batalkan</button>
                    </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada langganan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $subscriptions->links() }}</div>
@endsection
