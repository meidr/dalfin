@extends('layouts.dalfin')

@section('title', 'Pengajuan Judul')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pengajuan Judul</h1>
    <p class="page-subtitle">Riwayat pengajuan judul skripsi/thesis Anda</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-alt"></i> Daftar Pengajuan</h3>
        <a href="{{ route('mahasiswa.pengajuan-judul.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajukan Judul Baru
        </a>
    </div>

    @if($pengajuan->count() > 0)
    <div style="display: grid; gap: 1rem;">
        @foreach($pengajuan as $p)
        <div class="card" style="background: var(--dark); margin-bottom: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <span class="badge badge-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span>
                <span style="color: var(--text-secondary); font-size: 0.85rem;">
                    {{ $p->tanggal_pengajuan->format('d M Y') }}
                </span>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <div style="font-weight: 600; margin-bottom: 0.5rem;">Opsi Judul 1:</div>
                <p style="color: var(--text-secondary);">{{ $p->judul_1 }}</p>
            </div>
            
            @if($p->judul_2)
            <div style="margin-bottom: 1rem;">
                <div style="font-weight: 600; margin-bottom: 0.5rem;">Opsi Judul 2:</div>
                <p style="color: var(--text-secondary);">{{ $p->judul_2 }}</p>
            </div>
            @endif
            
            @if($p->judul_3)
            <div style="margin-bottom: 1rem;">
                <div style="font-weight: 600; margin-bottom: 0.5rem;">Opsi Judul 3:</div>
                <p style="color: var(--text-secondary);">{{ $p->judul_3 }}</p>
            </div>
            @endif

            @if($p->status === 'disetujui' && $p->judul_terpilih)
            <div class="alert alert-success" style="margin-top: 1rem;">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Judul Disetujui:</strong><br>
                    {{ $p->judul_terpilih }}
                </div>
            </div>
            @endif

            @if($p->catatan)
            <div style="margin-top: 1rem; padding: 1rem; background: rgba(99, 102, 241, 0.1); border-radius: 10px;">
                <div style="font-weight: 600; margin-bottom: 0.5rem;"><i class="fas fa-comment"></i> Catatan Pembimbing:</div>
                <p style="color: var(--text-secondary);">{{ $p->catatan }}</p>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-file-alt"></i>
        <p>Anda belum mengajukan judul</p>
        <a href="{{ route('mahasiswa.pengajuan-judul.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
            <i class="fas fa-plus"></i> Ajukan Judul Sekarang
        </a>
    </div>
    @endif
</div>
@endsection
