<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasPostData;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use ProvidesPortalData;
    use HasPostData;

    public function index(Request $request): View
    {
        $q = $this->clean($request->query('q'));
        $allNews = $this->postsByType('berita');
        $news = $this->searchPosts($allNews, $q);

        return view('public.news.index', [
            'news' => $this->paginate($news, 3, $request),
            'q' => $q,
            'totalAll' => count($allNews),
            'resultCount' => count($news),
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->findPost('berita', $slug) ?? abort(404);
        $related = array_values(array_filter(
            $this->posts(),
            fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('public.news.show', [
            'post' => $post,
            'related' => array_slice($related, 0, 3),
        ]);
    }
}
