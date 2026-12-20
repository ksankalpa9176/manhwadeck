<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();         // "arenascan"
            $table->string('table_name', 255)->unique();   // DB table for raw scrape: "arenascan"
            $table->string('base_url', 255);
            $table->string('referer', 255)->nullable();
            $table->string('python_module', 128);         // "scraper.sites.arenascan"
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};