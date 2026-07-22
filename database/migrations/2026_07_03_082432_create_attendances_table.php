<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('nama'); // Kolom nama pengguna
            $table->date('tanggal');
            $table->string('jenis_kegiatan'); 
            $table->time('jam_masuk');
            $table->string('status');
            $table->string('latitude'); // Kolom latitude GPS
            $table->string('longitude'); // Kolom longitude GPS
            $table->text('keterangan')->nullable(); // Kolom keterangan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};