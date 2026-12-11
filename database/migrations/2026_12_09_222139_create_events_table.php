<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_event');
            $table->string('nama_event', 150);
            $table->string('waktu_event', 60);
            $table->string('lokasi_event', 150);
            $table->timestamps();

            $table->index('tanggal_event');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};