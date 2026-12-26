<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasFacilityData;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    use HasFacilityData;

    public function index(): View
    {
        return view('public.facilities.index', [
            'facilities' => $this->facilities(),
        ]);
    }

    public function show(string $slug): View
    {
        $facility = $this->findFacility($slug) ?? abort(404);
        $others = array_values(array_filter(
            $this->facilities(),
            fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('public.facilities.show', [
            'facility' => $facility,
            'others' => $others,
        ]);
    }
}
