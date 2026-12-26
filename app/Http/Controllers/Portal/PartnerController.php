<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasInternshipData;
use App\Http\Controllers\Portal\Concerns\HasPartnerData;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    use ProvidesPortalData;
    use HasPartnerData;
    use HasInternshipData;

    public function index(Request $request): View
    {
        $q = $this->clean($request->query('q'));
        $sector = $this->clean($request->query('sektor'), 30);
        $cooperation = $this->clean($request->query('kerja_sama'), 30);
        $sectorOptions = $this->sectorOptions();
        $cooperationOptions = $this->cooperationDetails();

        if (! array_key_exists($sector, $sectorOptions)) {
            $sector = '';
        }

        if (! array_key_exists($cooperation, $cooperationOptions)) {
            $cooperation = '';
        }

        $partners = $this->partners();

        if ($q !== '') {
            $partners = array_filter($partners, function (array $partner) use ($q): bool {
                $haystack = implode(' ', [
                    $partner['short_name'],
                    $partner['legal_name'],
                    $partner['city'],
                    $partner['sector_label'],
                    $partner['focus'],
                ]);

                return mb_stripos($haystack, $q) !== false;
            });
        }

        if ($sector !== '') {
            $partners = array_filter(
                $partners,
                fn (array $partner): bool => $partner['sector_key'] === $sector
            );
        }

        if ($cooperation !== '') {
            $partners = array_filter(
                $partners,
                fn (array $partner): bool => in_array($cooperation, $partner['cooperations'], true)
            );
        }

        $partners = array_values($partners);

        return view('public.partners.index', [
            'partners' => $this->paginate($partners, 6, $request),
            'q' => $q,
            'sector' => $sector,
            'cooperation' => $cooperation,
            'sectorOptions' => $sectorOptions,
            'cooperationOptions' => $cooperationOptions,
            'resultCount' => count($partners),
            'totalAll' => count($this->partners()),
        ]);
    }

    public function show(string $slug): View
    {
        $partner = $this->findPartner($slug) ?? abort(404);

        return view('public.partners.show', [
            'partner' => $partner,
            'vacancies' => $this->internshipsByPartner($slug, true),
        ]);
    }
}
