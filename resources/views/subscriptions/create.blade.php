@extends('layouts.app')

@section('title', 'Buat Langganan - Gym Management')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header fw-bold">Buat Langganan Baru</div>
    <div class="card-body">
        <form method="POST" action="{{ route('subscriptions.store') }}">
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
                <label class="form-label">Paket *</label>
                <select name="package_id" class="form-select" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}" data-days="{{ $p->duration_days }}" data-price="{{ $p->price }}" @selected(old('package_id') == $p->id)>
                            {{ $p->name }} — {{ $p->duration_days }} hari — Rp {{ number_format($p->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                <div class="form-text" id="package-info"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Mulai *</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}" required>
            </div>
            <button class="btn btn-primary">Buat Langganan</button>
            <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
<script>
document.querySelector('select[name=package_id]').addEventListener('change', function () {
    const opt = this.selectedOptions[0];
    if (opt && opt.dataset.days) {
        document.getElementById('package-info').textContent =
            'Berakhir: ' + opt.dataset.days + ' hari setelah tanggal mulai, harga Rp ' + Number(opt.dataset.price).toLocaleString('id-ID');
    }
});
</script>
@endsection
