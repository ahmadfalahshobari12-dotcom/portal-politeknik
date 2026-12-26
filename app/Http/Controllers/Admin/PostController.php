<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Post::class);

        return view('admin.placeholder', [
            'title' => 'Berita & Pengumuman',
            'description' => 'Kelola berita dan pengumuman kampus untuk halaman publik.',
        ]);
    }
}
