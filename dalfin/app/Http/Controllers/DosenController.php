<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PengajuanJudul;
use App\Models\Dokumen;
use App\Models\Bimbingan;
use App\Models\JadwalUjian;
use App\Models\PembimbingPenguji;
use App\Models\ProgressSkripsi;
use App\Models\Nilai;
use App\Models\BeritaAcara;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        // Mahasiswa bimbingan
        $mahasiswaBimbingan = PembimbingPenguji::where('pembimbing1_id', $user->id)
            ->orWhere('pembimbing2_id', $user->id)
            ->with('mahasiswa.progressSkripsi')
            ->get();

        // Mahasiswa yang diuji
        $mahasiswaUji = PembimbingPenguji::where('penguji1_id', $user->id)
            ->orWhere('penguji2_id', $user->id)
            ->with('mahasiswa')
            ->get();

        // Pengajuan judul pending (untuk pembimbing)
        $pengajuanPending = PengajuanJudul::whereHas('mahasiswa.pembimbingPenguji', function($q) use ($user) {
                $q->where('pembimbing1_id', $user->id)->orWhere('pembimbing2_id', $user->id);
            })
            ->where('status', 'pending')
            ->with('mahasiswa')
            ->get();

        // Jadwal bimbingan
        $jadwalBimbingan = Bimbingan::where('dosen_id', $user->id)
            ->where('status', 'dijadwalkan')
            ->where('tanggal', '>=', now()->toDateString())
            ->with('mahasiswa')
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        // Jadwal ujian mendatang
        $jadwalUjian = JadwalUjian::whereHas('mahasiswa.pembimbingPenguji', function($q) use ($user) {
                $q->where('penguji1_id', $user->id)
                    ->orWhere('penguji2_id', $user->id)
                    ->orWhere('pembimbing1_id', $user->id)
                    ->orWhere('pembimbing2_id', $user->id);
            })
            ->where('status', 'dijadwalkan')
            ->where('tanggal_waktu', '>=', now())
            ->with('mahasiswa')
            ->orderBy('tanggal_waktu')
            ->take(5)
            ->get();

        return view('dosen.dashboard', compact(
            'mahasiswaBimbingan', 
            'mahasiswaUji', 
            'pengajuanPending',
            'jadwalBimbingan',
            'jadwalUjian'
        ));
    }

    // ===== PEMBIMBING - PENGAJUAN JUDUL =====
    public function pengajuanJudul()
    {
        $user = auth()->user();
        
        $pengajuan = PengajuanJudul::whereHas('mahasiswa.pembimbingPenguji', function($q) use ($user) {
                $q->where('pembimbing1_id', $user->id)->orWhere('pembimbing2_id', $user->id);
            })
            ->with('mahasiswa')
            ->latest()
            ->paginate(15);

        return view('dosen.pembimbing.pengajuan-judul', compact('pengajuan'));
    }

    public function reviewPengajuanJudul(PengajuanJudul $pengajuanJudul)
    {
        return view('dosen.pembimbing.review-pengajuan', compact('pengajuanJudul'));
    }

    public function updatePengajuanJudul(Request $request, PengajuanJudul $pengajuanJudul)
    {
        $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,revisi'],
            'judul_terpilih' => ['required_if:status,disetujui', 'nullable', 'string'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengajuanJudul->update([
            'status' => $request->status,
            'judul_terpilih' => $request->status === 'disetujui' ? $request->judul_terpilih : null,
            'catatan' => $request->catatan,
            'disetujui_oleh' => auth()->id(),
            'tanggal_disetujui' => $request->status === 'disetujui' ? now() : null,
        ]);

        // Update progress jika disetujui
        if ($request->status === 'disetujui') {
            $progress = ProgressSkripsi::where('mahasiswa_id', $pengajuanJudul->mahasiswa_id)->first();
            if ($progress) {
                $progress->update(['status' => 'judul_disetujui']);
                $progress->updatePersentase();
            }
        }

        return redirect()->route('dosen.pengajuan-judul')->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    // ===== PEMBIMBING - MAHASISWA BIMBINGAN =====
    public function mahasiswaBimbingan()
    {
        $user = auth()->user();
        
        $mahasiswa = PembimbingPenguji::where('pembimbing1_id', $user->id)
            ->orWhere('pembimbing2_id', $user->id)
            ->with(['mahasiswa.progressSkripsi', 'mahasiswa.dokumen', 'mahasiswa.pengajuanJudul'])
            ->paginate(15);

        return view('dosen.pembimbing.mahasiswa-bimbingan', compact('mahasiswa'));
    }

    public function detailMahasiswa(User $user)
    {
        $user->load(['progressSkripsi', 'dokumen', 'pengajuanJudul', 'pembimbingPenguji', 'bimbinganSebagaiMahasiswa']);
        
        return view('dosen.pembimbing.detail-mahasiswa', compact('user'));
    }

    // ===== PEMBIMBING - DOKUMEN =====
    public function reviewDokumen(Dokumen $dokumen)
    {
        return view('dosen.pembimbing.review-dokumen', compact('dokumen'));
    }

    public function updateDokumen(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'status' => ['required', 'in:disetujui,revisi'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $dokumen->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
            'direview_oleh' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil direview!');
    }

    // ===== PEMBIMBING - BIMBINGAN =====
    public function jadwalBimbingan()
    {
        $bimbingan = Bimbingan::where('dosen_id', auth()->id())
            ->with('mahasiswa')
            ->latest()
            ->paginate(15);

        return view('dosen.pembimbing.jadwal-bimbingan', compact('bimbingan'));
    }

    public function updateBimbingan(Request $request, Bimbingan $bimbingan)
    {
        $request->validate([
            'catatan_dosen' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:dijadwalkan,selesai,dibatalkan'],
        ]);

        $bimbingan->update([
            'catatan_dosen' => $request->catatan_dosen,
            'status' => $request->status,
        ]);

        return redirect()->route('dosen.jadwal-bimbingan')->with('success', 'Bimbingan berhasil diperbarui!');
    }

    // ===== PEMBIMBING - VERIFIKASI LAYAK UJIAN =====
    public function verifikasiLayakUjian(User $user)
    {
        $progress = $user->progressSkripsi;
        
        if ($progress) {
            $progress->update(['status' => 'layak_ujian']);
            $progress->updatePersentase();
        }

        return redirect()->back()->with('success', 'Mahasiswa dinyatakan layak ujian!');
    }

    // ===== PENGUJI - MAHASISWA YANG DIUJI =====
    public function mahasiswaUji()
    {
        $user = auth()->user();
        
        $mahasiswa = PembimbingPenguji::where('penguji1_id', $user->id)
            ->orWhere('penguji2_id', $user->id)
            ->with(['mahasiswa.progressSkripsi', 'mahasiswa.jadwalUjian'])
            ->paginate(15);

        return view('dosen.penguji.mahasiswa-uji', compact('mahasiswa'));
    }

    // ===== PENGUJI - INPUT NILAI =====
    public function inputNilai(JadwalUjian $jadwalUjian)
    {
        $user = auth()->user();
        $mahasiswa = $jadwalUjian->mahasiswa;
        $pembimbingPenguji = $mahasiswa->pembimbingPenguji;

        // Determine jenis penilai
        $jenisPenilai = null;
        if ($pembimbingPenguji) {
            if ($pembimbingPenguji->pembimbing1_id == $user->id) $jenisPenilai = 'pembimbing1';
            elseif ($pembimbingPenguji->pembimbing2_id == $user->id) $jenisPenilai = 'pembimbing2';
            elseif ($pembimbingPenguji->penguji1_id == $user->id) $jenisPenilai = 'penguji1';
            elseif ($pembimbingPenguji->penguji2_id == $user->id) $jenisPenilai = 'penguji2';
        }

        $existingNilai = Nilai::where('jadwal_ujian_id', $jadwalUjian->id)
            ->where('dosen_id', $user->id)
            ->first();

        return view('dosen.penguji.input-nilai', compact('jadwalUjian', 'mahasiswa', 'jenisPenilai', 'existingNilai'));
    }

    public function storeNilai(Request $request, JadwalUjian $jadwalUjian)
    {
        $request->validate([
            'nilai_presentasi' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_materi' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_sikap' => ['required', 'numeric', 'min:0', 'max:100'],
            'jenis_penilai' => ['required', 'in:pembimbing1,pembimbing2,penguji1,penguji2'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $nilai = Nilai::updateOrCreate(
            [
                'jadwal_ujian_id' => $jadwalUjian->id,
                'dosen_id' => auth()->id(),
            ],
            [
                'mahasiswa_id' => $jadwalUjian->mahasiswa_id,
                'jenis_penilai' => $request->jenis_penilai,
                'nilai_presentasi' => $request->nilai_presentasi,
                'nilai_materi' => $request->nilai_materi,
                'nilai_sikap' => $request->nilai_sikap,
                'catatan' => $request->catatan,
            ]
        );

        $nilai->calculateTotal();
        $nilai->save();

        return redirect()->route('dosen.mahasiswa-uji')->with('success', 'Nilai berhasil disimpan!');
    }

    // ===== PENGUJI - BERITA ACARA =====
    public function uploadBeritaAcara(Request $request, JadwalUjian $jadwalUjian)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'catatan_revisi' => ['nullable', 'string', 'max:2000'],
            'rekomendasi' => ['required', 'in:lulus,lulus_dengan_revisi,tidak_lulus'],
        ]);

        $file = $request->file('file');
        $filename = time() . '_berita_acara_' . $file->getClientOriginalName();
        $path = $file->storeAs('berita_acara', $filename, 'public');

        BeritaAcara::updateOrCreate(
            [
                'jadwal_ujian_id' => $jadwalUjian->id,
                'dosen_id' => auth()->id(),
            ],
            [
                'file_path' => $path,
                'catatan_revisi' => $request->catatan_revisi,
                'rekomendasi' => $request->rekomendasi,
            ]
        );

        // Update jadwal status
        $jadwalUjian->update(['status' => 'selesai']);

        // Update progress
        $progress = ProgressSkripsi::where('mahasiswa_id', $jadwalUjian->mahasiswa_id)->first();
        if ($progress) {
            if ($request->rekomendasi === 'lulus') {
                $progress->update(['status' => 'lulus', 'persentase' => 100]);
            } else {
                $progress->update(['status' => 'revisi_pasca_sidang']);
                $progress->updatePersentase();
            }
        }

        return redirect()->route('dosen.mahasiswa-uji')->with('success', 'Berita acara berhasil diupload!');
    }
}
