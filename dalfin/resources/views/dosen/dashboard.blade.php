@extends('layouts.dalfin')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Dosen</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}! Kelola mahasiswa bimbingan dan ujian Anda dari sini.</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-value">{{ $mahasiswaBimbingan->count() }}</div>
        <div class="stat-label">Mahasiswa Bimbingan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-value">{{ $mahasiswaUji->count() }}</div>
        <div class="stat-label">Mahasiswa yang Diuji</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-file-signature"></i>
        </div>
        <div class="stat-value">{{ $pengajuanPending->count() }}</div>
        <div class="stat-label">Pengajuan Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon accent">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-value">{{ $jadwalBimbingan->count() }}</div>
        <div class="stat-label">Bimbingan Mendatang</div>
    </div>
</div>

<div class="grid grid-2">
    <!-- Pengajuan Judul Pending -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-signature"></i> Pengajuan Judul Menunggu Review</h3>
            <a href="{{ route('dosen.pengajuan-judul') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($pengajuanPending->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Judul</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengajuanPending as $pengajuan)
                    <tr>
                        <td>{{ $pengajuan->mahasiswa->name ?? '-' }}</td>
                        <td>{{ Str::limit($pengajuan->judul_1, 40) }}</td>
                        <td>
                            <a href="{{ route('dosen.pengajuan-judul.review', $pengajuan) }}" class="btn btn-sm btn-primary">
                                Review
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-check-circle"></i>
            <p>Tidak ada pengajuan pending</p>
        </div>
        @endif
    </div>

    <!-- Jadwal Bimbingan -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar"></i> Jadwal Bimbingan Mendatang</h3>
            <a href="{{ route('dosen.jadwal-bimbingan') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($jadwalBimbingan->count() > 0)
        <div class="timeline">
            @foreach($jadwalBimbingan as $bimbingan)
            <div class="timeline-item">
                <div style="font-weight: 600;">{{ $bimbingan->mahasiswa->name ?? '-' }}</div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                    <i class="fas fa-calendar"></i> {{ $bimbingan->tanggal->format('d M Y') }}
                    @if($bimbingan->jam)
                    <i class="fas fa-clock" style="margin-left: 0.5rem;"></i> {{ $bimbingan->jam }}
                    @endif
                </div>
                @if($bimbingan->catatan_mahasiswa)
                <div style="font-size: 0.85rem; margin-top: 0.25rem; color: var(--text-secondary);">
                    <i class="fas fa-comment"></i> {{ Str::limit($bimbingan->catatan_mahasiswa, 50) }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <p>Tidak ada jadwal bimbingan</p>
        </div>
        @endif
    </div>
</div>

<div class="grid grid-2">
    <!-- Mahasiswa Bimbingan -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users"></i> Mahasiswa Bimbingan</h3>
            <a href="{{ route('dosen.mahasiswa-bimbingan') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($mahasiswaBimbingan->count() > 0)
        <div style="display: grid; gap: 0.75rem;">
            @foreach($mahasiswaBimbingan->take(5) as $data)
            <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: var(--dark); border-radius: 10px;">
                <div class="user-avatar" style="width: 40px; height: 40px;">
                    {{ strtoupper(substr($data->mahasiswa->name ?? 'X', 0, 2)) }}
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 500;">{{ $data->mahasiswa->name ?? '-' }}</div>
                    <div style="font-size: 0.75rem; color: var(--text-secondary);">
                        {{ $data->mahasiswa->progressSkripsi->status_label ?? 'Belum mulai' }}
                    </div>
                </div>
                <div class="progress-bar" style="width: 60px; height: 6px;">
                    <div class="progress-fill" style="width: {{ $data->mahasiswa->progressSkripsi->persentase ?? 0 }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-user-graduate"></i>
            <p>Belum ada mahasiswa bimbingan</p>
        </div>
        @endif
    </div>

    <!-- Jadwal Ujian -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-gavel"></i> Jadwal Ujian Mendatang</h3>
            <a href="{{ route('dosen.mahasiswa-uji') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($jadwalUjian->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwalUjian as $ujian)
                    <tr>
                        <td>{{ $ujian->mahasiswa->name ?? '-' }}</td>
                        <td><span class="badge badge-warning">{{ $ujian->jenis_label }}</span></td>
                        <td>{{ $ujian->tanggal_waktu->format('d M Y, H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <p>Tidak ada jadwal ujian</p>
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
        <a href="{{ route('dosen.pengajuan-judul') }}" class="btn btn-primary">
            <i class="fas fa-file-signature"></i> Review Pengajuan
        </a>
        <a href="{{ route('dosen.mahasiswa-bimbingan') }}" class="btn btn-secondary">
            <i class="fas fa-users"></i> Mahasiswa Bimbingan
        </a>
        <a href="{{ route('dosen.jadwal-bimbingan') }}" class="btn btn-secondary">
            <i class="fas fa-calendar"></i> Jadwal Bimbingan
        </a>
        <a href="{{ route('dosen.mahasiswa-uji') }}" class="btn btn-secondary">
            <i class="fas fa-gavel"></i> Input Nilai
        </a>
    </div>
</div>

<!-- SK Penugasan Downloads -->
@if($mahasiswaBimbingan->count() > 0 || $mahasiswaUji->count() > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-pdf"></i> Download SK Penugasan</h3>
    </div>
    
    @if($mahasiswaBimbingan->count() > 0)
    <div style="margin-bottom: 1rem;">
        <h4 style="font-size: 0.9rem; margin-bottom: 0.75rem; color: var(--text-secondary);">SK Pembimbing</h4>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            @foreach($mahasiswaBimbingan->take(5) as $data)
            <a href="{{ route('dosen.sk-pembimbing', $data) }}" class="btn btn-sm btn-success" title="Download SK Pembimbing - {{ $data->mahasiswa->name }}">
                <i class="fas fa-download"></i> {{ $data->mahasiswa->nim_nip ?? Str::limit($data->mahasiswa->name, 10) }}
            </a>
            @endforeach
        </div>
    </div>
    @endif
    
    @if($mahasiswaUji->count() > 0)
    <div>
        <h4 style="font-size: 0.9rem; margin-bottom: 0.75rem; color: var(--text-secondary);">SK Penguji</h4>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            @foreach($mahasiswaUji->take(5) as $data)
            <a href="{{ route('dosen.sk-penguji', $data) }}" class="btn btn-sm btn-warning" title="Download SK Penguji - {{ $data->mahasiswa->name }}">
                <i class="fas fa-download"></i> {{ $data->mahasiswa->nim_nip ?? Str::limit($data->mahasiswa->name, 10) }}
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif
@endsection
