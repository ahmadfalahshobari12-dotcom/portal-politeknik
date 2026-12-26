<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);

        $q = trim((string) $request->query('q'));

        $pages = Page::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('slug', "%{$q}%");
            }))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Halaman',
            'item' => new Page(['is_published' => true]),
            'action' => route('admin.pages.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.pages.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $this->authorize('create', Page::class);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $page = Page::findOrFail($id);
        $this->authorize('update', $page);

        return view('admin.crud.form', [
            'title' => 'Ubah Halaman',
            'item' => $page,
            'action' => route('admin.pages.update', $page->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.pages.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(PageRequest $request, int $id): RedirectResponse
    {
        $page = Page::findOrFail($id);
        $this->authorize('update', $page);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $page = Page::findOrFail($id);
        $this->authorize('delete', $page);

        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('status', 'Halaman berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Judul Halaman', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Gunakan huruf kecil, angka, dan tanda hubung. Contoh: sambutan-direktur'],
            ['name' => 'meta_description', 'label' => 'Deskripsi Meta', 'type' => 'text'],
            ['name' => 'body', 'label' => 'Isi Halaman', 'type' => 'textarea', 'required' => true, 'rows' => 10],
            ['name' => 'is_published', 'label' => 'Terpublikasi', 'type' => 'checkbox'],
        ];
    }
}
