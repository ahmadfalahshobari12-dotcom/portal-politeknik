<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        return view('admin.placeholder', [
            'title' => 'Program Studi',
            'description' => 'Kelola daftar program studi D3 dan D4 Politeknik Nusantara.',
        ]);
    }
}
