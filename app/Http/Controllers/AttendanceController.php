<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller 
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $tahunIni = date('Y'); // Tahun berjalan (2026)
        
        // AMBIL BULAN DARI REQUEST (DROPDOWN), jika tidak ada gunakan bulan saat ini
        $bulanIni = $request->query('bulan', date('m')); 

        $riwayatAbsen = Attendance::where('user_id', $userId)->orderBy('tanggal', 'desc')->get();
        $riwayatApel = Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->get();
        $riwayatSenam = Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->get();

        // 1. Statistik Per Bulan (1 sampai 12)
        $statistikApelPerBulan = [];
        $statistikSenamPerBulan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $statistikApelPerBulan[$bulan] = [
                'tepat_waktu' => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->whereYear('tanggal', $tahunIni)->whereMonth('tanggal', $bulan)->where('status', 'Tepat Waktu')->count(),
                'terlambat'   => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->whereYear('tanggal', $tahunIni)->whereMonth('tanggal', $bulan)->where('status', 'Terlambat')->count(),
                'tidak_absen' => 0, // Sesuaikan jika ada rumus target
            ];

            $statistikSenamPerBulan[$bulan] = [
                'tepat_waktu' => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->whereYear('tanggal', $tahunIni)->whereMonth('tanggal', $bulan)->where('status', 'Tepat Waktu')->count(),
                'terlambat'   => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->whereYear('tanggal', $tahunIni)->whereMonth('tanggal', $bulan)->where('status', 'Terlambat')->count(),
                'tidak_absen' => 0,
            ];
        }

        // 2. Statistik Per Minggu (Minggu 1 s.d 4 berdasarkan $bulanIni yang dipilih)
        $statistikApelMingguan = [];
        $statistikSenamMingguan = [];

        for ($minggu = 1; $minggu <= 4; $minggu++) {
            $tglMulai = Carbon::create($tahunIni, $bulanIni, 1)->addDays(($minggu - 1) * 7);
            $tglSelesai = ($minggu == 4) ? Carbon::create($tahunIni, $bulanIni, 1)->endOfMonth() : (clone $tglMulai)->addDays(6);

            $statistikApelMingguan[$minggu] = [
                'tepat_waktu' => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->whereBetween('tanggal', [$tglMulai->toDateString(), $tglSelesai->toDateString()])->where('status', 'Tepat Waktu')->count(),
                'terlambat'   => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->whereBetween('tanggal', [$tglMulai->toDateString(), $tglSelesai->toDateString()])->where('status', 'Terlambat')->count(),
                'tidak_absen' => 0,
            ];

            $statistikSenamMingguan[$minggu] = [
                'tepat_waktu' => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->whereBetween('tanggal', [$tglMulai->toDateString(), $tglSelesai->toDateString()])->where('status', 'Tepat Waktu')->count(),
                'terlambat'   => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->whereBetween('tanggal', [$tglMulai->toDateString(), $tglSelesai->toDateString()])->where('status', 'Terlambat')->count(),
                'tidak_absen' => 0,
            ];
        }

        // 3. Statistik Per Tahun
        $statistikApelTahunan = [];
        $statistikSenamTahunan = [];
        $daftarTahun = [$tahunIni - 2, $tahunIni - 1, $tahunIni]; 

        foreach ($daftarTahun as $thn) {
            $statistikApelTahunan[$thn] = [
                'tepat_waktu' => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->whereYear('tanggal', $thn)->where('status', 'Tepat Waktu')->count(),
                'terlambat'   => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Apel')->whereYear('tanggal', $thn)->where('status', 'Terlambat')->count(),
                'tidak_absen' => 0,
            ];

            $statistikSenamTahunan[$thn] = [
                'tepat_waktu' => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->whereYear('tanggal', $thn)->where('status', 'Tepat Waktu')->count(),
                'terlambat'   => Attendance::where('user_id', $userId)->where('jenis_kegiatan', 'Senam')->whereYear('tanggal', $thn)->where('status', 'Terlambat')->count(),
                'tidak_absen' => 0,
            ];
        }

        return view('dashboard', compact(
            'riwayatAbsen', 
            'riwayatApel', 
            'riwayatSenam', 
            'statistikApelPerBulan', 
            'statistikSenamPerBulan',
            'statistikApelMingguan',
            'statistikSenamMingguan',
            'statistikApelTahunan',
            'statistikSenamTahunan',
            'bulanIni'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'latitude'     => 'required|string',
            'longitude'    => 'required|string',
            'status_apel'  => 'required|string', 
            'jenis_absen'  => 'required|string',
            'status_wajah' => 'required|in:terverifikasi', 
        ], [
            'status_wajah.in' => 'Wajah tidak dikenal atau tidak cocok dengan akun! Presensi ditolak.',
        ]);

        $now = Carbon::now('Asia/Jakarta');
        $user = Auth::user(); 
        $userId = $user->id;
        $hariIni = $now->format('l'); 
        $jamSekarang = $now->format('H:i:s');
        
        // Simpan ke variabel penampung status agar aman
        $statusAbsen = $request->jenis_absen;

        if ($now->isWeekend() || $jamSekarang < '07:00:00' || $jamSekarang > '16:00:00') {
            return redirect()->back()->withErrors(['message' => 'Absensi hanya dibuka Senin-Jumat pukul 07:00 - 16:00.']);
        }

        if ($request->status_apel === 'Apel') {
            if ($hariIni !== 'Monday') {
                return redirect()->back()->withErrors(['message' => 'Hari ini bukan jadwal Apel (Hanya Senin).']);
            }
            if ($jamSekarang > '08:00:00') {
                $statusAbsen = 'Terlambat'; 
            }
        } 
        elseif ($request->status_apel === 'Senam') {
            if ($hariIni !== 'Wednesday') {
                return redirect()->back()->withErrors(['message' => 'Hari ini bukan jadwal Senam (Hanya Rabu).']);
            }
            if ($jamSekarang > '09:00:00') {
                $statusAbsen = 'Terlambat';
            }
        }

        $sudahAbsen = Attendance::where('user_id', $userId)
            ->where('tanggal', $now->toDateString())
            ->where('jenis_kegiatan', $request->status_apel)
            ->exists();

        if ($sudahAbsen) {
            return redirect()->back()->withErrors(['message' => 'Anda sudah melakukan absensi ' . $request->status_apel . ' hari ini!']);
        }

        Attendance::create([
            'user_id'        => $userId,
            'nama'           => $user->name, 
            'tanggal'        => $now->toDateString(),
            'jam_masuk'      => $jamSekarang,
            'jenis_kegiatan' => $request->status_apel,
            'status'         => $statusAbsen, // Menggunakan variabel penampung
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'keterangan'     => 'Absen masuk mandiri via Face Recognition & GPS',
        ]);

        return redirect()->back()->with('success', 'Presensi berhasil dicatat: ' . $request->status_apel);
    }

    public function rekap(Request $request)
    {
        if (Auth::user()->name !== 'Zullia Angraini') {
            abort(403, 'Akses ditolak. Halaman rekap global hanya untuk Admin.');
        }

        $bulan = $request->input('bulan'); 
        $tahun = $request->input('tahun'); 
        $filter = $request->input('filter'); 

        $query = Attendance::query();

        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        $dataRekap = $query->orderBy('tanggal', 'desc')->get();

        return view('attendances.rekap', compact('dataRekap', 'bulan', 'tahun', 'filter'));
    }
}