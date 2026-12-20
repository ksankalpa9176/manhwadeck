<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('manhwa_id')->constrained('manhwa_catalog')->cascadeOnDelete();

            // Reading state
            $table->decimal('last_read_chapter', 10, 2)->nullable();
            $table->bigInteger('last_seen_published_at')->nullable();
            $table->bigInteger('last_viewed_at')->nullable();

            $table->boolean('is_favorite')->default(false);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'manhwa_id']);
            $table->index(['user_id', 'last_seen_published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_tracking');
    }
};