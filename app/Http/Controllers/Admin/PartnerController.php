<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Contracts\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Partner::class);

        return view('admin.placeholder', [
            'title' => 'Mitra Industri',
            'description' => 'Kelola data mitra industri, sektor, dan jenis kerja sama.',
        ]);
    }
}
