<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteLink;
use Illuminate\Contracts\View\View;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', SiteLink::class);

        return view('admin.placeholder', [
            'title' => 'Tautan',
            'description' => 'Kelola tautan sistem informasi, kontak kampus, dan media sosial di footer.',
        ]);
    }
}
