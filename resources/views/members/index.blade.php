@extends('layouts.app')

@section('title', 'Member - Gym Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Member {{ isset($showTrashed) && $showTrashed ? '(Terhapus)' : '' }}</h3>
    <div>
        @if(isset($showTrashed) && $showTrashed)
            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">← Kembali</a>
        @else
            <a href="{{ route('members.index', ['trashed' => 1]) }}" class="btn btn-outline-secondary">🗑 Lihat Terhapus</a>
            <a href="{{ route('members.create') }}" class="btn btn-primary">+ Tambah Member</a>
        @endif
    </div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Cari nama / kode / telepon" value="{{ request('q') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="active" @selected(request('status') === 'active')>Aktif</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>

<div class="card">
    <table class="table table-hover mb-0">
        <thead><tr><th>Kode</th><th>Nama</th><th>Telepon</th><th>Gender</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($members as $m)
            <tr>
                <td>{{ $m->member_code }}</td>
                <td>{{ $m->name }}@if($m->user)<span class="badge bg-info ms-1">login</span>@endif</td>
                <td>{{ $m->phone ?? '-' }}</td>
                <td>{{ $m->gender ?? '-' }}</td>
                <td><span class="badge bg-{{ $m->status === 'active' ? 'success' : 'secondary' }}">{{ $m->status }}</span></td>
                <td>
                    @if(isset($showTrashed) && $showTrashed)
                        <form method="POST" action="{{ route('members.restore', $m->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-success">Restore</button>
                        </form>
                    @else
                        <a href="{{ route('members.edit', $m) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('members.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus member ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada member.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $members->links() }}</div>
@endsection
