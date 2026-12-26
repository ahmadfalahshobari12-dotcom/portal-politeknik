<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $q = trim((string) $request->query('q'));

        $users = User::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('email', "%{$q}%")
                    ->orWhereLike('role', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.crud.form', [
            'title' => 'Tambah Pengguna',
            'item' => new User(['role' => User::ROLE_EDITOR]),
            'action' => route('admin.users.store'),
            'method' => 'POST',
            'cancelUrl' => route('admin.users.index'),
            'fields' => $this->fields(true),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $data['email_verified_at'] = now();

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        return view('admin.crud.form', [
            'title' => 'Ubah Pengguna',
            'item' => $user,
            'action' => route('admin.users.update', $user->id),
            'method' => 'PUT',
            'cancelUrl' => route('admin.users.index'),
            'fields' => $this->fields(false),
        ]);
    }

    public function update(UserRequest $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $this->authorize('delete', $user);

        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    private function fields(bool $creating): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ['name' => 'role', 'label' => 'Peran', 'type' => 'select', 'required' => true, 'options' => [
                User::ROLE_ADMIN => 'Admin',
                User::ROLE_EDITOR => 'Editor',
            ]],
            ['name' => 'password', 'label' => 'Kata Sandi', 'type' => 'password', 'required' => $creating,
                'help' => $creating ? 'Minimal 8 karakter.' : 'Kosongkan jika tidak ingin mengubah kata sandi.'],
        ];
    }
}
