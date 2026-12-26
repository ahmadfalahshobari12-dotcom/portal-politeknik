<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasPostData;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    use ProvidesPortalData;
    use HasPostData;

    public function index(Request $request): View
    {
        $q = $this->clean($request->query('q'));
        $allAnnouncements = $this->postsByType('pengumuman');
        $announcements = $this->searchPosts($allAnnouncements, $q);

        return view('public.announcements.index', [
            'announcements' => $this->paginate($announcements, 3, $request),
            'q' => $q,
            'totalAll' => count($allAnnouncements),
            'resultCount' => count($announcements),
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->findPost('pengumuman', $slug) ?? abort(404);
        $related = array_values(array_filter(
            $this->posts(),
            fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('public.announcements.show', [
            'post' => $post,
            'related' => array_slice($related, 0, 3),
        ]);
    }
}
