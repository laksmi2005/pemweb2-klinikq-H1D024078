<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('polis', function (Blueprint $description) {
            $description->id();
            $description->string('nama_poli');
            $description->string('kode_poli')->unique();
            $description->text('deskripsi')->nullable();
            $description->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polis');
    }
};
