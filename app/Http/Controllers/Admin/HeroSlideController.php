<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        return view('admin.placeholder', [
            'title' => 'Hero Slider',
            'description' => 'Kelola banner utama dan sorotan informasi di halaman beranda.',
        ]);
    }
}
