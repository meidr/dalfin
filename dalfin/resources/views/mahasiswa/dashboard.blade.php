@extends('layouts.dalfin')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Mahasiswa</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}! Pantau progress skripsi/thesis Anda di sini.</p>
</div>

<!-- Progress Card -->
<div class="card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.2));">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tasks"></i> Progress Skripsi/Thesis</h3>
        @if($progress)
        <span class="badge badge-{{ $progress->status_kelulusan === 'lulus' ? 'success' : 'primary' }}">
            {{ $progress->status_label }}
        </span>
        @endif
    </div>
    <div class="progress-container">
        <div class="progress-header">
            <span>Anda berada di tahap: <strong>{{ $progress->status_label ?? 'Belum Mulai' }}</strong></span>
            <span><strong>{{ $progress->persentase ?? 0 }}%</strong></span>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ $progress->persentase ?? 0 }}%;"></div>
        </div>
    </div>
    
    @if($progress && $progress->status_kelulusan === 'lulus')
    <div class="alert alert-success" style="margin-top: 1rem;">
        <i class="fas fa-trophy"></i>
        <strong>Selamat!</strong> Anda telah dinyatakan LULUS dengan nilai {{ $progress->nilai_huruf }}.
    </div>
    @endif
</div>

<div class="grid grid-2">
    <!-- Info Judul -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-book"></i> Judul Skripsi</h3>
        </div>
        @if($pengajuanJudul && $pengajuanJudul->status === 'disetujui')
            <p style="font-size: 1rem; line-height: 1.6;">
                <strong>{{ $pengajuanJudul->judul_terpilih }}</strong>
            </p>
            <span class="badge badge-success" style="margin-top: 0.5rem;">
                <i class="fas fa-check"></i> Disetujui
            </span>
        @elseif($pengajuanJudul)
            <p>Status: <span class="badge badge-{{ $pengajuanJudul->status_badge }}">{{ ucfirst($pengajuanJudul->status) }}</span></p>
            <p style="margin-top: 0.5rem; color: var(--text-secondary);">{{ Str::limit($pengajuanJudul->judul_1, 100) }}</p>
        @else
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <p>Belum ada pengajuan judul</p>
                <a href="{{ route('mahasiswa.pengajuan-judul.create') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                    <i class="fas fa-plus"></i> Ajukan Judul
                </a>
            </div>
        @endif
    </div>

    <!-- Pembimbing & Penguji -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-tie"></i> Pembimbing & Penguji</h3>
        </div>
        @if($pembimbingPenguji)
            <div style="display: grid; gap: 0.75rem;">
                @if($pembimbingPenguji->pembimbing1)
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.75rem;">P1</div>
                    <div>
                        <div style="font-weight: 500;">{{ $pembimbingPenguji->pembimbing1->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Pembimbing 1</div>
                    </div>
                </div>
                @endif
                @if($pembimbingPenguji->pembimbing2)
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.75rem;">P2</div>
                    <div>
                        <div style="font-weight: 500;">{{ $pembimbingPenguji->pembimbing2->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Pembimbing 2</div>
                    </div>
                </div>
                @endif
                @if($pembimbingPenguji->penguji1)
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.75rem; background: linear-gradient(135deg, var(--warning), #fbbf24);">U1</div>
                    <div>
                        <div style="font-weight: 500;">{{ $pembimbingPenguji->penguji1->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Penguji 1</div>
                    </div>
                </div>
                @endif
                @if($pembimbingPenguji->penguji2)
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.75rem; background: linear-gradient(135deg, var(--warning), #fbbf24);">U2</div>
                    <div>
                        <div style="font-weight: 500;">{{ $pembimbingPenguji->penguji2->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">Penguji 2</div>
                    </div>
                </div>
                @endif
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>Pembimbing belum ditentukan</p>
            </div>
        @endif
    </div>
</div>

<div class="grid grid-2">
    <!-- Jadwal Ujian -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar"></i> Jadwal Ujian Mendatang</h3>
        </div>
        @if($jadwalUjian)
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">
                    {{ $jadwalUjian->tanggal_waktu->format('d') }}
                </div>
                <div style="font-size: 1rem; color: var(--text-secondary);">
                    {{ $jadwalUjian->tanggal_waktu->format('F Y') }}
                </div>
                <div style="margin-top: 1rem;">
                    <span class="badge badge-primary">{{ $jadwalUjian->jenis_label }}</span>
                </div>
                <div style="margin-top: 0.5rem; color: var(--text-secondary);">
                    <i class="fas fa-clock"></i> {{ $jadwalUjian->tanggal_waktu->format('H:i') }} WIB
                    @if($jadwalUjian->ruang)
                    <br><i class="fas fa-map-marker-alt"></i> {{ $jadwalUjian->ruang }}
                    @endif
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>Belum ada jadwal ujian</p>
            </div>
        @endif
    </div>

    <!-- Nilai -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-star"></i> Nilai</h3>
            <a href="{{ route('mahasiswa.nilai') }}" class="btn btn-sm btn-secondary">Detail</a>
        </div>
        @if($nilai->count() > 0)
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; font-weight: 700; background: linear-gradient(135deg, var(--success), #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    {{ number_format($nilaiRata, 1) }}
                </div>
                <div style="color: var(--text-secondary);">Rata-rata Nilai</div>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-trophy"></i>
                <p>Belum ada nilai</p>
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-bolt"></i> Aksi Cepat</h3>
    </div>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('mahasiswa.pengajuan-judul') }}" class="btn btn-primary">
            <i class="fas fa-file-alt"></i> Pengajuan Judul
        </a>
        <a href="{{ route('mahasiswa.dokumen.upload') }}" class="btn btn-secondary">
            <i class="fas fa-upload"></i> Upload Dokumen
        </a>
        <a href="{{ route('mahasiswa.bimbingan.create') }}" class="btn btn-secondary">
            <i class="fas fa-calendar-plus"></i> Booking Bimbingan
        </a>
        <a href="{{ route('mahasiswa.profile') }}" class="btn btn-secondary">
            <i class="fas fa-user-edit"></i> Edit Profil
        </a>
    </div>
</div>

<!-- Download Documents -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-download"></i> Download Dokumen</h3>
    </div>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('mahasiswa.download.lembar-bimbingan') }}" class="btn btn-success">
            <i class="fas fa-file-pdf"></i> Lembar Bimbingan
        </a>
        @if($progress && in_array($progress->status, ['revisi_pasca_sidang', 'lulus']))
        <a href="{{ route('mahasiswa.download.berita-acara') }}" class="btn btn-success">
            <i class="fas fa-file-pdf"></i> Berita Acara Sidang
        </a>
        @endif
        @if($progress && $progress->status_kelulusan === 'lulus')
        <a href="{{ route('mahasiswa.cetak.lembar-pengesahan') }}" class="btn btn-warning">
            <i class="fas fa-print"></i> Cetak Lembar Pengesahan
        </a>
        @endif
    </div>
</div>
@endsection
