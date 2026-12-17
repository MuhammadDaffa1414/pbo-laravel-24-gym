@extends('layouts.app')

@section('title', 'Edit Paket - Gym Management')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header fw-bold">Edit Paket</div>
    <div class="card-body">
        <form method="POST" action="{{ route('packages.update', $package) }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label">Nama Paket *</label><input name="name" class="form-control" value="{{ old('name', $package->name) }}" required></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Durasi (hari) *</label><input type="number" min="1" name="duration_days" class="form-control" value="{{ old('duration_days', $package->duration_days) }}" required></div>
                <div class="col-md-6"><label class="form-label">Harga (Rp) *</label><input type="number" min="0" step="1000" name="price" class="form-control" value="{{ old('price', $package->price) }}" required></div>
            </div>
            <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2">{{ old('description', $package->description) }}</textarea></div>
            <div class="mb-3">
                <label class="form-label">Tipe Plan *</label>
                <select name="plan_type" class="form-select" required>
                    <option value="monthly" @selected(old('plan_type', $package->plan_type ?? 'monthly') === 'monthly')>Bulanan (MonthlyPlan)</option>
                    <option value="personal_trainer" @selected(old('plan_type', $package->plan_type) === 'personal_trainer')>Personal Trainer (PersonalTrainerPlan)</option>
                </select>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
