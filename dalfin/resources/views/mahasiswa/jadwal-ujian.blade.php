@extends('layouts.dalfin')

@section('title', 'Jadwal Ujian')

@section('content')
<div class="page-header">
    <h1 class="page-title">Jadwal Ujian</h1>
    <p class="page-subtitle">Lihat jadwal seminar dan sidang Anda</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar"></i> Daftar Jadwal Ujian</h3>
    </div>

    @if($jadwal->count() > 0)
    <div style="display: grid; gap: 1rem;">
        @foreach($jadwal as $j)
        <div class="card" style="background: var(--dark); margin-bottom: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span class="badge badge-{{ $j->jenis === 'seminar_proposal' ? 'info' : 'warning' }}">
                        {{ $j->jenis_label }}
                    </span>
                    <span class="badge badge-{{ $j->status_badge }}" style="margin-left: 0.5rem;">
                        {{ ucfirst($j->status) }}
                    </span>
                </div>
            </div>
            
            <div style="margin-top: 1rem; display: flex; gap: 2rem; align-items: center;">
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">
                        {{ $j->tanggal_waktu->format('d') }}
                    </div>
                    <div style="color: var(--text-secondary);">{{ $j->tanggal_waktu->format('M Y') }}</div>
                </div>
                <div>
                    <div style="font-size: 1.1rem; font-weight: 500;">
                        <i class="fas fa-clock"></i> {{ $j->tanggal_waktu->format('H:i') }} WIB
                    </div>
                    @if($j->ruang)
                    <div style="color: var(--text-secondary); margin-top: 0.25rem;">
                        <i class="fas fa-map-marker-alt"></i> {{ $j->ruang }}
                    </div>
                    @endif
                </div>
            </div>

            @if($j->catatan)
            <div style="margin-top: 1rem; padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 8px;">
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Catatan:</div>
                <p style="font-size: 0.9rem;">{{ $j->catatan }}</p>
            </div>
            @endif

            @if($j->nilai->count() > 0)
            <div style="margin-top: 1rem; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.5rem;">Nilai yang sudah masuk:</div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    @foreach($j->nilai as $n)
                    <span class="badge badge-success">{{ ucfirst(str_replace('_', ' ', $n->jenis_penilai)) }}: {{ $n->nilai_total }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <p>Belum ada jadwal ujian</p>
        <p style="color: var(--text-secondary); margin-top: 0.5rem;">Jadwal ujian akan muncul setelah dijadwalkan oleh admin</p>
    </div>
    @endif
</div>
@endsection
