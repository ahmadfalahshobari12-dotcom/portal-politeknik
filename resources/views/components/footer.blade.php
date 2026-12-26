@php
    $footerLinks = [
        ['label' => 'Profil Institusi', 'url' => route('profile')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index')],
        ['label' => 'Fasilitas Kampus', 'url' => route('facilities.index')],
        ['label' => 'Mitra Industri', 'url' => route('partners.index')],
        ['label' => 'Lowongan Magang', 'url' => route('internships.index')],
        ['label' => 'Berita Kampus', 'url' => route('news.index')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index')],
        ['label' => 'Beranda', 'url' => route('home')],
    ];
@endphp

<footer class="bg-deep-navy text-on-deep-navy">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-section-sm lg:py-section">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm self-start rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-deep-navy">
                    <span class="w-10 h-10 rounded bg-teal-deep text-on-teal-deep flex items-center justify-center shrink-0">
                        <x-icon name="school" class="text-title-lg" />
                    </span>
                    <span class="flex flex-col">
                        <span class="font-title text-title-lg text-on-deep-navy">Politeknik Nusantara</span>
                        <span class="font-label text-label-sm text-primary-90">Pendidikan Tinggi Vokasi Terpercaya</span>
                    </span>
                </a>
                <p class="font-body text-body-md text-primary-95 max-w-md">
                    Jl. Soekarno-Hatta No. 145, Kecamatan Lowokwaru, Kota Malang, Jawa Timur 65141, Indonesia.
                </p>
                <p class="font-label text-label-md text-primary-90">
                    Terakreditasi Unggul BAN-PT · 140+ Mitra Industri
                </p>
            </div>

            <div class="lg:col-span-3 flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-md text-on-deep-navy">Kontak Kampus</h2>
                <ul class="flex flex-col gap-gutter-sm text-primary-95">
                    <li class="flex items-center gap-gutter-xs tabular-nums">
                        <x-icon name="call" class="text-title-md text-teal-accent" />
                        <a href="tel:+62341404424" class="font-body text-body-md hover:text-amber-cta transition-colors duration-150">(0341) 404-424</a>
                    </li>
                    <li class="flex items-center gap-gutter-xs min-w-0">
                        <x-icon name="mail" class="text-title-md text-teal-accent" />
                        <a href="mailto:humas@polinus.ac.id" class="font-body text-body-md hover:text-amber-cta transition-colors duration-150 break-all">humas@polinus.ac.id</a>
                    </li>
                    <li class="flex items-start gap-gutter-xs">
                        <x-icon name="schedule" class="text-title-md text-teal-accent mt-0.5" />
                        <span class="font-body text-body-md">Senin–Jumat, 08.00–16.00 WIB</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-md">
                <h2 class="font-title text-title-md text-on-deep-navy">Jelajahi Portal</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm text-primary-95">
                    @foreach ($footerLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="font-body text-body-md hover:text-amber-cta transition-colors duration-150">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-gutter-xl pt-gutter-lg border-t border-primary-30 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-primary-90 text-center sm:text-left">
            <span class="font-body text-body-md">© {{ date('Y') }} Politeknik Nusantara. Seluruh hak cipta dilindungi.</span>
            <span class="font-label text-label-md">Terakreditasi Unggul BAN-PT</span>
        </div>
    </div>
</footer>
