<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materis', function (Blueprint $table) {
            $table->id('materi_id');
            $table->string('judul', 255);
            $table->text('deskripsi');
            $table->string('file_url', 255);
            $table->enum('tipe_materi', ['video', 'dokumen', 'audio']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};