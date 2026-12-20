<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arenascan', function (Blueprint $table) {
            $table->string('slug', 191)->primary();
            $table->string('series_key', 32)->nullable()->index();
            $table->string('title');
            $table->string('series_url', 512);
            $table->decimal('latest_chapter', 10, 2)->nullable();
            $table->bigInteger('published_at')->index();
            $table->string('cover_url_source', 512)->nullable();
            $table->bigInteger('scraped_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arenascan');
    }
};