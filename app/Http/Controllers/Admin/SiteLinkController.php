<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SiteLink::class);

        $q = trim((string) $request->query('q'));

        $links = SiteLink::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('label', "%{$q}%")
                    ->orWhereLike('url', "%{$q}%")
                    ->orWhereLike('category', "%{$q}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Tautan Situs',
            'item' => new SiteLink(['category' => SiteLink::CATEGORY_SISTEM_INFORMASI, 'is_active' => true, 'sort_order' => 0]),
            'action' => route('admin.site-links.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.site-links.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $this->authorize('create', SiteLink::class);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        SiteLink::create($data);

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan situs berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $link = SiteLink::findOrFail($id);
        $this->authorize('update', $link);

        return view('admin.crud.form', [
            'title' => 'Ubah Tautan Situs',
            'item' => $link,
            'action' => route('admin.site-links.update', $link->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.site-links.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(SiteLinkRequest $request, int $id): RedirectResponse
    {
        $link = SiteLink::findOrFail($id);
        $this->authorize('update', $link);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $link->update($data);

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan situs berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $link = SiteLink::findOrFail($id);
        $this->authorize('delete', $link);

        $link->delete();

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan situs berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true],
            ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'placeholder' => 'https://... / mailto:... / tel:...'],
            ['name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'required' => true, 'options' => [
                SiteLink::CATEGORY_SISTEM_INFORMASI => 'Sistem Informasi',
                SiteLink::CATEGORY_KONTAK => 'Kontak Kampus',
                SiteLink::CATEGORY_SOSIAL => 'Media Sosial',
            ]],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'min' => 0],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ];
    }
}
