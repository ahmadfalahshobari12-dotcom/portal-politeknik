<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    use ProvidesPortalData;

    public function index(): View
    {
        return view('public.profile', [
            'director' => $this->director(),
            'history' => $this->history(),
            'vision' => $this->vision(),
            'missions' => $this->missions(),
        ]);
    }
}
