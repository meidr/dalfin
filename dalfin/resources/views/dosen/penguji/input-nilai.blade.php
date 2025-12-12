@extends('layouts.dalfin')

@section('title', 'Input Nilai')

@section('content')
<div class="page-header">
    <h1 class="page-title">Input Nilai Ujian</h1>
    <p class="page-subtitle">Berikan penilaian untuk mahasiswa</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-graduate"></i> Data Mahasiswa</h3>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <div class="user-avatar" style="width: 50px; height: 50px;">
                {{ strtoupper(substr($mahasiswa->name ?? 'X', 0, 2)) }}
            </div>
            <div>
                <div style="font-weight: 600; font-size: 1.1rem;">{{ $mahasiswa->name ?? '-' }}</div>
                <div style="color: var(--text-secondary);">{{ $mahasiswa->nim_nip ?? '-' }}</div>
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ $mahasiswa->prodi->nama ?? '-' }}</div>
            </div>
        </div>
        
        <div style="border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.5rem;">Jenis Ujian</div>
            <span class="badge badge-warning">{{ $jadwalUjian->jenis_label }}</span>
            <div style="margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">
                <i class="fas fa-calendar"></i> {{ $jadwalUjian->tanggal_waktu->format('d M Y, H:i') }}
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-info-circle"></i> Peran Anda</h3>
        </div>
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">
                @if(Str::contains($jenisPenilai, 'pembimbing'))
                👨‍🏫
                @else
                🎓
                @endif
            </div>
            <span class="badge badge-{{ Str::contains($jenisPenilai, 'pembimbing') ? 'primary' : 'warning' }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
                {{ ucfirst(str_replace('_', ' ', $jenisPenilai)) }}
            </span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-star"></i> Form Penilaian</h3>
    </div>
    
    <form action="{{ route('dosen.nilai.store', $jadwalUjian) }}" method="POST">
        @csrf
        <input type="hidden" name="jenis_penilai" value="{{ $jenisPenilai }}">
        
        <div class="grid grid-3">
            <div class="form-group">
                <label class="form-label">Nilai Presentasi * (0-100)</label>
                <input type="number" name="nilai_presentasi" class="form-control" min="0" max="100" step="0.01"
                       value="{{ $existingNilai->nilai_presentasi ?? '' }}" required>
                <small style="color: var(--text-secondary);">Bobot: 30%</small>
            </div>
            <div class="form-group">
                <label class="form-label">Nilai Materi * (0-100)</label>
                <input type="number" name="nilai_materi" class="form-control" min="0" max="100" step="0.01"
                       value="{{ $existingNilai->nilai_materi ?? '' }}" required>
                <small style="color: var(--text-secondary);">Bobot: 50%</small>
            </div>
            <div class="form-group">
                <label class="form-label">Nilai Sikap * (0-100)</label>
                <input type="number" name="nilai_sikap" class="form-control" min="0" max="100" step="0.01"
                       value="{{ $existingNilai->nilai_sikap ?? '' }}" required>
                <small style="color: var(--text-secondary);">Bobot: 20%</small>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan (Opsional)</label>
            <textarea name="catatan" class="form-control" rows="4" placeholder="Berikan catatan atau masukan...">{{ $existingNilai->catatan ?? '' }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Nilai
            </button>
            <a href="{{ route('dosen.mahasiswa-uji') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
