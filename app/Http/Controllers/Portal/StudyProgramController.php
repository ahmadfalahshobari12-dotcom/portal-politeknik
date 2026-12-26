<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasFacilityData;
use App\Http\Controllers\Portal\Concerns\HasStudyProgramData;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    use ProvidesPortalData;
    use HasStudyProgramData;
    use HasFacilityData;

    public function index(Request $request): View
    {
        $jenjang = strtoupper($this->clean($request->query('jenjang'), 2));
        $jenjangOptions = ['D4' => 'D4 Sarjana Terapan', 'D3' => 'D3 Ahli Madya'];

        if (! array_key_exists($jenjang, $jenjangOptions)) {
            $jenjang = '';
        }

        $allPrograms = $this->studyPrograms();
        $programs = $allPrograms;

        if ($jenjang !== '') {
            $programs = array_values(array_filter(
                $programs,
                fn (array $program): bool => $program['jenjang'] === $jenjang
            ));
        }

        $programs = array_map(
            fn (array $program): array => $program + ['duration_label' => $program['duration'].' · '.$program['sks']],
            $programs
        );

        return view('public.study-programs.index', [
            'programs' => $programs,
            'jenjang' => $jenjang,
            'jenjangOptions' => $jenjangOptions,
            'totalAll' => count($allPrograms),
        ]);
    }

    public function show(string $slug): View
    {
        $program = $this->findStudyProgram($slug) ?? abort(404);
        $facility = $this->findFacility($program['facility_slug']);

        return view('public.study-programs.show', [
            'program' => $program,
            'facility' => $facility,
        ]);
    }
}
