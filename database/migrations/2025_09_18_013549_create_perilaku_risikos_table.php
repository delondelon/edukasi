<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perilaku_risikos', function (Blueprint $table) {
            $table->id('risiko_id');
            $table->bigInteger('santri_id');
            $table->date('tanggal');
            $table->string('jenis_rtlsiko', 255);
            $table->text('keterangan');
            $table->integer('skor_risiko');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perilaku_risikos');
    }
};