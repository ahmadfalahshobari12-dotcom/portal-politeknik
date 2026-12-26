<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use HandlesUploads;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $q = trim((string) $request->query('q'));

        $posts = Post::query()
            ->with('user')
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('slug', "%{$q}%")
                    ->orWhereLike('excerpt', "%{$q}%")
                    ->orWhereLike('body', "%{$q}%");
            }))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Berita / Pengumuman',
            'item' => new Post([
                'type' => Post::TYPE_BERITA,
                'is_published' => true,
            ]),
            'action' => route('admin.posts.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.posts.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['user_id'] = $request->user()->id;
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $request->filled('published_at') ? $data['published_at'] : null;
        $data['image'] = $this->storeUploadedImage($request->file('image'), 'posts');

        Post::create($data);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $post = Post::findOrFail($id);
        $this->authorize('update', $post);

        return view('admin.crud.form', [
            'title' => 'Ubah Berita / Pengumuman',
            'item' => $post,
            'action' => route('admin.posts.update', $post->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.posts.index'),
            'fields' => $this->fields(),
        ]);
    }

    public function update(PostRequest $request, int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $this->authorize('update', $post);

        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $request->filled('published_at') ? $data['published_at'] : null;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request->file('image'), 'posts', $post->image);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($post->image);
            $data['image'] = null;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $this->authorize('delete', $post);

        $this->deleteUploadedImage($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('status', 'Publikasi berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'required' => true, 'help' => 'Contoh: job-fair-dan-expo-magang-2027'],
            ['name' => 'type', 'label' => 'Jenis Publikasi', 'type' => 'select', 'required' => true, 'options' => [
                Post::TYPE_BERITA => 'Berita',
                Post::TYPE_PENGUMUMAN => 'Pengumuman',
            ]],
            ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'datetime-local'],
            ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3],
            ['name' => 'body', 'label' => 'Isi Publikasi', 'type' => 'textarea', 'required' => true, 'rows' => 12],
            ['name' => 'image', 'label' => 'Gambar Utama', 'type' => 'file', 'accept' => 'image/jpeg,image/png,image/webp'],
            ['name' => 'is_published', 'label' => 'Terpublikasi', 'type' => 'checkbox'],
        ];
    }
}
