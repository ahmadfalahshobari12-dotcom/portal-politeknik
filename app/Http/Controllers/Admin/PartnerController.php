<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Partner::class);

        $q = trim((string) $request->query('q'));

        $partners = Partner::query()
            ->withCount('internships')
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('slug', "%{$q}%")
                    ->orWhereLike('sector', "%{$q}%")
                    ->orWhereLike('cooperation_type', "%{$q}%")
                    ->orWhereLike('description', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.partners.index', [
            'partners' => $partners,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Partner::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Mitra Industri',
            'item' => new Partner(['is_active' => true]),
            'action' => route('admin.partners.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.partners.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        $this->authorize('create', Partner::class);

        $data = $request->validated();
        unset($data['remove_logo']);
        $data['is_active'] = $request->boolean('is_active');
        $data['logo'] = $this->storeUploadedImage($request->file('logo'), 'partners');

        Partner::create($data);

        return redirect()->route('admin.partners.index')
            ->with('status', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $partner = Partner::findOrFail($id);
        $this->authorize('update', $partner);

        return view('admin.crud.form', [
            'title' => 'Ubah Mitra Industri',
            'item' => $partner,
            'action' => route('admin.partners.update', $partner->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.partners.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(PartnerRequest $request, int $id): RedirectResponse
    {
        $partner = Partner::findOrFail($id);
        $this->authorize('update', $partner);

        $data = $request->validated();
        unset($data['remove_logo']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeUploadedImage($request->file('logo'), 'partners', $partner->logo);
        } elseif ($request->boolean('remove_logo')) {
            $this->deleteUploadedImage($partner->logo);
            $data['logo'] = null;
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')
            ->with('status', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $partner = Partner::findOrFail($id);
        $this->authorize('delete', $partner);

        $this->deleteUploadedImage($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('status', 'Mitra industri berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama Mitra', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Contoh: pt-nusantara-teknologi-digital'],
            ['name' => 'sector', 'label' => 'Sektor Industri', 'type' => 'text', 'required' => true, 'placeholder' => 'Teknologi Informasi'],
            ['name' => 'cooperation_type', 'label' => 'Jenis Kerja Sama', 'type' => 'text', 'required' => true, 'placeholder' => 'Kerja Sama Magang / MoU / MoA'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 6],
            ['name' => 'logo', 'label' => 'Logo', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'],
            ['name' => 'website', 'label' => 'Website', 'type' => 'text', 'placeholder' => 'https://contoh.co.id'],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ['name' => 'phone', 'label' => 'Telepon', 'type' => 'text'],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ];
    }
}
