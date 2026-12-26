<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $q = trim((string) $request->query('q'));

        $programs = StudyProgram::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('slug', "%{$q}%")
                    ->orWhereLike('degree', "%{$q}%")
                    ->orWhereLike('description', "%{$q}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Program Studi',
            'item' => new StudyProgram(['degree' => 'D3', 'is_active' => true, 'sort_order' => 0]),
            'action' => route('admin.study-programs.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.study-programs.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $this->authorize('create', StudyProgram::class);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['image'] = $this->storeUploadedImage($request->file('image'), 'study-programs');

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $program = StudyProgram::findOrFail($id);
        $this->authorize('update', $program);

        return view('admin.crud.form', [
            'title' => 'Ubah Program Studi',
            'item' => $program,
            'action' => route('admin.study-programs.update', $program->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.study-programs.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(StudyProgramRequest $request, int $id): RedirectResponse
    {
        $program = StudyProgram::findOrFail($id);
        $this->authorize('update', $program);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'study-programs', $program->image);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($program->image);
            $data['image'] = null;
        }

        $program->update($data);

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $program = StudyProgram::findOrFail($id);
        $this->authorize('delete', $program);

        $this->deleteUploadedImage($program->image);
        $program->delete();

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama Program Studi', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Contoh: d4-teknologi-rekayasa-perangkat-lunak'],
            ['name' => 'degree', 'label' => 'Jenjang', 'type' => 'select', 'required' => true, 'options' => [
                'D3' => 'D3 (Diploma 3)',
                'D4' => 'D4 (Sarjana Terapan)',
            ]],
            ['name' => 'duration', 'label' => 'Masa Studi', 'type' => 'text', 'placeholder' => '8 Semester'],
            ['name' => 'accreditation', 'label' => 'Akreditasi', 'type' => 'text', 'placeholder' => 'Baik Sekali'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
            ['name' => 'image', 'label' => 'Gambar', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'],
            ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'min' => 0],
            ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
        ];
    }
}
