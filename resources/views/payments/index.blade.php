@extends('layouts.app')

@section('title', 'Pembayaran - Gym Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Pembayaran</h3>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Catat Pembayaran</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card text-center p-3"><div class="fs-4 fw-bold text-success">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div><div class="text-muted">Total Dibayar</div></div></div>
    <div class="col-md-4"><div class="card text-center p-3"><div class="fs-4 fw-bold text-warning">Rp {{ number_format($totalPending, 0, ',', '.') }}</div><div class="text-muted">Total Pending</div></div></div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Cari member" value="{{ request('q') }}"></div>
    <div class="col-md-2">
        <select name="method" class="form-select">
            <option value="">Semua Metode</option>
            <option value="cash" @selected(request('method') === 'cash')>Cash</option>
            <option value="transfer" @selected(request('method') === 'transfer')>Transfer</option>
            <option value="qris" @selected(request('method') === 'qris')>QRIS</option>
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="paid" @selected(request('status') === 'paid')>Lunas</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>

<div class="card">
    <table class="table table-hover mb-0">
        <thead><tr><th>Tanggal</th><th>Member</th><th>Paket</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($payments as $p)
            <tr>
                <td>{{ $p->paid_at->format('d/m/Y') }}</td>
                <td>{{ $p->member?->name ?? 'Member tidak ditemukan' }}<br><small class="text-muted">{{ $p->member?->member_code ?? '-' }}</small></td>
                <td>{{ $p->subscription?->package?->name ?? '-' }}</td>
                <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                <td>{{ strtoupper($p->method) }}</td>
                <td><span class="badge bg-{{ $p->status === 'paid' ? 'success' : 'warning' }}">{{ $p->status }}</span></td>
                <td>
                    <form method="POST" action="{{ route('payments.destroy', $p) }}" onsubmit="return confirm('Hapus pembayaran ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
