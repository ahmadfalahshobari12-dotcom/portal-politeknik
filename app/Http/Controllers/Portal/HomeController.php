<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasFacilityData;
use App\Http\Controllers\Portal\Concerns\HasInternshipData;
use App\Http\Controllers\Portal\Concerns\HasPartnerData;
use App\Http\Controllers\Portal\Concerns\HasPostData;
use App\Http\Controllers\Portal\Concerns\HasStudyProgramData;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    use ProvidesPortalData;
    use HasStudyProgramData;
    use HasFacilityData;
    use HasPostData;
    use HasPartnerData;
    use HasInternshipData;

    public function index(): View
    {
        return view('public.home', [
            'heroSlides' => $this->heroSlides(),
            'director' => $this->director(),
            'featuredPrograms' => array_slice($this->studyPrograms(), 0, 4),
            'partners' => $this->partners(),
            'latestInternships' => $this->latestOpenInternships(4),
            'latestNews' => array_slice($this->postsByType('berita'), 0, 2),
            'latestAnnouncements' => array_slice($this->postsByType('pengumuman'), 0, 4),
            'testimonials' => $this->testimonials(),
            'featuredFacilities' => $this->facilities(),
        ]);
    }
}
