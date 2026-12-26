<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $priority = [
            'sambutan-direktur' => 1,
            'visi-misi' => 2,
            'sejarah-singkat' => 3,
        ];

        $pages = Page::published()
            ->orderBy('id')
            ->get()
            ->sortBy(fn (Page $page): array => [$priority[$page->slug] ?? 99, $page->id])
            ->values();

        return view('public.profile', [
            'pages' => $pages,
        ]);
    }
}
