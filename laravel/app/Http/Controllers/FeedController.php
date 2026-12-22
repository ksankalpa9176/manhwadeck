<?php

namespace App\Http\Controllers;

use App\Models\Manhwa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        // Main paginated feed — all titles visible (unsafe ones are blurred in Blade)
        $query = Manhwa::query();
        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }
        $manhwas = $query->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(60)
            ->withQueryString();

        // Hero deck: only SAFE titles, new arrivals (< 10 chapters) first, then latest updates up to 6
        $heroCount = 6;

        $newArrivals = Manhwa::query()
            ->where('is_safe', true)
            ->whereNotNull('latest_chapter')
            ->where('latest_chapter', '>', 0)
            ->where('latest_chapter', '<', 10)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($heroCount)
            ->get();

        $newTitles = $newArrivals;

        if ($newTitles->count() < $heroCount) {
            $extra = Manhwa::query()
                ->where('is_safe', true)
                ->whereNotNull('latest_chapter')
                ->where('latest_chapter', '>', 0)
                ->whereNotIn('id', $newTitles->pluck('id'))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit($heroCount - $newTitles->count())
                ->get();

            $newTitles = $newTitles->concat($extra);
        }

        // Most tracked (top 10) — only safe titles
        $popularThreshold = 3;
        $popular = collect();
        if ($q === '') {
            $popular = Manhwa::query()
                ->select('manhwa_catalog.*', DB::raw('COUNT(user_tracking.id) as trackers_count'))
                ->join('user_tracking', 'user_tracking.manhwa_id', '=', 'manhwa_catalog.id')
                ->where('manhwa_catalog.is_safe', true)
                ->groupBy('manhwa_catalog.id')
                ->havingRaw('COUNT(user_tracking.id) >= ?', [$popularThreshold])
                ->orderByDesc('trackers_count')
                ->limit(10)
                ->get();
        }

        return view('feed', [
            'manhwas'    => $manhwas,
            'q'          => $q,
            'totalCount' => Manhwa::count(),
            'newTitles'  => $newTitles,
            'popular'    => $popular,
        ]);
    }
}