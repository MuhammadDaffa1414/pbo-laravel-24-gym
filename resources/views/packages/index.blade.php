@extends('layouts.app')

@section('title', 'Paket - Gym Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Paket Membership</h3>
    <a href="{{ route('packages.create') }}" class="btn btn-primary">+ Tambah Paket</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead><tr><th>Nama</th><th>Tipe Plan</th><th>Durasi</th><th>Harga</th><th>Jumlah Langganan</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($packages as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td><span class="badge bg-{{ ($p->plan_type ?? 'monthly') === 'personal_trainer' ? 'info' : 'secondary' }}">{{ ($p->plan_type ?? 'monthly') === 'personal_trainer' ? 'Personal Trainer' : 'Bulanan' }}</span></td>
                <td>{{ $p->duration_days }} hari</td>
                <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                <td>{{ $p->subscriptions_count }}</td>
                <td>
                    <a href="{{ route('packages.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('packages.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus paket ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada paket.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $packages->links() }}</div>
@endsection
