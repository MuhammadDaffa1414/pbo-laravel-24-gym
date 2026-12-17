@extends('layouts.app')

@section('title', 'Tambah Member - Gym Management')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-header fw-bold">Tambah Member Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama *</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}"></div>
                <div class="col-md-6"><label class="form-label">Telepon</label><input name="phone" class="form-control" value="{{ old('phone') }}"></div>
                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">-</option>
                        <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Tanggal Lahir</label><input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}"></div>
                <div class="col-12"><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea></div>
                <div class="col-md-4">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select">
                        <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
