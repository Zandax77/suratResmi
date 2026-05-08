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
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->text('letterhead')->nullable(); // Kop Surat
            $table->string('recipient')->nullable(); // Kepada
            $table->string('subject')->nullable(); // Perihal
            $table->dateTime('event_date')->nullable(); // Tanggal Acara
            $table->string('location')->nullable(); // Lokasi
            $table->text('description')->nullable(); // Keterangan singkat
            $table->string('footer')->nullable(); // Penutup/Tanda tangan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
