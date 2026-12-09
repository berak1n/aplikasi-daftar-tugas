<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Schema::table dipakai untuk mengubah tabel yang SUDAH ADA
        Schema::table('tugas', function (Blueprint $tabel) {
            $tabel->string('prioritas')->default('sedang')->after('judul');
            $tabel->date('tenggat')->nullable()->after('prioritas');
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $tabel) {
            $tabel->dropColumn(['prioritas', 'tenggat']);
        });
    }
};