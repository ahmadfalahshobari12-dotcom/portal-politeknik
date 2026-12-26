<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $sector = mb_substr(trim((string) $request->query('sektor')), 0, 100);
        $cooperation = mb_substr(trim((string) $request->query('kerja_sama')), 0, 100);

        $sectorOptions = Partner::active()
            ->whereNotNull('sector')
            ->where('sector', '!=', '')
            ->distinct()
            ->orderBy('sector')
            ->pluck('sector', 'sector')
            ->all();

        $cooperationOptions = Partner::active()
            ->whereNotNull('cooperation_type')
            ->where('cooperation_type', '!=', '')
            ->distinct()
            ->orderBy('cooperation_type')
            ->pluck('cooperation_type', 'cooperation_type')
            ->all();

        if (! array_key_exists($sector, $sectorOptions)) {
            $sector = '';
        }

        if (! array_key_exists($cooperation, $cooperationOptions)) {
            $cooperation = '';
        }

        $partners = Partner::query()
            ->active()
            ->withCount(['internships as active_internships_count' => fn (Builder $query) => $query->published()])
            ->when($q !== '', function (Builder $query) use ($q) {
                $term = "%{$q}%";

                $query->where(function (Builder $query) use ($term) {
                    $query->whereLike('name', $term)
                        ->orWhereLike('sector', $term)
                        ->orWhereLike('cooperation_type', $term)
                        ->orWhereLike('description', $term);
                });
            })
            ->when($sector !== '', fn (Builder $query) => $query->where('sector', $sector))
            ->when($cooperation !== '', fn (Builder $query) => $query->where('cooperation_type', $cooperation))
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        return view('public.partners.index', [
            'partners' => $partners,
            'q' => $q,
            'sector' => $sector,
            'cooperation' => $cooperation,
            'sectorOptions' => $sectorOptions,
            'cooperationOptions' => $cooperationOptions,
            'resultCount' => $partners->total(),
            'totalAll' => Partner::active()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $partner = Partner::query()
            ->active()
            ->withCount(['internships as active_internships_count' => fn (Builder $query) => $query->published()])
            ->where('slug', $slug)
            ->firstOrFail();

        $vacancies = $partner->internships()
            ->with('partner')
            ->published()
            ->orderBy('deadline')
            ->get();

        return view('public.partners.show', [
            'partner' => $partner,
            'vacancies' => $vacancies,
        ]);
    }
}
