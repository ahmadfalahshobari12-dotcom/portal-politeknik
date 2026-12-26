<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'internships' => Internship::published()->count(),
                'partners' => Partner::active()->count(),
                'posts' => Post::published()->count(),
                'studyPrograms' => StudyProgram::active()->count(),
            ],
            'recentInternships' => Internship::with('partner')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
