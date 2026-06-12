<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pasiens', function (Blueprint $description) {
            $description->id();
            $description->foreignId('user_id')->constrained()->onDelete('cascade');
            $description->string('nomor_rekam_medis')->unique();
            $description->string('nama_pasien');
            $description->date('tanggal_lahir');
            $description->enum('jenis_kelamin', ['L', 'P']);
            $description->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
