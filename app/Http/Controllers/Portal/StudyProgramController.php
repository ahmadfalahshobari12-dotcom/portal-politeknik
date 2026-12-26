<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $jenjang = strtoupper(mb_substr(trim((string) $request->query('jenjang')), 0, 2));
        $jenjangOptions = [
            'D4' => 'D4 Sarjana Terapan',
            'D3' => 'D3 Ahli Madya',
        ];

        if (! array_key_exists($jenjang, $jenjangOptions)) {
            $jenjang = '';
        }

        $programs = StudyProgram::active()
            ->ordered()
            ->when($jenjang !== '', fn ($query) => $query->where('degree', $jenjang))
            ->get();

        return view('public.study-programs.index', [
            'programs' => $programs,
            'jenjang' => $jenjang,
            'jenjangOptions' => $jenjangOptions,
            'totalAll' => StudyProgram::active()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::active()->where('slug', $slug)->firstOrFail();

        return view('public.study-programs.show', [
            'program' => $program,
            'facilities' => Facility::active()->ordered()->limit(3)->get(),
        ]);
    }
}
