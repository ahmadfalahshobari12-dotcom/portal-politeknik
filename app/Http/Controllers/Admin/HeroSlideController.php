<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        $q = trim((string) $request->query('q'));

        $slides = HeroSlide::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('subtitle', "%{$q}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Hero Slide',
            'item' => new HeroSlide(['is_active' => true, 'sort_order' => 0]),
            'action' => route('admin.hero-slides.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.hero-slides.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $this->authorize('create', HeroSlide::class);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['image'] = $this->storeUploadedImage($request->file('image'), 'hero-slides');

        HeroSlide::create($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $slide = HeroSlide::findOrFail($id);
        $this->authorize('update', $slide);

        return view('admin.crud.form', [
            'title' => 'Ubah Hero Slide',
            'item' => $slide,
            'action' => route('admin.hero-slides.update', $slide->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.hero-slides.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(HeroSlideRequest $request, int $id): RedirectResponse
    {
        $slide = HeroSlide::findOrFail($id);
        $this->authorize('update', $slide);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'hero-slides', $slide->image);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($slide->image);
            $data['image'] = null;
        }

        $slide->update($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $slide = HeroSlide::findOrFail($id);
        $this->authorize('delete', $slide);

        $this->deleteUploadedImage($slide->image);
        $slide->delete();

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Judul Slide', 'type' => 'text', 'required' => true],
            ['name' => 'subtitle', 'label' => 'Subjudul', 'type' => 'text'],
            ['name' => 'image', 'label' => 'Gambar Slide', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'],
            ['name' => 'link_url', 'label' => 'Tautan Tombol', 'type' => 'text', 'placeholder' => '/magang'],
            ['name' => 'button_text', 'label' => 'Teks Tombol', 'type' => 'text', 'placeholder' => 'Cari Lowongan Magang'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'min' => 0],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ];
    }
}
