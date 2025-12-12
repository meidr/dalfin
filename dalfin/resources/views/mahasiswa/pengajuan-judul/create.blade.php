@extends('layouts.dalfin')

@section('title', 'Ajukan Judul')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ajukan Judul Skripsi/Thesis</h1>
    <p class="page-subtitle">Ajukan hingga 3 opsi judul untuk dipertimbangkan</p>
</div>

<div class="card" style="max-width: 700px;">
    <form action="{{ route('mahasiswa.pengajuan-judul.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Opsi Judul 1 * <span style="color: var(--text-secondary);">(Wajib)</span></label>
            <textarea name="judul_1" class="form-control" rows="3" required 
                      placeholder="Masukkan judul skripsi/thesis pilihan utama Anda...">{{ old('judul_1') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Opsi Judul 2 <span style="color: var(--text-secondary);">(Opsional)</span></label>
            <textarea name="judul_2" class="form-control" rows="3" 
                      placeholder="Masukkan judul alternatif kedua...">{{ old('judul_2') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Opsi Judul 3 <span style="color: var(--text-secondary);">(Opsional)</span></label>
            <textarea name="judul_3" class="form-control" rows="3" 
                      placeholder="Masukkan judul alternatif ketiga...">{{ old('judul_3') }}</textarea>
        </div>

        <div class="alert alert-warning" style="margin-bottom: 1.5rem;">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Tips:</strong> Pastikan judul spesifik, jelas, dan sesuai dengan bidang studi Anda. 
                Semakin banyak opsi yang Anda berikan, semakin besar peluang disetujui.
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Kirim Pengajuan
            </button>
            <a href="{{ route('mahasiswa.pengajuan-judul') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
