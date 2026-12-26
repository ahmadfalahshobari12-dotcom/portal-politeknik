<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);

        $q = trim((string) $request->query('q'));

        $facilities = Facility::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('slug', "%{$q}%")
                    ->orWhereLike('description', "%{$q}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Fasilitas',
            'item' => new Facility(['is_active' => true, 'sort_order' => 0]),
            'action' => route('admin.facilities.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.facilities.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $this->authorize('create', Facility::class);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['image'] = $this->storeUploadedImage($request->file('image'), 'facilities');

        Facility::create($data);

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $facility = Facility::findOrFail($id);
        $this->authorize('update', $facility);

        return view('admin.crud.form', [
            'title' => 'Ubah Fasilitas',
            'item' => $facility,
            'action' => route('admin.facilities.update', $facility->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.facilities.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(FacilityRequest $request, int $id): RedirectResponse
    {
        $facility = Facility::findOrFail($id);
        $this->authorize('update', $facility);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'facilities', $facility->image);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($facility->image);
            $data['image'] = null;
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $facility = Facility::findOrFail($id);
        $this->authorize('delete', $facility);

        $this->deleteUploadedImage($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Contoh: laboratorium-komputer'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
            ['name' => 'image', 'label' => 'Gambar', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'min' => 0],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ];
    }
}
