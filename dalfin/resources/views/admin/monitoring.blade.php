@extends('layouts.dalfin')

@section('title', 'Monitoring Progress')

@section('content')
<div class="page-header">
    <h1 class="page-title">Monitoring Progress</h1>
    <p class="page-subtitle">Pantau progress skripsi/thesis seluruh mahasiswa</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-line"></i> Daftar Progress Mahasiswa</h3>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Prodi</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Kelulusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($progress as $p)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.75rem;">
                                {{ strtoupper(substr($p->mahasiswa->name ?? 'X', 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight: 500;">{{ $p->mahasiswa->name ?? '-' }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ $p->mahasiswa->nim_nip ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $p->mahasiswa->prodi->nama ?? '-' }}</td>
                    <td><span class="badge badge-primary">{{ $p->status_label }}</span></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div class="progress-bar" style="width: 80px; height: 8px;">
                                <div class="progress-fill" style="width: {{ $p->persentase }}%;"></div>
                            </div>
                            <span style="font-size: 0.85rem;">{{ $p->persentase }}%</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $p->status_kelulusan_badge }}">
                            {{ $p->status_kelulusan === 'lulus' ? 'LULUS' : ($p->status_kelulusan === 'tidak_lulus' ? 'TIDAK LULUS' : 'Belum') }}
                        </span>
                    </td>
                    <td>
                        @if($p->status === 'sidang' || $p->status === 'revisi_pasca_sidang')
                        <button onclick="openVerifikasiModal({{ $p->id }}, '{{ $p->mahasiswa->name ?? '' }}')" 
                                class="btn btn-sm btn-success">
                            <i class="fas fa-check"></i> Verifikasi
                        </button>
                        @else
                        <span style="color: var(--text-secondary); font-size: 0.85rem;">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-chart-line"></i>
                            <p>Belum ada data progress</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $progress->links() }}
    </div>
</div>

<!-- Verifikasi Modal -->
<div class="modal-backdrop" id="verifikasiModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Verifikasi Kelulusan</h3>
            <button class="modal-close" onclick="closeModal('verifikasiModal')">&times;</button>
        </div>
        <form id="verifikasiForm" method="POST">
            @csrf
            <div class="modal-body">
                <p style="margin-bottom: 1rem;">Verifikasi kelulusan untuk: <strong id="verifikasiNama"></strong></p>
                
                <div class="form-group">
                    <label class="form-label">Status Kelulusan *</label>
                    <select name="status_kelulusan" class="form-control" required>
                        <option value="lulus">LULUS</option>
                        <option value="tidak_lulus">TIDAK LULUS</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nilai Huruf</label>
                    <select name="nilai_huruf" class="form-control">
                        <option value="">Pilih Nilai</option>
                        <option value="A">A</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B">B</option>
                        <option value="B-">B-</option>
                        <option value="C+">C+</option>
                        <option value="C">C</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('verifikasiModal')">Batal</button>
                <button type="submit" class="btn btn-success">Verifikasi</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openVerifikasiModal(id, nama) {
    document.getElementById('verifikasiForm').action = '/admin/monitoring/' + id + '/verifikasi';
    document.getElementById('verifikasiNama').textContent = nama;
    openModal('verifikasiModal');
}
</script>
@endsection
