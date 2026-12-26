<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Page::class);

        return view('admin.placeholder', [
            'title' => 'Halaman / Visi-Misi',
            'description' => 'Kelola halaman profil institusi, visi-misi, sejarah, dan sambutan direktur.',
        ]);
    }
}
