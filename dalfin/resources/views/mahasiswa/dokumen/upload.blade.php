@extends('layouts.dalfin')

@section('title', 'Upload Dokumen')

@section('content')
<div class="page-header">
    <h1 class="page-title">Upload Dokumen</h1>
    <p class="page-subtitle">Upload file proposal, draft, atau naskah skripsi/thesis</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('mahasiswa.dokumen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Tipe Dokumen *</label>
            <select name="tipe" class="form-control" required>
                <option value="">Pilih Tipe Dokumen</option>
                <option value="proposal">Proposal</option>
                <option value="bab1">BAB I - Pendahuluan</option>
                <option value="bab2">BAB II - Tinjauan Pustaka</option>
                <option value="bab3">BAB III - Metodologi</option>
                <option value="bab4">BAB IV - Hasil dan Pembahasan</option>
                <option value="bab5">BAB V - Kesimpulan</option>
                <option value="draft_lengkap">Draft Lengkap</option>
                <option value="revisi">Revisi</option>
                <option value="naskah_final">Naskah Final</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">File Dokumen *</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx" required>
            <small style="color: var(--text-secondary);">Format: PDF, DOC, DOCX. Maksimal 10MB</small>
        </div>

        <div class="alert alert-warning" style="margin-bottom: 1.5rem;">
            <i class="fas fa-info-circle"></i>
            <div>
                Pastikan dokumen sudah diperiksa sebelum diupload. Dokumen akan direview oleh pembimbing Anda.
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload
            </button>
            <a href="{{ route('mahasiswa.dokumen') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection
