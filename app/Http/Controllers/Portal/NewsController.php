<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);

        $news = Post::query()
            ->published()
            ->ofType(Post::TYPE_BERITA)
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

        return view('public.news.index', [
            'news' => $news,
            'q' => $q,
            'totalAll' => Post::published()->ofType(Post::TYPE_BERITA)->count(),
            'resultCount' => $news->total(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::with('user')
            ->published()
            ->ofType(Post::TYPE_BERITA)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('public.news.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
