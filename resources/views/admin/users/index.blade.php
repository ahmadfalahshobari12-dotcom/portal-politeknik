@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface">Daftar Pengguna Panel Admin</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Kelola akun admin dan editor yang memiliki akses ke panel administrasi.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Nama</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Email</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Peran</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant whitespace-nowrap">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($users as $user)
                        <tr class="hover:bg-light-surface transition-colors duration-150">
                            <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                                @if ($user->isAdmin())
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Admin</span>
                                @else
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-teal-surface text-on-teal-surface font-label text-label-sm">Editor</span>
                                @endif
                            </td>
                            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant whitespace-nowrap">
                                {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-gutter-md border-t border-light-outline-variant">
                {{ $users->links() }}
            </div>
        @endif
    </section>
@endsection
