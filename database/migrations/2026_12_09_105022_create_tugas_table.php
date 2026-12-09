<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $tabel) {
        $tabel->id();
        $tabel->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $tabel->string('judul');
        $tabel->boolean('selesai')->default(false);
        $tabel->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
