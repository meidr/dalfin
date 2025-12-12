@extends('layouts.dalfin')

@section('title', 'Booking Bimbingan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Booking Bimbingan</h1>
    <p class="page-subtitle">Jadwalkan sesi bimbingan dengan dosen pembimbing</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('mahasiswa.bimbingan.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Pilih Dosen Pembimbing *</label>
            <select name="dosen_id" class="form-control" required>
                <option value="">Pilih Dosen</option>
                @foreach($dosen as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal *</label>
                <input type="date" name="tanggal" class="form-control" min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jam (Opsional)</label>
                <input type="time" name="jam" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan/Agenda</label>
            <textarea name="catatan_mahasiswa" class="form-control" rows="4" 
                      placeholder="Jelaskan apa yang ingin dibahas dalam bimbingan ini...">{{ old('catatan_mahasiswa') }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-calendar-plus"></i> Booking
            </button>
            <a href="{{ route('mahasiswa.bimbingan') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
