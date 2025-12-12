@extends('layouts.dalfin')

@section('title', 'Review Pengajuan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Review Pengajuan Judul</h1>
    <p class="page-subtitle">Evaluasi dan berikan keputusan untuk pengajuan judul mahasiswa</p>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-graduate"></i> Data Mahasiswa</h3>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <div class="user-avatar" style="width: 50px; height: 50px;">
                {{ strtoupper(substr($pengajuanJudul->mahasiswa->name ?? 'X', 0, 2)) }}
            </div>
            <div>
                <div style="font-weight: 600; font-size: 1.1rem;">{{ $pengajuanJudul->mahasiswa->name ?? '-' }}</div>
                <div style="color: var(--text-secondary);">{{ $pengajuanJudul->mahasiswa->nim_nip ?? '-' }}</div>
                <div style="color: var(--text-secondary); font-size: 0.85rem;">{{ $pengajuanJudul->mahasiswa->prodi->nama ?? '-' }}</div>
            </div>
        </div>
        
        <div style="border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Status Saat Ini</div>
            <span class="badge badge-{{ $pengajuanJudul->status_badge }}">{{ ucfirst($pengajuanJudul->status) }}</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-book"></i> Opsi Judul</h3>
        </div>
        <div style="margin-bottom: 1rem;">
            <div style="font-weight: 600; margin-bottom: 0.5rem; color: var(--primary);">Opsi 1:</div>
            <p>{{ $pengajuanJudul->judul_1 }}</p>
        </div>
        @if($pengajuanJudul->judul_2)
        <div style="margin-bottom: 1rem;">
            <div style="font-weight: 600; margin-bottom: 0.5rem; color: var(--primary);">Opsi 2:</div>
            <p>{{ $pengajuanJudul->judul_2 }}</p>
        </div>
        @endif
        @if($pengajuanJudul->judul_3)
        <div>
            <div style="font-weight: 600; margin-bottom: 0.5rem; color: var(--primary);">Opsi 3:</div>
            <p>{{ $pengajuanJudul->judul_3 }}</p>
        </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-gavel"></i> Keputusan</h3>
    </div>
    
    <form action="{{ route('dosen.pengajuan-judul.update', $pengajuanJudul) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-control" id="statusSelect" required onchange="toggleJudulTerpilih()">
                    <option value="">Pilih Keputusan</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="revisi">Perlu Revisi</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <div class="form-group" id="judulTerpilihGroup" style="display: none;">
                <label class="form-label">Judul yang Disetujui *</label>
                <select name="judul_terpilih" class="form-control">
                    <option value="">Pilih Judul</option>
                    <option value="{{ $pengajuanJudul->judul_1 }}">Opsi 1</option>
                    @if($pengajuanJudul->judul_2)
                    <option value="{{ $pengajuanJudul->judul_2 }}">Opsi 2</option>
                    @endif
                    @if($pengajuanJudul->judul_3)
                    <option value="{{ $pengajuanJudul->judul_3 }}">Opsi 3</option>
                    @endif
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan untuk Mahasiswa</label>
            <textarea name="catatan" class="form-control" rows="4" placeholder="Berikan catatan atau arahan untuk mahasiswa...">{{ $pengajuanJudul->catatan }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Keputusan
            </button>
            <a href="{{ route('dosen.pengajuan-judul') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function toggleJudulTerpilih() {
    const status = document.getElementById('statusSelect').value;
    const judulGroup = document.getElementById('judulTerpilihGroup');
    judulGroup.style.display = status === 'disetujui' ? 'block' : 'none';
}
</script>
@endsection
