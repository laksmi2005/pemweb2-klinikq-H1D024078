<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokters', function (Blueprint $description) {
            $description->id();
            $description->foreignId('user_id')->constrained()->onDelete('cascade');
            $description->foreignId('poli_id')->constrained('polis')->onDelete('cascade');
            $description->string('nama_dokter');
            $description->string('npa_idi')->unique();
            $description->string('foto_profil')->nullable();
            $description->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};
