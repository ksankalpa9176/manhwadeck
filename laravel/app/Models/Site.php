<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $fillable = [
        'name', 'table_name', 'base_url', 'referer',
        'python_module', 'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];
}