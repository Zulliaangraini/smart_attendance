<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller 
{

    public function index()
    {
        $riwayatAbsen = Attendance::where('user_id', Auth::id())->orderBy('tanggal', 'desc')->get();

        $riwayatApel = Attendance::where('user_id', Auth::id())->where('jenis_kegiatan', 'Apel')->get();
        $riwayatSenam = Attendance::where('user_id', Auth::id())->where('jenis_kegiatan', 'Senam')->get();

        return view('dashboard', compact('riwayatAbsen', 'riwayatApel', 'riwayatSenam'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'latitude'    => 'required|string',
            'longitude'   => 'required|string',
            'status_apel' => 'required|string', // Ini berisi 'Apel' atau 'Senam'
            'jenis_absen' => 'required|string',
        ]);

        $now = Carbon::now('Asia/Jakarta');
        $user = Auth::user(); // Mendapatkan data user yang sedang login
        $userId = $user->id;
        $hariIni = $now->format('l'); // Mendapatkan nama hari (Monday, Wednesday, etc)
        $jamSekarang = $now->format('H:i:s');

        // 2. Validasi Jam Operasional (Senin - Jumat, 07:00 - 16:00)
        if ($now->isWeekend() || $jamSekarang < '07:00:00' || $jamSekarang > '16:00:00') {
            return redirect()->back()->withErrors(['message' => 'Absensi hanya dibuka Senin-Jumat pukul 07:00 - 16:00.']);
        }

        // 3. Logika Jadwal Spesifik
        if ($request->status_apel === 'Apel') {
            if ($hariIni !== 'Monday') {
                return redirect()->back()->withErrors(['message' => 'Hari ini bukan jadwal Apel (Hanya Senin).']);
            }
            // Validasi keterlambatan Apel (batas 08:00)
            if ($jamSekarang > '08:00:00') {
                $request->merge(['jenis_absen' => 'Terlambat']); 
            }
        } 
        elseif ($request->status_apel === 'Senam') {
            if ($hariIni !== 'Wednesday') {
                return redirect()->back()->withErrors(['message' => 'Hari ini bukan jadwal Senam (Hanya Rabu).']);
            }
            // Validasi keterlambatan Senam (batas 09:00)
            if ($jamSekarang > '09:00:00') {
                $request->merge(['jenis_absen' => 'Terlambat']);
            }
        }

        // 4. Cek Ganda Absen
        $sudahAbsen = Attendance::where('user_id', $userId)
            ->where('tanggal', $now->toDateString())
            ->where('jenis_kegiatan', $request->status_apel)
            ->exists();

        if ($sudahAbsen) {
            return redirect()->back()->withErrors(['message' => 'Anda sudah melakukan absensi ' . $request->status_apel . ' hari ini!']);
        }

        // 5. Simpan ke Database (Termasuk Nama Pengguna)
        Attendance::create([
            'user_id'        => $userId,
            'nama'           => $user->name, // Menyimpan nama lengkap user (misal: Zullia Angraini)
            'tanggal'        => $now->toDateString(),
            'jam_masuk'      => $jamSekarang,
            'jenis_kegiatan' => $request->status_apel,
            'status'         => $request->jenis_absen, // Akan menjadi 'Terlambat' jika validasi jam di atas terpenuhi
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'keterangan'     => 'Absen masuk mandiri via Face Recognition & GPS',
        ]);

        return redirect()->back()->with('success', 'Presensi berhasil dicatat: ' . $request->status_apel);
    }

    public function rekap(Request $request)
    {
        $bulan = $request->input('bulan'); // Format: '01', '02', dst.
        $tahun = $request->input('tahun'); // Format: '2026', dst.

        // Query untuk menyaring data berdasarkan bulan dan tahun tanpa mengubah data asli
        $query = Attendance::query();

        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        $dataRekap = $query->orderBy('tanggal', 'desc')->get();

        return view('attendances.rekap', compact('dataRekap', 'bulan', 'tahun'));
    }
}