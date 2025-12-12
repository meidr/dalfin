@extends('layouts.dalfin')

@section('title', 'Review Dokumen')

@section('content')
<div class="page-header">
    <h1 class="page-title">Review Dokumen</h1>
    <p class="page-subtitle">Berikan review untuk dokumen mahasiswa</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file"></i> Informasi Dokumen</h3>
        </div>
        <div style="display: grid; gap: 0.75rem;">
            <div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Mahasiswa</div>
                <div style="font-weight: 500;">{{ $dokumen->mahasiswa->name ?? '-' }}</div>
            </div>
            <div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Tipe Dokumen</div>
                <span class="badge badge-primary">{{ $dokumen->tipe_label }}</span>
            </div>
            <div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Nama File</div>
                <div>{{ $dokumen->nama_file }}</div>
            </div>
            <div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Tanggal Upload</div>
                <div>{{ $dokumen->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Status</div>
                <span class="badge badge-{{ $dokumen->status_badge }}">{{ ucfirst($dokumen->status) }}</span>
            </div>
        </div>
        
        <div style="margin-top: 1.5rem;">
            <a href="{{ Storage::url($dokumen->path) }}" target="_blank" class="btn btn-primary">
                <i class="fas fa-download"></i> Download Dokumen
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-edit"></i> Form Review</h3>
        </div>
        <form action="{{ route('dosen.dokumen.update', $dokumen) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-control" required>
                    <option value="disetujui" {{ $dokumen->status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="revisi" {{ $dokumen->status === 'revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Catatan untuk Mahasiswa</label>
                <textarea name="catatan" class="form-control" rows="5" placeholder="Berikan catatan atau arahan revisi...">{{ $dokumen->catatan }}</textarea>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Review
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
