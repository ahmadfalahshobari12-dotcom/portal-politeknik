<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InternshipRequest;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Internship::class);

        $q = trim((string) $request->query('q'));

        $internships = Internship::query()
            ->with('partner')
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('slug', "%{$q}%")
                    ->orWhereLike('location', "%{$q}%")
                    ->orWhereLike('description', "%{$q}%")
                    ->orWhereHas('partner', fn ($partnerQuery) => $partnerQuery
                        ->whereLike('name', "%{$q}%")
                        ->orWhereLike('slug', "%{$q}%"));
            }))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.internships.index', [
            'internships' => $internships,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Internship::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Lowongan Magang',
            'item' => new Internship([
                'work_mode' => Internship::WORK_MODE_ONSITE,
                'status' => Internship::STATUS_OPEN,
                'is_published' => true,
            ]),
            'action' => route('admin.internships.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.internships.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(InternshipRequest $request): RedirectResponse
    {
        $this->authorize('create', Internship::class);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['deadline'] = $request->filled('deadline') ? $data['deadline'] : null;

        Internship::create($data);

        return redirect()->route('admin.internships.index')
            ->with('status', 'Lowongan magang berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $internship = Internship::with('partner')->findOrFail($id);
        $this->authorize('update', $internship);

        return view('admin.crud.form', [
            'title' => 'Ubah Lowongan Magang',
            'item' => $internship,
            'action' => route('admin.internships.update', $internship->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.internships.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(InternshipRequest $request, int $id): RedirectResponse
    {
        $internship = Internship::findOrFail($id);
        $this->authorize('update', $internship);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['deadline'] = $request->filled('deadline') ? $data['deadline'] : null;

        $internship->update($data);

        return redirect()->route('admin.internships.index')
            ->with('status', 'Lowongan magang berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $internship = Internship::findOrFail($id);
        $this->authorize('delete', $internship);

        $internship->delete();

        return redirect()->route('admin.internships.index')
            ->with('status', 'Lowongan magang berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'partner_id', 'label' => 'Mitra Industri', 'type' => 'select', 'required' => true,
                'options' => Partner::query()->orderBy('name')->pluck('name', 'id')->all(),
                'placeholder' => 'Pilih mitra industri'],
            ['name' => 'title', 'label' => 'Judul Posisi', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Contoh: web-developer-intern-pt-nusantara-teknologi-digital'],
            ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text', 'placeholder' => 'Jakarta Selatan'],
            ['name' => 'work_mode', 'label' => 'Mode Kerja', 'type' => 'select', 'required' => true, 'options' => [
                Internship::WORK_MODE_ONSITE => 'On-site',
                Internship::WORK_MODE_HYBRID => 'Hybrid',
                Internship::WORK_MODE_REMOTE => 'Remote',
            ]],
            ['name' => 'duration', 'label' => 'Durasi', 'type' => 'text', 'placeholder' => '6 Bulan'],
            ['name' => 'deadline', 'label' => 'Batas Pendaftaran', 'type' => 'date'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                Internship::STATUS_OPEN => 'Dibuka',
                Internship::STATUS_CLOSED => 'Ditutup',
            ]],
            ['name' => 'apply_url', 'label' => 'URL Pendaftaran', 'type' => 'text', 'placeholder' => 'https://...'],
            ['name' => 'apply_email', 'label' => 'Email Pendaftaran', 'type' => 'email'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true, 'rows' => 6],
            ['name' => 'requirements', 'label' => 'Persyaratan', 'type' => 'textarea', 'rows' => 6, 'help' => 'Satu persyaratan per baris.'],
            ['name' => 'is_published', 'label' => 'Terpublikasi', 'type' => 'checkbox'],
        ];
    }
}
