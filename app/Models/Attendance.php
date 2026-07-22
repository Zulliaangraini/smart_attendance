<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database secara eksplisit
    protected $table = 'attendances';

    // Daftarkan semua kolom yang diizinkan untuk diisi lewat form (Mass Assignment)
    protected $fillable = [
        'user_id',
        'nama',          // <-- TAMBAHKAN BARIS INI DI SINI
        'tanggal',
        'jam_masuk',
        'jenis_kegiatan',
        'status',
        'latitude',
        'longitude',
        'keterangan',
    ];

    /**
     * Relasi balik ke model User (Setiap data absen dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}