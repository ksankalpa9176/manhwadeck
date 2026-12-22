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

        $isAdmin = auth()->check() && auth()->user()->isAdmin();

        // Base scope: non-admins only see safe titles
        $safeOnly = function ($query) use ($isAdmin) {
            if (! $isAdmin) {
                $query->where('is_safe', true);
            }
            return $query;
        };

        // Main paginated feed
        $query = Manhwa::query();
        $safeOnly($query);
        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }
        $manhwas = $query->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(60)
            ->withQueryString();

        // Hero deck: New arrivals (< 10 chapters) first, then fill with latest updates up to 6
        $heroCount = 6;

        $newArrivalsQuery = Manhwa::query()
            ->whereNotNull('latest_chapter')
            ->where('latest_chapter', '>', 0)
            ->where('latest_chapter', '<', 10)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($heroCount);
        $safeOnly($newArrivalsQuery);

        $newTitles = $newArrivalsQuery->get();

        if ($newTitles->count() < $heroCount) {
            $extraQuery = Manhwa::query()
                ->whereNotNull('latest_chapter')
                ->where('latest_chapter', '>', 0)
                ->whereNotIn('id', $newTitles->pluck('id'))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit($heroCount - $newTitles->count());
            $safeOnly($extraQuery);

            $newTitles = $newTitles->concat($extraQuery->get());
        }

        // Most tracked (top 10)
        $popularThreshold = 3;
        $popular = collect();
        if ($q === '') {
            $popularQuery = Manhwa::query()
                ->select('manhwa_catalog.*', DB::raw('COUNT(user_tracking.id) as trackers_count'))
                ->join('user_tracking', 'user_tracking.manhwa_id', '=', 'manhwa_catalog.id')
                ->groupBy('manhwa_catalog.id')
                ->havingRaw('COUNT(user_tracking.id) >= ?', [$popularThreshold])
                ->orderByDesc('trackers_count')
                ->limit(10);
            $safeOnly($popularQuery);

            $popular = $popularQuery->get();
        }

        $totalCountQuery = Manhwa::query();
        $safeOnly($totalCountQuery);

        return view('feed', [
            'manhwas'    => $manhwas,
            'q'          => $q,
            'totalCount' => $totalCountQuery->count(),
            'newTitles'  => $newTitles,
            'popular'    => $popular,
        ]);
    }
}