<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisasi_likes', function (Blueprint $table) {
            $table->id();
            $table->string('post_id', 64);
            $table->string('visitor_key', 64);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['post_id', 'visitor_key'], 'uq_post_visitor');
            $table->index('post_id', 'idx_post_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisasi_likes');
    }
};