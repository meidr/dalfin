@extends('layouts.dalfin')

@section('title', 'Mahasiswa Bimbingan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Mahasiswa Bimbingan</h1>
    <p class="page-subtitle">Daftar mahasiswa yang Anda bimbing</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users"></i> Daftar Mahasiswa</h3>
    </div>

    @if($mahasiswa->count() > 0)
    <div style="display: grid; gap: 1rem;">
        @foreach($mahasiswa as $m)
        <div class="card" style="background: var(--dark); margin-bottom: 0;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="user-avatar" style="width: 50px; height: 50px;">
                        {{ strtoupper(substr($m->mahasiswa->name ?? 'X', 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 1.1rem;">{{ $m->mahasiswa->name ?? '-' }}</div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;">{{ $m->mahasiswa->nim_nip ?? '-' }} | {{ $m->mahasiswa->prodi->nama ?? '-' }}</div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <span class="badge badge-primary">{{ $m->mahasiswa->progressSkripsi->status_label ?? 'Belum mulai' }}</span>
                    <div style="margin-top: 0.5rem;">
                        <div class="progress-bar" style="width: 100px; height: 8px;">
                            <div class="progress-fill" style="width: {{ $m->mahasiswa->progressSkripsi->persentase ?? 0 }}%;"></div>
                        </div>
                        <span style="font-size: 0.75rem; color: var(--text-secondary);">{{ $m->mahasiswa->progressSkripsi->persentase ?? 0 }}%</span>
                    </div>
                </div>
            </div>
            
            @if($m->mahasiswa->pengajuanJudul->where('status', 'disetujui')->first())
            <div style="margin-top: 1rem; padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 8px;">
                <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Judul:</div>
                <p style="font-size: 0.9rem;">{{ $m->mahasiswa->pengajuanJudul->where('status', 'disetujui')->first()->judul_terpilih }}</p>
            </div>
            @endif

            <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                <a href="{{ route('dosen.mahasiswa.detail', $m->mahasiswa) }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-eye"></i> Detail
                </a>
                @if(in_array($m->mahasiswa->progressSkripsi->status ?? '', ['draft_lengkap', 'bab_4_5']))
                <form action="{{ route('dosen.mahasiswa.layak-ujian', $m->mahasiswa) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Yakin mahasiswa ini layak ujian?')">
                        <i class="fas fa-check"></i> Layak Ujian
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $mahasiswa->links() }}
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-users"></i>
        <p>Anda belum memiliki mahasiswa bimbingan</p>
    </div>
    @endif
</div>
@endsection
