<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use Illuminate\Contracts\View\View;

class InternshipController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Internship::class);

        return view('admin.placeholder', [
            'title' => 'Lowongan Magang',
            'description' => 'Kelola lowongan magang dari mitra industri beserta status dan mode kerjanya.',
        ]);
    }
}
