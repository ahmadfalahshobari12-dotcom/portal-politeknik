<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F2942">
    <title>Masuk Panel Admin — Politeknik Nusantara</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-lowest text-light-on-surface font-body antialiased min-h-screen flex flex-col justify-center items-center px-gutter-md py-section-sm">
    <main class="w-full max-w-md flex flex-col gap-gutter-lg">
        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-sm overflow-hidden">
            <div class="h-1.5 bg-deep-navy"></div>

            <div class="p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col items-center text-center gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="w-11 h-11 rounded bg-deep-navy text-on-deep-navy flex items-center justify-center shrink-0">
                            <x-icon name="school" class="text-headline-sm" />
                        </span>
                        <div class="flex flex-col items-start text-left">
                            <span class="font-title text-title-lg text-light-on-surface">Politeknik Nusantara</span>
                            <span class="font-label text-label-sm text-teal-deep">Portal Administrasi</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <h1 class="font-headline text-headline-sm text-light-on-surface">Masuk Panel Admin</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Kelola konten portal, mitra industri, dan lowongan magang kampus.
                        </p>
                    </div>
                </div>

                @if (session('status'))
                    <div class="rounded bg-teal-surface text-on-teal-surface px-gutter-md py-gutter-sm flex items-center gap-gutter-sm" role="status">
                        <x-icon name="check_circle" class="text-title-md shrink-0" />
                        <span class="font-body text-body-md">{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded bg-amber-surface text-on-amber-surface px-gutter-md py-gutter-sm flex items-start gap-gutter-sm" role="alert">
                        <x-icon name="error" class="text-title-md shrink-0" />
                        <span class="font-body text-body-md">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-gutter-md" x-data="{ showPassword: false }">
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="email" class="font-label text-label-lg text-light-on-surface">Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">mail</span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                                   placeholder="nama@politekniknusantara.ac.id"
                                   class="w-full pl-10 pr-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-outline focus:border-teal-deep focus:ring-2 focus:ring-teal-deep/20 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="password" class="font-label text-label-lg text-light-on-surface">Password</label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                            <input id="password" name="password" type="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" required
                                   placeholder="Masukkan kata sandi"
                                   class="w-full pl-10 pr-12 py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-outline focus:border-teal-deep focus:ring-2 focus:ring-teal-deep/20 focus:outline-none">
                            <button type="button" @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded flex items-center justify-center text-light-on-surface-variant hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy">
                                <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-gutter-xs">
                        <label class="inline-flex items-center gap-gutter-sm cursor-pointer select-none">
                            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))
                                   class="w-4 h-4 rounded-sm border-light-outline text-deep-navy focus:ring-deep-navy">
                            <span class="font-body text-body-md text-light-on-surface-variant">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-deep-navy text-on-deep-navy font-label hover:bg-primary-20 active:scale-[0.99] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy focus-visible:ring-offset-2">
                        <x-icon name="login" class="text-title-md" />
                        <span class="font-label text-label-lg">Masuk</span>
                    </button>
                </form>

                <div class="pt-gutter-md border-t border-light-outline-variant text-center">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center justify-center gap-gutter-xs font-label text-label-lg text-teal-deep hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-deep-navy rounded px-gutter-sm py-gutter-xs">
                        <x-icon name="arrow_back" class="text-title-md" />
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </section>

        <p class="font-label text-label-md text-light-on-surface-variant text-center">
            © {{ date('Y') }} Politeknik Nusantara — Sistem Informasi Kampus
        </p>
    </main>
</body>
</html>
