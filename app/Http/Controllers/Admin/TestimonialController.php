<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Testimonial::class);

        return view('admin.placeholder', [
            'title' => 'Testimoni',
            'description' => 'Kelola testimoni mahasiswa, alumni, dan mitra industri.',
        ]);
    }
}
