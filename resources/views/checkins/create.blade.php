@extends('layouts.app')

@section('title', 'Check-in Baru - Gym Management')

@section('content')
<div class="card" style="max-width: 500px;">
    <div class="card-header fw-bold">Check-in Member</div>
    <div class="card-body">
        <form method="POST" action="{{ route('checkins.store') }}">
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
            <button class="btn btn-primary">Check-in Sekarang</button>
            <a href="{{ route('checkins.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
