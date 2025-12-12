@extends('layouts.dalfin')

@section('title', 'Nilai')

@section('content')
<div class="page-header">
    <h1 class="page-title">Nilai Skripsi/Thesis</h1>
    <p class="page-subtitle">Lihat nilai dari pembimbing dan penguji</p>
</div>

@if($nilai->count() > 0)
<div class="stats-grid">
    @foreach($nilai as $n)
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span class="badge badge-{{ Str::contains($n->jenis_penilai, 'pembimbing') ? 'primary' : 'warning' }}">
                {{ ucfirst(str_replace('_', ' ', $n->jenis_penilai)) }}
            </span>
        </div>
        <div style="font-weight: 500; margin-bottom: 0.5rem;">{{ $n->dosen->name ?? '-' }}</div>
        
        <div style="margin-top: 1rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                <span style="color: var(--text-secondary);">Presentasi</span>
                <span>{{ $n->nilai_presentasi }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                <span style="color: var(--text-secondary);">Materi</span>
                <span>{{ $n->nilai_materi }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span style="color: var(--text-secondary);">Sikap</span>
                <span>{{ $n->nilai_sikap }}</span>
            </div>
            <div style="border-top: 1px solid var(--border-color); padding-top: 0.5rem; display: flex; justify-content: space-between;">
                <span style="font-weight: 600;">Total</span>
                <span style="font-weight: 700; font-size: 1.25rem; color: var(--success);">{{ $n->nilai_total }}</span>
            </div>
        </div>
        
        @if($n->catatan)
        <div style="margin-top: 1rem; padding: 0.75rem; background: var(--dark); border-radius: 8px; font-size: 0.85rem;">
            <i class="fas fa-comment"></i> {{ $n->catatan }}
        </div>
        @endif
    </div>
    @endforeach
</div>

@if($progress && $progress->status_kelulusan !== 'belum')
<div class="card" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(52, 211, 153, 0.2));">
    <div style="text-align: center; padding: 2rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">
            @if($progress->status_kelulusan === 'lulus')
            🎓
            @else
            😔
            @endif
        </div>
        <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">
            Status: {{ $progress->status_kelulusan === 'lulus' ? 'LULUS' : 'TIDAK LULUS' }}
        </h2>
        @if($progress->nilai_huruf)
        <div style="font-size: 3rem; font-weight: 700; color: var(--success);">{{ $progress->nilai_huruf }}</div>
        @endif
        @if($progress->tanggal_lulus)
        <p style="color: var(--text-secondary);">Tanggal Lulus: {{ $progress->tanggal_lulus->format('d F Y') }}</p>
        @endif
    </div>
</div>
@endif

@else
<div class="card">
    <div class="empty-state">
        <i class="fas fa-trophy"></i>
        <p>Belum ada nilai yang tersedia</p>
        <p style="color: var(--text-secondary); margin-top: 0.5rem;">Nilai akan muncul setelah Anda menjalani ujian</p>
    </div>
</div>
@endif
@endsection
