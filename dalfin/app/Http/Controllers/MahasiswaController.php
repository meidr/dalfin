<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PengajuanJudul;
use App\Models\Dokumen;
use App\Models\Bimbingan;
use App\Models\JadwalUjian;
use App\Models\ProgressSkripsi;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $progress = $user->progressSkripsi;
        
        $pengajuanJudul = $user->pengajuanJudul()->latest()->first();
        $pembimbingPenguji = $user->pembimbingPenguji;
        $dokumen = $user->dokumen()->latest()->take(5)->get();
        $bimbingan = $user->bimbinganSebagaiMahasiswa()->latest()->take(5)->get();
        $jadwalUjian = $user->jadwalUjian()
            ->where('tanggal_waktu', '>=', now())
            ->orderBy('tanggal_waktu')
            ->first();
        
        $nilai = Nilai::where('mahasiswa_id', $user->id)->get();
        $nilaiRata = $nilai->avg('nilai_total');

        return view('mahasiswa.dashboard', compact(
            'progress', 
            'pengajuanJudul', 
            'pembimbingPenguji', 
            'dokumen', 
            'bimbingan',
            'jadwalUjian',
            'nilai',
            'nilaiRata'
        ));
    }

    // ===== PENGAJUAN JUDUL =====
    public function pengajuanJudul()
    {
        $pengajuan = auth()->user()->pengajuanJudul()->latest()->get();
        return view('mahasiswa.pengajuan-judul.index', compact('pengajuan'));
    }

    public function createPengajuanJudul()
    {
        return view('mahasiswa.pengajuan-judul.create');
    }

    public function storePengajuanJudul(Request $request)
    {
        $request->validate([
            'judul_1' => ['required', 'string', 'max:500'],
            'judul_2' => ['nullable', 'string', 'max:500'],
            'judul_3' => ['nullable', 'string', 'max:500'],
        ]);

        PengajuanJudul::create([
            'mahasiswa_id' => auth()->id(),
            'judul_1' => $request->judul_1,
            'judul_2' => $request->judul_2,
            'judul_3' => $request->judul_3,
            'status' => 'pending',
        ]);

        return redirect()->route('mahasiswa.pengajuan-judul')->with('success', 'Pengajuan judul berhasil dikirim!');
    }

    // ===== UPLOAD DOKUMEN =====
    public function dokumen()
    {
        $dokumen = auth()->user()->dokumen()->latest()->paginate(15);
        return view('mahasiswa.dokumen.index', compact('dokumen'));
    }

    public function uploadDokumen()
    {
        return view('mahasiswa.dokumen.upload');
    }

    public function storeDokumen(Request $request)
    {
        $request->validate([
            'tipe' => ['required', 'in:proposal,bab1,bab2,bab3,bab4,bab5,draft_lengkap,revisi,naskah_final'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . $request->tipe . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('dokumen/' . auth()->id(), $filename, 'public');

        Dokumen::create([
            'mahasiswa_id' => auth()->id(),
            'tipe' => $request->tipe,
            'nama_file' => $file->getClientOriginalName(),
            'path' => $path,
            'status' => 'pending',
        ]);

        // Update progress based on document type
        $this->updateProgressFromDokumen($request->tipe);

        return redirect()->route('mahasiswa.dokumen')->with('success', 'Dokumen berhasil diupload!');
    }

    private function updateProgressFromDokumen($tipe)
    {
        $progress = auth()->user()->progressSkripsi;
        if (!$progress) return;

        $statusMap = [
            'proposal' => 'proposal_upload',
            'bab1' => 'bab_1_3',
            'bab2' => 'bab_1_3',
            'bab3' => 'bab_1_3',
            'bab4' => 'bab_4_5',
            'bab5' => 'bab_4_5',
            'draft_lengkap' => 'draft_lengkap',
            'naskah_final' => 'revisi_pasca_sidang',
        ];

        if (isset($statusMap[$tipe])) {
            $newStatus = $statusMap[$tipe];
            $statusOrder = [
                'pengajuan_judul', 'judul_disetujui', 'pembimbing_ditentukan', 
                'proposal_upload', 'seminar_proposal', 'bab_1_3', 'bab_4_5',
                'draft_lengkap', 'layak_ujian', 'sidang', 'revisi_pasca_sidang', 'lulus'
            ];
            
            $currentIndex = array_search($progress->status, $statusOrder);
            $newIndex = array_search($newStatus, $statusOrder);
            
            if ($newIndex > $currentIndex) {
                $progress->status = $newStatus;
                $progress->updatePersentase();
            }
        }
    }

    // ===== BIMBINGAN =====
    public function bimbingan()
    {
        $bimbingan = auth()->user()->bimbinganSebagaiMahasiswa()->with('dosen')->latest()->paginate(15);
        $pembimbingPenguji = auth()->user()->pembimbingPenguji;
        
        return view('mahasiswa.bimbingan.index', compact('bimbingan', 'pembimbingPenguji'));
    }

    public function createBimbingan()
    {
        $pembimbingPenguji = auth()->user()->pembimbingPenguji;
        if (!$pembimbingPenguji) {
            return redirect()->route('mahasiswa.bimbingan')->with('error', 'Anda belum memiliki pembimbing!');
        }

        $dosen = collect([$pembimbingPenguji->pembimbing1, $pembimbingPenguji->pembimbing2])->filter();
        return view('mahasiswa.bimbingan.create', compact('dosen'));
    }

    public function storeBimbingan(Request $request)
    {
        $request->validate([
            'dosen_id' => ['required', 'exists:users,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam' => ['nullable', 'date_format:H:i'],
            'catatan_mahasiswa' => ['nullable', 'string', 'max:1000'],
        ]);

        $lastBimbingan = auth()->user()->bimbinganSebagaiMahasiswa()->max('pertemuan_ke') ?? 0;

        Bimbingan::create([
            'mahasiswa_id' => auth()->id(),
            'dosen_id' => $request->dosen_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'catatan_mahasiswa' => $request->catatan_mahasiswa,
            'status' => 'dijadwalkan',
            'pertemuan_ke' => $lastBimbingan + 1,
        ]);

        return redirect()->route('mahasiswa.bimbingan')->with('success', 'Jadwal bimbingan berhasil dibuat!');
    }

    // ===== JADWAL UJIAN =====
    public function jadwalUjian()
    {
        $jadwal = auth()->user()->jadwalUjian()->with('nilai')->orderByDesc('tanggal_waktu')->get();
        return view('mahasiswa.jadwal-ujian', compact('jadwal'));
    }

    // ===== NILAI =====
    public function nilai()
    {
        $nilai = Nilai::where('mahasiswa_id', auth()->id())->with('dosen', 'jadwalUjian')->get();
        $progress = auth()->user()->progressSkripsi;
        
        return view('mahasiswa.nilai', compact('nilai', 'progress'));
    }

    // ===== CETAK DOKUMEN =====
    public function cetakLembarBimbingan()
    {
        $user = auth()->user();
        $bimbingan = $user->bimbinganSebagaiMahasiswa()->with('dosen')->get();
        $pembimbingPenguji = $user->pembimbingPenguji;

        return view('mahasiswa.cetak.lembar-bimbingan', compact('user', 'bimbingan', 'pembimbingPenguji'));
    }

    public function cetakLembarPengesahan()
    {
        $user = auth()->user();
        $progress = $user->progressSkripsi;
        $pembimbingPenguji = $user->pembimbingPenguji;
        $pengajuanJudul = $user->pengajuanJudul()->where('status', 'disetujui')->first();

        if (!$progress || $progress->status_kelulusan !== 'lulus') {
            return redirect()->back()->with('error', 'Anda belum dinyatakan lulus!');
        }

        return view('mahasiswa.cetak.lembar-pengesahan', compact('user', 'progress', 'pembimbingPenguji', 'pengajuanJudul'));
    }

    // ===== PROFILE EDIT =====
    public function editProfile()
    {
        $user = auth()->user();
        $canUpdate = $user->profile_update_count < 2;
        $remainingUpdates = 2 - $user->profile_update_count;
        
        return view('mahasiswa.profile', compact('user', 'canUpdate', 'remainingUpdates'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        // Check if user has remaining updates
        if ($user->profile_update_count >= 2) {
            return back()->with('error', 'Anda sudah mencapai batas maksimal update profil (2 kali). Hubungi admin untuk perubahan lebih lanjut.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $dataUpdated = false;
        
        // Check if critical fields are changed
        $criticalFields = ['name', 'nim_nip', 'no_hp', 'alamat'];
        foreach ($criticalFields as $field) {
            if ($request->filled($field) && $request->$field !== $user->$field) {
                $dataUpdated = true;
                break;
            }
        }

        // Update fields
        $user->update($request->only(['name', 'nim_nip', 'no_hp', 'alamat']));

        // Handle foto
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->update(['foto' => $request->file('foto')->store('avatars', 'public')]);
            $dataUpdated = true;
        }

        // Increment update count if critical data was changed
        if ($dataUpdated) {
            $user->update(['profile_update_count' => $user->profile_update_count + 1]);
        }

        $remaining = 2 - $user->profile_update_count;
        return back()->with('success', "Profil berhasil diperbarui! Sisa kesempatan update: {$remaining}x");
    }

    // ===== REVISION DEADLINE CHECK =====
    public function canUploadRevision()
    {
        $user = auth()->user();
        
        // Get the latest sidang skripsi that is completed
        $latestSidang = $user->jadwalUjian()
            ->where('jenis', 'sidang_skripsi')
            ->where('status', 'selesai')
            ->latest('tanggal_waktu')
            ->first();

        if (!$latestSidang) {
            return ['can_upload' => false, 'message' => 'Anda belum mengikuti sidang skripsi.', 'deadline' => null];
        }

        $deadline = $latestSidang->tanggal_waktu->addDays(14);
        $now = now();

        if ($now->isAfter($deadline)) {
            return [
                'can_upload' => false, 
                'message' => 'Batas waktu upload revisi (2 minggu) sudah terlewat. Silakan ajukan ujian skripsi ulang.',
                'deadline' => $deadline,
                'days_passed' => $now->diffInDays($deadline)
            ];
        }

        return [
            'can_upload' => true,
            'message' => 'Anda dapat mengupload revisi.',
            'deadline' => $deadline,
            'days_remaining' => $now->diffInDays($deadline)
        ];
    }
}
