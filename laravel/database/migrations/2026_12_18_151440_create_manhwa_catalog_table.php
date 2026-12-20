<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manhwa_catalog', function (Blueprint $table) {
            $table->id();

            // Identity — prevents duplicates across sources
            $table->string('series_key', 255)->unique();   // sha256(canonical_url)[:32]
            $table->string('slug', 255)->unique();

            // Core metadata
            $table->string('title');
            $table->string('series_url', 2048);
            $table->decimal('latest_chapter', 10, 2)->nullable();
            $table->bigInteger('published_at')->nullable()->index();
            $table->string('cover_url_source', 2048)->nullable();

            // Source tracking
            $table->string('source', 255)->default('scraped');      // scraped | manual
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->unsignedBigInteger('added_by_user_id')->nullable();
            $table->boolean('scraper_tracked')->default(false)->index();

            // Tracking timestamps
            $table->bigInteger('scraped_at')->nullable();
            $table->bigInteger('manual_added_at')->nullable();
            $table->timestamps();

            $table->index(['scraper_tracked', 'published_at']);
            $table->index('site_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manhwa_catalog');
    }
};