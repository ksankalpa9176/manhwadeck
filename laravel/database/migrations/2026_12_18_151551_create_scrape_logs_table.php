<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scrape_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('site', 255);                 // denormalized for filter/display
            $table->string('table_name', 255)->nullable();
            $table->string('trigger', 255)->default('manual');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status', 16);               // ok | error
            $table->integer('inserted')->default(0);
            $table->integer('updated')->default(0);
            $table->integer('skipped')->default(0);
            $table->integer('chapter_changes')->default(0);
            $table->integer('duration_ms')->nullable();
            $table->text('error')->nullable();
            $table->longText('output_tail')->nullable();
            $table->bigInteger('started_at');
            $table->bigInteger('finished_at');

            $table->index(['site', 'started_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scrape_logs');
    }
};