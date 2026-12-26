<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\HasInternshipData;
use App\Http\Controllers\Portal\Concerns\HasPartnerData;
use App\Http\Controllers\Portal\Concerns\ProvidesPortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    use ProvidesPortalData;
    use HasPartnerData;
    use HasInternshipData;

    public function index(Request $request): View
    {
        $q = $this->clean($request->query('q'));
        $partnerSlug = $this->clean($request->query('mitra'), 100);
        $mode = $this->clean($request->query('mode'), 20);
        $status = $this->clean($request->query('status'), 20);

        $partners = $this->partners();
        $modeOptions = $this->workModes();
        $statusOptions = $this->vacancyStatuses();

        $partnerOptions = [];
        foreach ($partners as $partner) {
            $partnerOptions[$partner['slug']] = $partner['short_name'];
        }

        if (! array_key_exists($partnerSlug, $partnerOptions)) {
            $partnerSlug = '';
        }

        if (! array_key_exists($mode, $modeOptions)) {
            $mode = '';
        }

        if (! array_key_exists($status, $statusOptions)) {
            $status = '';
        }

        $jobs = $this->internships();

        if ($q !== '') {
            $jobs = array_filter($jobs, function (array $job) use ($q): bool {
                $partnerName = $job['partner']['short_name'] ?? '';
                $haystack = implode(' ', [
                    $job['title'],
                    $partnerName,
                    $job['partner']['sector_label'] ?? '',
                    $job['location_full'],
                    $job['summary'],
                ]);

                return mb_stripos($haystack, $q) !== false;
            });
        }

        if ($partnerSlug !== '') {
            $jobs = array_filter($jobs, fn (array $job): bool => $job['partner_slug'] === $partnerSlug);
        }

        if ($mode !== '') {
            $jobs = array_filter($jobs, fn (array $job): bool => $job['mode'] === $mode);
        }

        if ($status !== '') {
            $jobs = array_filter($jobs, fn (array $job): bool => $job['status'] === $status);
        }

        $jobs = array_values($jobs);

        return view('public.internships.index', [
            'jobs' => $this->paginate($jobs, 6, $request),
            'q' => $q,
            'partnerSlug' => $partnerSlug,
            'mode' => $mode,
            'status' => $status,
            'partnerOptions' => $partnerOptions,
            'modeOptions' => $modeOptions,
            'statusOptions' => $statusOptions,
            'resultCount' => count($jobs),
            'totalAll' => count($this->internships()),
        ]);
    }

    public function show(string $slug): View
    {
        $job = $this->findInternship($slug) ?? abort(404);
        $otherVacancies = array_values(array_filter(
            $this->internshipsByPartner($job['partner_slug'], true),
            fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('public.internships.show', [
            'job' => $job,
            'otherVacancies' => $otherVacancies,
        ]);
    }
}
