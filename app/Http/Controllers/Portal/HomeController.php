<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'heroSlides' => HeroSlide::active()->ordered()->get(),
            'welcome' => Page::published()->where('slug', 'sambutan-direktur')->first(),
            'featuredPrograms' => StudyProgram::active()->ordered()->limit(4)->get(),
            'partners' => Partner::active()
                ->withCount(['internships as active_internships_count' => fn ($query) => $query->published()])
                ->orderBy('name')
                ->limit(6)
                ->get(),
            'latestInternships' => Internship::with('partner')
                ->published()
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
            'latestNews' => Post::published()
                ->ofType(Post::TYPE_BERITA)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(2)
                ->get(),
            'latestAnnouncements' => Post::published()
                ->ofType(Post::TYPE_PENGUMUMAN)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
            'testimonials' => Testimonial::active()->ordered()->limit(3)->get(),
            'featuredFacilities' => Facility::active()->ordered()->limit(3)->get(),
        ]);
    }
}
