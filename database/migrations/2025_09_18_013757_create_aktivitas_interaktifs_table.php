<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktivitas_interaktifs', function (Blueprint $table) {
            $table->id('aktivitas_id');
            $table->bigInteger('santri_id');
            $table->bigInteger('materi_id');
            $table->enum('tipe_aktivitas', ['tonton', 'baca', 'dengar']);
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktivitas_interaktifs');
    }
};