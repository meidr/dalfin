@extends('layouts.dalfin')

@section('title', 'Cetak Lembar Pengesahan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Cetak Lembar Pengesahan</h1>
    <p class="page-subtitle">Cetak lembar pengesahan skripsi/thesis</p>
</div>

<div class="card" style="max-width: 800px;">
    @if($progress && $progress->status_kelulusan === 'lulus')
    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
        <i class="fas fa-check-circle"></i>
        <div>
            <strong>Selamat!</strong> Anda telah dinyatakan lulus dan dapat mencetak lembar pengesahan.
        </div>
    </div>
    
    <div id="printArea" style="background: white; color: #000; padding: 2rem; border-radius: 10px;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="margin: 0; font-size: 1.25rem;">LEMBAR PENGESAHAN</h2>
            <h3 style="margin: 0.5rem 0; font-size: 1.1rem;">{{ $user->prodi->jenjang === 'S2' ? 'THESIS' : 'SKRIPSI' }}</h3>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <p style="margin: 0.25rem 0;"><strong>Judul:</strong></p>
            <p style="margin: 0.25rem 0;">{{ $pengajuanJudul->judul_terpilih ?? '-' }}</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <p style="margin: 0.25rem 0;"><strong>Nama:</strong> {{ $user->name }}</p>
            <p style="margin: 0.25rem 0;"><strong>NIM:</strong> {{ $user->nim_nip }}</p>
            <p style="margin: 0.25rem 0;"><strong>Program Studi:</strong> {{ $user->prodi->nama ?? '-' }}</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <p style="margin: 0.25rem 0;"><strong>Tanggal Lulus:</strong> {{ $progress->tanggal_lulus ? $progress->tanggal_lulus->format('d F Y') : '-' }}</p>
            <p style="margin: 0.25rem 0;"><strong>Nilai:</strong> {{ $progress->nilai_huruf ?? '-' }}</p>
        </div>

        @if($pembimbingPenguji)
        <div style="margin-top: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; text-align: center;">
            @if($pembimbingPenguji->pembimbing1)
            <div>
                <p style="margin: 0;">Pembimbing 1</p>
                <div style="height: 60px;"></div>
                <p style="margin: 0; border-top: 1px solid #000; padding-top: 0.5rem;">{{ $pembimbingPenguji->pembimbing1->name }}</p>
            </div>
            @endif
            @if($pembimbingPenguji->pembimbing2)
            <div>
                <p style="margin: 0;">Pembimbing 2</p>
                <div style="height: 60px;"></div>
                <p style="margin: 0; border-top: 1px solid #000; padding-top: 0.5rem;">{{ $pembimbingPenguji->pembimbing2->name }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>

    <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-times-circle" style="color: var(--danger);"></i>
        <p>Anda belum dinyatakan lulus</p>
        <p style="color: var(--text-secondary); margin-top: 0.5rem;">Lembar pengesahan hanya dapat dicetak setelah Anda dinyatakan lulus</p>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary" style="margin-top: 1rem;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    @endif
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #printArea, #printArea * { visibility: visible; }
    #printArea { position: absolute; left: 0; top: 0; width: 100%; }
    .sidebar, .page-header, .btn, .alert { display: none !important; }
}
</style>
@endsection
