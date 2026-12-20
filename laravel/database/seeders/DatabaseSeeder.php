<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * For the tracker we only seed the `sites` table —
     * every scraped source gets one row here.
     * Manual entries don't need a row (their site_id stays NULL).
     */
    public function run(): void
    {
        $this->call([
            SitesSeeder::class,
        ]);
    }
}