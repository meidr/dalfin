@extends('layouts.dalfin')

@section('title', 'Bimbingan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Riwayat Bimbingan</h1>
    <p class="page-subtitle">Jadwal dan riwayat bimbingan dengan dosen pembimbing</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-comments"></i> Daftar Bimbingan</h3>
        <a href="{{ route('mahasiswa.bimbingan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Booking Bimbingan
        </a>
    </div>

    @if($bimbingan->count() > 0)
    <div class="timeline" style="padding: 1rem 0;">
        @foreach($bimbingan as $b)
        <div class="timeline-item {{ $b->status === 'selesai' ? 'completed' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                <div>
                    <div style="font-weight: 600;">Pertemuan ke-{{ $b->pertemuan_ke }}</div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">
                        dengan {{ $b->dosen->name ?? '-' }}
                    </div>
                </div>
                <span class="badge badge-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-secondary);">
                <span><i class="fas fa-calendar"></i> {{ $b->tanggal->format('d M Y') }}</span>
                @if($b->jam)
                <span><i class="fas fa-clock"></i> {{ $b->jam }}</span>
                @endif
            </div>

            @if($b->catatan_mahasiswa)
            <div style="padding: 0.75rem; background: var(--dark); border-radius: 8px; margin-bottom: 0.5rem;">
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Catatan Anda:</div>
                <p style="font-size: 0.9rem;">{{ $b->catatan_mahasiswa }}</p>
            </div>
            @endif

            @if($b->catatan_dosen)
            <div style="padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 8px;">
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Catatan Pembimbing:</div>
                <p style="font-size: 0.9rem;">{{ $b->catatan_dosen }}</p>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    
    <div class="pagination">
        {{ $bimbingan->links() }}
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-comments"></i>
        <p>Belum ada riwayat bimbingan</p>
        @if($pembimbingPenguji)
        <a href="{{ route('mahasiswa.bimbingan.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
            <i class="fas fa-plus"></i> Booking Bimbingan
        </a>
        @else
        <p style="margin-top: 0.5rem; color: var(--warning);">Anda belum memiliki pembimbing</p>
        @endif
    </div>
    @endif
</div>
@endsection
