<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;

class SitesController extends Controller
{
    public function index()
    {
        $sites = Site::orderBy('name')->get();
        return view('admin.sites', compact('sites'));
    }

    public function toggle(Site $site)
    {
        $site->update(['enabled' => !$site->enabled]);
        return back()->with('ok', "Site {$site->name} " . ($site->enabled ? 'enabled' : 'disabled'));
    }
}