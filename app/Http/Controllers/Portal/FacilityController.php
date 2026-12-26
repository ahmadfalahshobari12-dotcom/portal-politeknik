<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $facilities = Facility::active()
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('public.facilities.index', [
            'facilities' => $facilities,
            'totalAll' => $facilities->total(),
        ]);
    }

    public function show(string $slug): View
    {
        $facility = Facility::active()->where('slug', $slug)->firstOrFail();

        $others = Facility::active()
            ->where('id', '!=', $facility->id)
            ->ordered()
            ->limit(4)
            ->get();

        return view('public.facilities.show', [
            'facility' => $facility,
            'others' => $others,
        ]);
    }
}
