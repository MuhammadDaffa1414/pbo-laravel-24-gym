@extends('layouts.app')

@section('title', 'Catat Pembayaran - Gym Management')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header fw-bold">Catat Pembayaran</div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Member *</label>
                <select name="member_id" class="form-select" required>
                    <option value="">-- Pilih Member --</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}" @selected(old('member_id') == $m->id)>{{ $m->name }} ({{ $m->member_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tautkan Langganan (opsional)</label>
                <select name="subscription_id" class="form-select">
                    <option value="">-- Tidak ada --</option>
                    @foreach($subscriptions as $s)
                        <option value="{{ $s->id }}" @selected(old('subscription_id') == $s->id)>
                            {{ $s->member->name }} — {{ $s->package->name }} (s/d {{ $s->end_date->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Jumlah (Rp) *</label><input type="number" min="0" step="1000" name="amount" class="form-control" value="{{ old('amount') }}" required></div>
                <div class="col-md-6"><label class="form-label">Tanggal Bayar *</label><input type="date" name="paid_at" class="form-control" value="{{ old('paid_at', date('Y-m-d')) }}" required></div>
                <div class="col-md-6">
                    <label class="form-label">Metode *</label>
                    <select name="method" class="form-select" required>
                        <option value="cash" @selected(old('method', 'cash') === 'cash')>Cash</option>
                        <option value="transfer" @selected(old('method') === 'transfer')>Transfer</option>
                        <option value="qris" @selected(old('method') === 'qris')>QRIS</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="paid" @selected(old('status', 'paid') === 'paid')>Lunas</option>
                        <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                    </select>
                </div>
            </div>
            <div class="mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
