<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisasi_comments', function (Blueprint $table) {
            $table->id();
            $table->string('post_id', 64);
            $table->string('owner_token', 64)->default('');
            $table->string('author_name', 80)->default('Warga Gardenia');
            $table->text('comment_text');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['post_id', 'id'], 'idx_post_id_created');
            $table->index('owner_token', 'idx_owner_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisasi_comments');
    }
};