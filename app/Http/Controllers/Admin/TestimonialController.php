<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Testimonial::class);

        $q = trim((string) $request->query('q'));

        $testimonials = Testimonial::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('role', "%{$q}%")
                    ->orWhereLike('company', "%{$q}%")
                    ->orWhereLike('quote', "%{$q}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Testimoni',
            'item' => new Testimonial(['is_active' => true, 'sort_order' => 0]),
            'action' => route('admin.testimonials.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.testimonials.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $this->authorize('create', Testimonial::class);

        $data = $request->validated();
        unset($data['remove_photo']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['photo'] = $this->storeUploadedImage($request->file('photo'), 'testimonials');

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->authorize('update', $testimonial);

        return view('admin.crud.form', [
            'title' => 'Ubah Testimoni',
            'item' => $testimonial,
            'action' => route('admin.testimonials.update', $testimonial->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.testimonials.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(TestimonialRequest $request, int $id): RedirectResponse
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->authorize('update', $testimonial);

        $data = $request->validated();
        unset($data['remove_photo']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->storeUploadedImage($request->file('photo'), 'testimonials', $testimonial->photo);
        } elseif ($request->boolean('remove_photo')) {
            $this->deleteUploadedImage($testimonial->photo);
            $data['photo'] = null;
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->authorize('delete', $testimonial);

        $this->deleteUploadedImage($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('status', 'Testimoni berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
            ['name' => 'role', 'label' => 'Peran / Jabatan', 'type' => 'text'],
            ['name' => 'company', 'label' => 'Instansi', 'type' => 'text'],
            ['name' => 'quote', 'label' => 'Kutipan Testimoni', 'type' => 'textarea', 'required' => true, 'rows' => 5],
            ['name' => 'photo', 'label' => 'Foto', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'min' => 0],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ];
    }
}
