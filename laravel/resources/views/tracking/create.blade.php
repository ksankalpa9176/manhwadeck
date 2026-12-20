<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Series</title>
    <style>
        body { background:#0f0f12; color:#eee; font-family:system-ui; padding:24px; }
        a { color:#5ccfff; text-decoration:none; }
        .nav { display:flex; gap:16px; align-items:center; margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid #222; }
        .form { max-width:520px; }
        label { display:block; margin:16px 0 6px; font-size:13px; color:#aaa; }
        input { width:100%; padding:10px 12px; border-radius:6px; border:1px solid #333; background:#1a1a20; color:#eee; font-size:14px; }
        .btn { padding:10px 18px; border-radius:8px; border:0; background:#3b82f6; color:#fff; cursor:pointer; font-size:14px; font-weight:600; margin-top:20px; }
        .hint { font-size:12px; color:#666; margin-top:4px; }
        .error { color:#fca5a5; font-size:13px; margin-top:6px; }
    </style>
</head>
<body>
<div class="nav">
    <strong>Add Series</strong>
    <a href="{{ route('tracking.index') }}">← My Tracking</a>
    <a href="{{ route('feed') }}">Feed</a>
</div>
<div class="form">
    <h1 style="font-size:20px;">Track a series manually</h1>
    <p class="hint">If the series already exists in the catalog, it will link to the existing row — no duplicates.</p>
    <form method="post" action="{{ route('tracking.store') }}">
        @csrf
        <label for="series_url">Series URL (optional)</label>
        <input type="url" id="series_url" name="series_url" value="{{ old('series_url') }}" placeholder="https://example.com/manga/series-name/">
        @error('series_url')<div class="error">{{ $message }}</div>@enderror

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Series title">
        @error('title')<div class="error">{{ $message }}</div>@enderror

        <label for="cover_url">Cover image URL (optional)</label>
        <input type="url" id="cover_url" name="cover_url" value="{{ old('cover_url') }}" placeholder="https://example.com/cover.jpg">
        @error('cover_url')<div class="error">{{ $message }}</div>@enderror

        <button type="submit" class="btn">Add to my tracking</button>
    </form>
</div>
</body>
</html>