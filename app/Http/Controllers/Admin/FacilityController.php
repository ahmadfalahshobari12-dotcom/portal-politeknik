<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Facility::class);

        return view('admin.placeholder', [
            'title' => 'Fasilitas',
            'description' => 'Kelola data fasilitas kampus beserta deskripsi dan gambarnya.',
        ]);
    }
}
