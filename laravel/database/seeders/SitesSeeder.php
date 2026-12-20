<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sites')->updateOrInsert(
            ['name' => 'arenascan'],
            [
                'table_name'    => 'arenascan',
                'base_url'      => 'https://arenascan.com/',
                'referer'       => 'https://arenascan.com/',
                'python_module' => 'scraper.sites.arenascan',
                'enabled'       => true,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]
        );
    }
}