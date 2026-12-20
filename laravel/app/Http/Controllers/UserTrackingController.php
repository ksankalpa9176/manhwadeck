<?php

namespace App\Http\Controllers;


use App\Models\Manhwa;
use App\Models\UserTracking;
use App\Services\ManhwaResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserTrackingController extends Controller
{
    public function __construct(private ManhwaResolver $resolver) {}

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $q      = trim((string) $request->query('q', ''));

        $query = UserTracking::query()
            ->with('manhwa')
            ->join('manhwa_catalog', 'manhwa_catalog.id', '=', 'user_tracking.manhwa_id')
            ->where('user_tracking.user_id', auth()->id())
            ->select('user_tracking.*')
            ->orderByDesc('manhwa_catalog.published_at');

        if ($filter === 'new') {
            $query->where('manhwa_catalog.published_at', '>',
                DB::raw('COALESCE(user_tracking.last_seen_published_at, 0)'));
        } elseif ($filter === 'favorites') {
            $query->where('user_tracking.is_favorite', true);
        }

        if ($q !== '') {
            $query->where('manhwa_catalog.title', 'like', '%' . $q . '%');
        }

        $tracked = $query->paginate(60)->withQueryString();

        $counts = [
            'all'       => UserTracking::where('user_id', auth()->id())->count(),
            'new'       => auth()->user()->unseenChapterCount(),
            'favorites' => UserTracking::where('user_id', auth()->id())
                ->where('is_favorite', true)->count(),
        ];

        return view('tracking.index', compact('tracked', 'filter', 'q', 'counts'));
    }

    public function create()
    {
         abort(403, 'Adding new series is temporarily disabled.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required_without:series_url|nullable|string|max:255',
            'series_url' => 'required_without:title|nullable|url|max:512',
            'cover_url'  => 'nullable|url|max:512',
        ]);

        $result = $this->resolver->resolveOrCreate($data, auth()->id());
        $manhwa = $result['manhwa'];

        UserTracking::firstOrCreate(
            ['user_id' => auth()->id(), 'manhwa_id' => $manhwa->id],
            ['last_seen_published_at' => $manhwa->published_at ?? 0]
        );

        $msg = $result['created']
            ? "Added new series: {$manhwa->title}"
            : "Already in catalog — now tracking: {$manhwa->title}";

        return redirect()->route('tracking.index')->with('ok', $msg);
    }

    public function track(Request $request, Manhwa $manhwa)
    {
        UserTracking::firstOrCreate(
            ['user_id' => auth()->id(), 'manhwa_id' => $manhwa->id],
            ['last_seen_published_at' => $manhwa->published_at ?? 0]
        );

        return back()->with('ok', "Now tracking {$manhwa->title}");
    }

    public function untrack(Request $request, Manhwa $manhwa)
    {
        UserTracking::where('user_id', auth()->id())
            ->where('manhwa_id', $manhwa->id)
            ->delete();

        return back()->with('ok', "Stopped tracking {$manhwa->title}");
    }

    public function markSeen(Request $request, Manhwa $manhwa)
    {
        UserTracking::where('user_id', auth()->id())
            ->where('manhwa_id', $manhwa->id)
            ->update([
                'last_seen_published_at' => $manhwa->published_at ?? 0,
                'last_viewed_at'         => now()->timestamp,
            ]);

        return back();
    }

    public function markRead(Request $request, Manhwa $manhwa)
    {
        $data = $request->validate([
            'chapter' => 'required|numeric|min:0',
        ]);

        UserTracking::where('user_id', auth()->id())
            ->where('manhwa_id', $manhwa->id)
            ->update([
                'last_read_chapter'      => (float) $data['chapter'],
                'last_seen_published_at' => $manhwa->published_at ?? 0,
                'last_viewed_at'         => now()->timestamp,
            ]);

        return back()->with('ok', "Marked {$manhwa->title} as read up to Ch. {$data['chapter']}");
    }

    /**
 * Set exact reading progress (e.g. user joined mid-series).
 */
    public function setProgress(Request $request, Manhwa $manhwa)
    {
        $data = $request->validate([
            'chapter' => 'required|numeric|min:0',
        ]);

        $chapter = (float) $data['chapter'];

        // Don't allow going past latest chapter
        if ($manhwa->latest_chapter !== null && $chapter > (float) $manhwa->latest_chapter) {
            $chapter = (float) $manhwa->latest_chapter;
        }

        $tracking = UserTracking::firstOrCreate(
            ['user_id' => auth()->id(), 'manhwa_id' => $manhwa->id],
            ['last_seen_published_at' => $manhwa->published_at ?? 0]
        );

        $tracking->update([
            'last_read_chapter'      => $chapter,
            'last_seen_published_at' => $manhwa->published_at ?? 0,
            'last_viewed_at'         => now()->timestamp,
        ]);

        return back()->with('ok', "Progress saved: {$manhwa->title} → Ch. {$chapter}");
    }

    public function toggleFavorite(Request $request, Manhwa $manhwa)
    {
        $row = UserTracking::where('user_id', auth()->id())
            ->where('manhwa_id', $manhwa->id)
            ->first();

        if (!$row) return back();

        $row->update(['is_favorite' => !$row->is_favorite]);

        return back();
    }

    public function clearAllNew(Request $request)
    {
        $rows = UserTracking::with('manhwa')
            ->where('user_id', auth()->id())
            ->get();

        foreach ($rows as $r) {
            if ($r->manhwa) {
                $r->update(['last_seen_published_at' => $r->manhwa->published_at ?? 0]);
            }
        }

        return redirect()->route('tracking.index')->with('ok', 'All new-chapter flags cleared.');
    }

    public function open(Request $request, Manhwa $manhwa)
    {
        UserTracking::where('user_id', auth()->id())
            ->where('manhwa_id', $manhwa->id)
            ->update([
                'last_seen_published_at' => $manhwa->published_at ?? 0,
                'last_viewed_at'         => now()->timestamp,
            ]);

        if (!$manhwa->series_url) {
            return back()->with('error', 'This series has no source URL.');
        }

        return redirect()->away($manhwa->series_url);
    }

    
}