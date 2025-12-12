<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bimbingan;
use App\Models\BeritaAcara;
use App\Models\JadwalUjian;
use App\Models\PembimbingPenguji;
use App\Models\PengajuanJudul;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PDFController extends Controller
{
    // ===== MAHASISWA: LEMBAR BIMBINGAN =====
    public function lembarBimbingan()
    {
        $user = auth()->user();
        $bimbingan = Bimbingan::where('mahasiswa_id', $user->id)
            ->with('dosen')
            ->orderBy('pertemuan_ke')
            ->get();
        
        $pembimbingPenguji = PembimbingPenguji::where('mahasiswa_id', $user->id)
            ->with(['pembimbing1', 'pembimbing2'])
            ->first();
        
        $pengajuan = PengajuanJudul::where('mahasiswa_id', $user->id)
            ->where('status', 'disetujui')
            ->first();

        $pdf = Pdf::loadView('pdf.lembar-bimbingan', compact('user', 'bimbingan', 'pembimbingPenguji', 'pengajuan'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('lembar_bimbingan_' . $user->nim_nip . '.pdf');
    }

    // ===== MAHASISWA: BERITA ACARA SIDANG =====
    public function beritaAcaraSidang()
    {
        $user = auth()->user();
        
        // Get the latest completed exam
        $jadwalUjian = JadwalUjian::where('mahasiswa_id', $user->id)
            ->where('jenis', 'sidang_skripsi')
            ->where('status', 'selesai')
            ->with('nilai')
            ->latest('tanggal_waktu')
            ->first();

        if (!$jadwalUjian) {
            return back()->with('error', 'Berita acara belum tersedia. Sidang skripsi belum selesai.');
        }

        $beritaAcara = BeritaAcara::where('jadwal_ujian_id', $jadwalUjian->id)->first();
        
        $pembimbingPenguji = PembimbingPenguji::where('mahasiswa_id', $user->id)
            ->with(['pembimbing1', 'pembimbing2', 'penguji1', 'penguji2'])
            ->first();
        
        $pengajuan = PengajuanJudul::where('mahasiswa_id', $user->id)
            ->where('status', 'disetujui')
            ->first();

        $pdf = Pdf::loadView('pdf.berita-acara', compact('user', 'jadwalUjian', 'beritaAcara', 'pembimbingPenguji', 'pengajuan'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('berita_acara_sidang_' . $user->nim_nip . '.pdf');
    }

    // ===== DOSEN: SK PEMBIMBING =====
    public function skPembimbing(PembimbingPenguji $assignment)
    {
        $dosen = auth()->user();
        
        // Verify this dosen is pembimbing
        if ($assignment->pembimbing1_id !== $dosen->id && $assignment->pembimbing2_id !== $dosen->id) {
            return back()->with('error', 'Anda bukan pembimbing mahasiswa ini.');
        }

        $assignment->load(['mahasiswa.prodi', 'pembimbing1', 'pembimbing2']);
        
        $pengajuan = PengajuanJudul::where('mahasiswa_id', $assignment->mahasiswa_id)
            ->where('status', 'disetujui')
            ->first();

        $isPembimbing1 = $assignment->pembimbing1_id === $dosen->id;

        $pdf = Pdf::loadView('pdf.sk-pembimbing', compact('dosen', 'assignment', 'pengajuan', 'isPembimbing1'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('sk_pembimbing_' . $assignment->mahasiswa->nim_nip . '.pdf');
    }

    // ===== DOSEN: SK PENGUJI =====
    public function skPenguji(PembimbingPenguji $assignment)
    {
        $dosen = auth()->user();
        
        // Verify this dosen is penguji
        if ($assignment->penguji1_id !== $dosen->id && $assignment->penguji2_id !== $dosen->id) {
            return back()->with('error', 'Anda bukan penguji mahasiswa ini.');
        }

        $assignment->load(['mahasiswa.prodi', 'penguji1', 'penguji2']);
        
        $pengajuan = PengajuanJudul::where('mahasiswa_id', $assignment->mahasiswa_id)
            ->where('status', 'disetujui')
            ->first();

        $isPenguji1 = $assignment->penguji1_id === $dosen->id;

        $pdf = Pdf::loadView('pdf.sk-penguji', compact('dosen', 'assignment', 'pengajuan', 'isPenguji1'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('sk_penguji_' . $assignment->mahasiswa->nim_nip . '.pdf');
    }
}
