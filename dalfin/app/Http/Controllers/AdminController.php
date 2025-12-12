<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Prodi;
use App\Models\TahunAkademik;
use App\Models\PengajuanJudul;
use App\Models\PembimbingPenguji;
use App\Models\JadwalUjian;
use App\Models\ProgressSkripsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_admin' => User::where('role', 'admin')->count(),
            'total_mahasiswa' => User::mahasiswa()->count(),
            'total_dosen' => User::dosen()->count(),
            'total_prodi' => Prodi::count(),
            'pengajuan_pending' => PengajuanJudul::where('status', 'pending')->count(),
            'ujian_terjadwal' => JadwalUjian::where('status', 'dijadwalkan')->count(),
            'mahasiswa_lulus' => ProgressSkripsi::where('status_kelulusan', 'lulus')->count(),
        ];

        $recentPengajuan = PengajuanJudul::with('mahasiswa')
            ->latest()
            ->take(5)
            ->get();

        $upcomingUjian = JadwalUjian::with('mahasiswa')
            ->where('status', 'dijadwalkan')
            ->where('tanggal_waktu', '>=', now())
            ->orderBy('tanggal_waktu')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPengajuan', 'upcomingUjian'));
    }

    // ===== USER MANAGEMENT =====
    public function users()
    {
        $users = User::with('prodi')->paginate(15);
        $prodi = Prodi::all();
        return view('admin.users.index', compact('users', 'prodi'));
    }

    public function createUser()
    {
        $prodi = Prodi::all();
        return view('admin.users.create', compact('prodi'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,dosen,mahasiswa'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'prodi_id' => ['nullable', 'exists:prodi,id'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nim_nip' => $request->nim_nip,
            'prodi_id' => $request->prodi_id,
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('avatars', 'public');
        }

        $user = User::create($data);

        // Create progress record for mahasiswa
        if ($request->role === 'mahasiswa') {
            ProgressSkripsi::create([
                'mahasiswa_id' => $user->id,
                'status' => 'pengajuan_judul',
                'persentase' => 0,
            ]);
        }

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
    }

    public function editUser(User $user)
    {
        $prodi = Prodi::all();
        return view('admin.users.edit', compact('user', 'prodi'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,dosen,mahasiswa'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'prodi_id' => ['nullable', 'exists:prodi,id'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->update($request->only(['name', 'email', 'role', 'nim_nip', 'prodi_id', 'no_hp']));

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->update(['foto' => $request->file('foto')->store('avatars', 'public')]);
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui!');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus!');
    }

    // ===== CSV IMPORT =====
    public function importUsers(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls'],
            'prodi_id' => ['nullable', 'exists:prodi,id'],
        ]);

        try {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            
            // Handle CSV files
            if (in_array($extension, ['csv', 'txt'])) {
                $rows = array_map('str_getcsv', file($file->getPathname()));
            } else {
                // For Excel files, try simple parsing
                return back()->with('error', 'Untuk import Excel, silakan convert ke CSV terlebih dahulu.');
            }
            
            // Skip header row
            $header = array_shift($rows);
            $imported = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                // Skip empty rows
                if (empty($row[0]) || empty($row[1])) continue;

                $name = trim($row[0] ?? '');
                $email = trim($row[1] ?? '');
                $nim_nip = trim($row[2] ?? '');
                $prodi_id = !empty($row[3]) ? (int)$row[3] : $request->prodi_id;
                $no_hp = trim($row[4] ?? '');

                // Validate email
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Baris " . ($index + 2) . ": Email tidak valid";
                    continue;
                }

                // Check if email exists
                if (User::where('email', $email)->exists()) {
                    $errors[] = "Baris " . ($index + 2) . ": Email {$email} sudah terdaftar";
                    continue;
                }

                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'role' => 'mahasiswa',
                    'nim_nip' => $nim_nip ?: null,
                    'prodi_id' => $prodi_id ?: null,
                    'no_hp' => $no_hp ?: null,
                ]);

                ProgressSkripsi::create([
                    'mahasiswa_id' => $user->id,
                    'status' => 'pengajuan_judul',
                    'persentase' => 0,
                ]);

                $imported++;
            }

            $message = "{$imported} mahasiswa berhasil diimport.";
            if (count($errors) > 0) {
                $message .= " " . count($errors) . " gagal.";
            }
            $message .= " Password default: password123";

            return redirect()->route('admin.users')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $prodi = Prodi::all();
        
        $callback = function() use ($prodi) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8 compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, ['name', 'email', 'nim_nip', 'prodi_id', 'no_hp']);
            
            // Example rows
            fputcsv($file, ['Andi Pratama', 'andi.pratama@email.com', '2024103001', '1', '081234567890']);
            fputcsv($file, ['Budi Santoso', 'budi.santoso@email.com', '2024103002', '1', '081234567891']);
            fputcsv($file, ['Citra Dewi', 'citra.dewi@email.com', '2024103003', '2', '081234567892']);
            
            // Empty row
            fputcsv($file, []);
            
            // Prodi reference
            fputcsv($file, ['=== REFERENSI PRODI ID ===']);
            foreach ($prodi as $p) {
                fputcsv($file, ["prodi_id: {$p->id}", "{$p->nama} ({$p->jenjang})"]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_mahasiswa.csv"',
        ]);
    }

    // ===== PRODI MANAGEMENT =====
    public function prodi()
    {
        $prodi = Prodi::withCount(['mahasiswa', 'dosen'])->paginate(15);
        return view('admin.prodi.index', compact('prodi'));
    }

    public function storeProdi(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'in:S1,S2'],
            'kode' => ['required', 'string', 'max:20', 'unique:prodi'],
        ]);

        Prodi::create($request->only(['nama', 'jenjang', 'kode']));

        return redirect()->route('admin.prodi')->with('success', 'Program studi berhasil ditambahkan!');
    }

    public function updateProdi(Request $request, Prodi $prodi)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'in:S1,S2'],
            'kode' => ['required', 'string', 'max:20', 'unique:prodi,kode,' . $prodi->id],
        ]);

        $prodi->update($request->only(['nama', 'jenjang', 'kode']));

        return redirect()->route('admin.prodi')->with('success', 'Program studi berhasil diperbarui!');
    }

    public function deleteProdi(Prodi $prodi)
    {
        if ($prodi->users()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus prodi yang memiliki user!');
        }

        $prodi->delete();
        return redirect()->route('admin.prodi')->with('success', 'Program studi berhasil dihapus!');
    }

    // ===== TAHUN AKADEMIK =====
    public function tahunAkademik()
    {
        $tahunAkademik = TahunAkademik::orderByDesc('tahun')->paginate(15);
        return view('admin.tahun-akademik.index', compact('tahunAkademik'));
    }

    public function storeTahunAkademik(Request $request)
    {
        $request->validate([
            'tahun' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ]);

        // Jika set aktif, nonaktifkan yang lain
        if ($request->has('aktif') && $request->aktif) {
            TahunAkademik::where('aktif', true)->update(['aktif' => false]);
        }

        TahunAkademik::create([
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.tahun-akademik')->with('success', 'Tahun akademik berhasil ditambahkan!');
    }

    public function setAktifTahunAkademik(TahunAkademik $tahunAkademik)
    {
        TahunAkademik::where('aktif', true)->update(['aktif' => false]);
        $tahunAkademik->update(['aktif' => true]);

        return redirect()->route('admin.tahun-akademik')->with('success', 'Tahun akademik aktif berhasil diubah!');
    }

    // ===== PEMBIMBING PENGUJI =====
    public function pembimbingPenguji()
    {
        $data = PembimbingPenguji::with(['mahasiswa', 'pembimbing1', 'pembimbing2', 'penguji1', 'penguji2'])
            ->paginate(15);
        $mahasiswa = User::mahasiswa()->doesntHave('pembimbingPenguji')->get();
        $dosen = User::dosen()->get();

        return view('admin.pembimbing-penguji.index', compact('data', 'mahasiswa', 'dosen'));
    }

    public function storePembimbingPenguji(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => ['required', 'exists:users,id', 'unique:pembimbing_penguji,mahasiswa_id'],
            'pembimbing1_id' => ['required', 'exists:users,id'],
            'pembimbing2_id' => ['nullable', 'exists:users,id'],
            'penguji1_id' => ['nullable', 'exists:users,id'],
            'penguji2_id' => ['nullable', 'exists:users,id'],
        ]);

        PembimbingPenguji::create($request->only([
            'mahasiswa_id', 'pembimbing1_id', 'pembimbing2_id', 'penguji1_id', 'penguji2_id'
        ]));

        // Update progress
        $progress = ProgressSkripsi::where('mahasiswa_id', $request->mahasiswa_id)->first();
        if ($progress && $progress->status === 'judul_disetujui') {
            $progress->update(['status' => 'pembimbing_ditentukan']);
            $progress->updatePersentase();
        }

        return redirect()->route('admin.pembimbing-penguji')->with('success', 'Pembimbing & penguji berhasil ditentukan!');
    }

    public function updatePembimbingPenguji(Request $request, PembimbingPenguji $pembimbingPenguji)
    {
        $request->validate([
            'pembimbing1_id' => ['required', 'exists:users,id'],
            'pembimbing2_id' => ['nullable', 'exists:users,id'],
            'penguji1_id' => ['nullable', 'exists:users,id'],
            'penguji2_id' => ['nullable', 'exists:users,id'],
        ]);

        $pembimbingPenguji->update($request->only([
            'pembimbing1_id', 'pembimbing2_id', 'penguji1_id', 'penguji2_id'
        ]));

        return redirect()->route('admin.pembimbing-penguji')->with('success', 'Data berhasil diperbarui!');
    }

    // ===== JADWAL UJIAN =====
    public function jadwalUjian()
    {
        $jadwal = JadwalUjian::with('mahasiswa')->orderByDesc('tanggal_waktu')->paginate(15);
        $mahasiswa = User::mahasiswa()->get();

        return view('admin.jadwal-ujian.index', compact('jadwal', 'mahasiswa'));
    }

    public function storeJadwalUjian(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => ['required', 'exists:users,id'],
            'jenis' => ['required', 'in:seminar_proposal,sidang_skripsi,sidang_thesis'],
            'tanggal_waktu' => ['required', 'date', 'after:now'],
            'ruang' => ['nullable', 'string', 'max:100'],
        ]);

        JadwalUjian::create($request->only(['mahasiswa_id', 'jenis', 'tanggal_waktu', 'ruang']));

        return redirect()->route('admin.jadwal-ujian')->with('success', 'Jadwal ujian berhasil ditambahkan!');
    }

    public function updateJadwalUjian(Request $request, JadwalUjian $jadwalUjian)
    {
        $request->validate([
            'tanggal_waktu' => ['required', 'date'],
            'ruang' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:dijadwalkan,selesai,ditunda,dibatalkan'],
        ]);

        $jadwalUjian->update($request->only(['tanggal_waktu', 'ruang', 'status']));

        return redirect()->route('admin.jadwal-ujian')->with('success', 'Jadwal ujian berhasil diperbarui!');
    }

    // ===== MONITORING =====
    public function monitoring()
    {
        $progress = ProgressSkripsi::with(['mahasiswa.prodi', 'mahasiswa.pembimbingPenguji'])
            ->paginate(15);

        return view('admin.monitoring', compact('progress'));
    }

    public function verifikasiKelulusan(Request $request, ProgressSkripsi $progress)
    {
        $request->validate([
            'status_kelulusan' => ['required', 'in:lulus,tidak_lulus'],
            'nilai_huruf' => ['nullable', 'string', 'max:5'],
        ]);

        $progress->update([
            'status_kelulusan' => $request->status_kelulusan,
            'nilai_huruf' => $request->nilai_huruf,
            'tanggal_lulus' => $request->status_kelulusan === 'lulus' ? now() : null,
            'status' => $request->status_kelulusan === 'lulus' ? 'lulus' : $progress->status,
            'persentase' => $request->status_kelulusan === 'lulus' ? 100 : $progress->persentase,
        ]);

        return redirect()->route('admin.monitoring')->with('success', 'Status kelulusan berhasil diperbarui!');
    }
}
