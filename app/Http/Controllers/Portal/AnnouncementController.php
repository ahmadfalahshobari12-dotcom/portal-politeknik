<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);

        $announcements = Post::query()
            ->published()
            ->ofType(Post::TYPE_PENGUMUMAN)
            ->when($q !== '', function (Builder $query) use ($q) {
                $term = "%{$q}%";

                $query->where(function (Builder $query) use ($term) {
                    $query->whereLike('title', $term)
                        ->orWhereLike('excerpt', $term)
                        ->orWhereLike('body', $term);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('public.announcements.index', [
            'announcements' => $announcements,
            'q' => $q,
            'totalAll' => Post::published()->ofType(Post::TYPE_PENGUMUMAN)->count(),
            'resultCount' => $announcements->total(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::with('user')
            ->published()
            ->ofType(Post::TYPE_PENGUMUMAN)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('public.announcements.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
