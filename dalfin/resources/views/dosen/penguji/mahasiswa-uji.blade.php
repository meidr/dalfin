@extends('layouts.dalfin')

@section('title', 'Mahasiswa Uji')

@section('content')
<div class="page-header">
    <h1 class="page-title">Mahasiswa yang Diuji</h1>
    <p class="page-subtitle">Daftar mahasiswa yang Anda uji dan input nilai</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-check"></i> Daftar Mahasiswa</h3>
    </div>

    @if($mahasiswa->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Jadwal Ujian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswa as $m)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.75rem;">
                                {{ strtoupper(substr($m->mahasiswa->name ?? 'X', 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight: 500;">{{ $m->mahasiswa->name ?? '-' }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $m->mahasiswa->nim_nip ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @php
                            $judulDisetujui = $m->mahasiswa->pengajuanJudul->where('status', 'disetujui')->first();
                        @endphp
                        {{ $judulDisetujui ? Str::limit($judulDisetujui->judul_terpilih, 40) : '-' }}
                    </td>
                    <td><span class="badge badge-primary">{{ $m->mahasiswa->progressSkripsi->status_label ?? '-' }}</span></td>
                    <td>
                        @php
                            $jadwal = $m->mahasiswa->jadwalUjian->first();
                        @endphp
                        @if($jadwal)
                            {{ $jadwal->tanggal_waktu->format('d M Y, H:i') }}
                            <br><span class="badge badge-{{ $jadwal->status_badge }}">{{ ucfirst($jadwal->status) }}</span>
                        @else
                            <span style="color: var(--text-secondary);">Belum dijadwalkan</span>
                        @endif
                    </td>
                    <td>
                        @if($jadwal && $jadwal->status !== 'dibatalkan')
                        <a href="{{ route('dosen.input-nilai', $jadwal) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Input Nilai
                        </a>
                        @else
                        <span style="color: var(--text-secondary);">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $mahasiswa->links() }}
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-user-check"></i>
        <p>Anda belum ditugaskan sebagai penguji</p>
    </div>
    @endif
</div>
@endsection
