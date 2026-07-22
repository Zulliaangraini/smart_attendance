<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi Bulanan & Tahunan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; color: #000; }
        
        /* Styling Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo-instansi {
            width: 75px;
            height: auto;
            margin-right: 15px;
        }
        .teks-kop {
            text-align: center;
            width: 100%;
        }
        .teks-kop h3, .teks-kop h4, .teks-kop p {
            margin: 2px 0;
        }
        .teks-kop h3 {
            font-size: 15px;
            font-weight: bold;
        }
        .teks-kop h4 {
            font-size: 17px;
            font-weight: bold;
        }
        .teks-kop p {
            font-size: 11px;
        }

        /* Styling Judul Laporan & Form */
        .judul-laporan {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        form { margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 5px; display: inline-block; }
        select, input, button { padding: 8px; margin-right: 5px; }
        
        /* Styling Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; }
        th { background-color: #f2f2f2; text-align: center; }
        
        /* CSS khusus saat dicetak/print agar form filter hilang dan border tabel tegas */
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 0; }
            table { border: 1px solid black; }
            th, td { border: 1px solid black; }
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    <div class="kop-surat">
        <img src="{{ asset('images/LOGO PROVINSI SUMATERA SELATAN.png') }}" alt="Logo Sumsel" class="logo-instansi">
        <div class="teks-kop">
            <h3>PEMERINTAH PROVINSI SUMATERA SELATAN</h3>
            <h4>DINAS PENGELOLAAN SUMBER DAYA AIR</h4>
            <p>Jalan Kapten Anwar Sastro No. 1251 Telefon 0711-352362</p>
            <p><b>PALEMBANG</b></p>
        </div>
    </div>

    <!-- Form Filter Bulan dan Tahun (Akan otomatis hilang saat diprint karena class .no-print) -->
    <form method="GET" action="{{ route('attendance.rekap') }}" class="no-print">
        <label>Bulan:</label>
        <select name="bulan">
            <option value="">-- Semua Bulan --</option>
            <option value="01" {{ ($bulan ?? '') == '01' ? 'selected' : '' }}>Januari</option>
            <option value="02" {{ ($bulan ?? '') == '02' ? 'selected' : '' }}>Februari</option>
            <option value="03" {{ ($bulan ?? '') == '03' ? 'selected' : '' }}>Maret</option>
            <option value="04" {{ ($bulan ?? '') == '04' ? 'selected' : '' }}>April</option>
            <option value="05" {{ ($bulan ?? '') == '05' ? 'selected' : '' }}>Mei</option>
            <option value="06" {{ ($bulan ?? '') == '06' ? 'selected' : '' }}>Juni</option>
            <option value="07" {{ ($bulan ?? '') == '07' ? 'selected' : '' }}>Juli</option>
            <option value="08" {{ ($bulan ?? '') == '08' ? 'selected' : '' }}>Agustus</option>
            <option value="09" {{ ($bulan ?? '') == '09' ? 'selected' : '' }}>September</option>
            <option value="10" {{ ($bulan ?? '') == '10' ? 'selected' : '' }}>Oktober</option>
            <option value="11" {{ ($bulan ?? '') == '11' ? 'selected' : '' }}>November</option>
            <option value="12" {{ ($bulan ?? '') == '12' ? 'selected' : '' }}>Desember</option>
        </select>

        <label>Tahun:</label>
        <input type="text" name="tahun" value="{{ $tahun ?? date('Y') }}" size="4" placeholder="YYYY">

        <button type="submit">Tampilkan</button>
    </form>

    <!-- Judul Laporan -->
    <div class="judul-laporan">
        Rekap Data Absensi Apel dan Senam DPSDA Prov. Sumsel
    </div>

    <!-- Tabel Data Rekap -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jenis Kegiatan</th>
                <th>Jam Masuk</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataRekap as $index => $row)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->tanggal }}</td>
                <td>{{ $row->jenis_kegiatan }}</td>
                <td>{{ $row->jam_masuk }}</td>
                <td>{{ $row->status }}</td>
                <td>{{ $row->keterangan }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data absensi untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <br class="no-print">
    <button onclick="window.print()" class="no-print" style="background: #007bff; color: white; border: none; cursor: pointer; padding: 10px 15px; border-radius: 4px;">Cetak / Print Laporan</button>
    
    <a href="{{ route('dashboard') }}" class="no-print" style="margin-left: 10px; text-decoration: none; color: #555;">Kembali ke Dashboard</a>

</body>
</html>