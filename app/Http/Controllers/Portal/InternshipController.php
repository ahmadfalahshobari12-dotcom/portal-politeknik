<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $partnerSlug = mb_substr(trim((string) $request->query('mitra')), 0, 100);
        $mode = mb_substr(trim((string) $request->query('mode')), 0, 20);
        $status = mb_substr(trim((string) $request->query('status')), 0, 20);

        $partnerOptions = Partner::active()
            ->orderBy('name')
            ->pluck('name', 'slug')
            ->all();

        $modeOptions = [
            Internship::WORK_MODE_ONSITE => ['label' => 'On-site'],
            Internship::WORK_MODE_HYBRID => ['label' => 'Hybrid'],
            Internship::WORK_MODE_REMOTE => ['label' => 'Remote'],
        ];

        $statusOptions = [
            Internship::STATUS_OPEN => ['label' => 'Dibuka'],
            Internship::STATUS_CLOSED => ['label' => 'Ditutup'],
        ];

        if (! array_key_exists($partnerSlug, $partnerOptions)) {
            $partnerSlug = '';
        }

        if (! array_key_exists($mode, $modeOptions)) {
            $mode = '';
        }

        if (! array_key_exists($status, $statusOptions)) {
            $status = Internship::STATUS_OPEN;
        }

        $jobs = Internship::query()
            ->with('partner')
            ->visible()
            ->where('status', $status)
            ->when($q !== '', function (Builder $query) use ($q) {
                $term = "%{$q}%";

                $query->where(function (Builder $query) use ($term) {
                    $query->whereLike('title', $term)
                        ->orWhereLike('location', $term)
                        ->orWhereLike('description', $term)
                        ->orWhereLike('requirements', $term)
                        ->orWhereHas('partner', function (Builder $query) use ($term) {
                            $query->whereLike('name', $term)
                                ->orWhereLike('sector', $term);
                        });
                });
            })
            ->when($partnerSlug !== '', function (Builder $query) use ($partnerSlug) {
                $query->whereHas('partner', fn (Builder $query) => $query->where('slug', $partnerSlug));
            })
            ->when($mode !== '', fn (Builder $query) => $query->where('work_mode', $mode))
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('public.internships.index', [
            'jobs' => $jobs,
            'q' => $q,
            'partnerSlug' => $partnerSlug,
            'mode' => $mode,
            'status' => $status,
            'partnerOptions' => $partnerOptions,
            'modeOptions' => $modeOptions,
            'statusOptions' => $statusOptions,
            'resultCount' => $jobs->total(),
            'totalAll' => Internship::published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $job = Internship::with('partner')
            ->visible()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherVacancies = Internship::with('partner')
            ->published()
            ->where('partner_id', $job->partner_id)
            ->where('id', '!=', $job->id)
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->get();

        return view('public.internships.show', [
            'job' => $job,
            'otherVacancies' => $otherVacancies,
        ]);
    }
}
