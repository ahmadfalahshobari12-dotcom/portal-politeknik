@php
    $portalLinks = [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Profil Institusi', 'url' => route('profile')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index')],
        ['label' => 'Fasilitas Kampus', 'url' => route('facilities.index')],
        ['label' => 'Mitra Industri', 'url' => route('partners.index')],
        ['label' => 'Lowongan Magang', 'url' => route('internships.index')],
        ['label' => 'Berita Kampus', 'url' => route('news.index')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index')],
    ];

    $links = isset($siteLinks) ? $siteLinks : \App\Models\SiteLink::active()->ordered()->get();
    $linkGroups = [
        \App\Models\SiteLink::CATEGORY_SISTEM_INFORMASI => 'Sistem Informasi',
        \App\Models\SiteLink::CATEGORY_KONTAK => 'Kontak Kampus',
        \App\Models\SiteLink::CATEGORY_SOSIAL => 'Media Sosial',
    ];
    $groupedLinks = $links->groupBy('category');
@endphp

<footer class="bg-deep-navy text-on-deep-navy">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-section-sm lg:py-section">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-4 flex flex-col gap-gutter-md min-w-0">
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
                    Terakreditasi Unggul BAN-PT &middot; 140+ Mitra Industri
                </p>
            </div>

            <div class="lg:col-span-3 flex flex-col gap-gutter-md min-w-0">
                <h2 class="font-title text-title-md text-on-deep-navy">Jelajahi Portal</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-gutter-sm text-primary-95">
                    @foreach ($portalLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="font-body text-body-md hover:text-amber-cta transition-colors duration-150">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md min-w-0">
                <h2 class="font-title text-title-md text-on-deep-navy">Tautan Resmi &amp; Layanan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($linkGroups as $category => $heading)
                        @php $items = $groupedLinks->get($category, collect()); @endphp
                        @if ($items->isNotEmpty())
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-label text-label-sm text-teal-accent">{{ $heading }}</span>
                                <ul class="flex flex-col gap-gutter-xs text-primary-95">
                                    @foreach ($items as $item)
                                        <li class="min-w-0">
                                            @if ($item->url)
                                                @php
                                                    $isExternal = str_starts_with($item->url, 'http://') || str_starts_with($item->url, 'https://');
                                                @endphp
                                                <a href="{{ $item->url }}"
                                                   @if ($isExternal) target="_blank" rel="noopener noreferrer" @endif
                                                   class="font-body text-body-md hover:text-amber-cta transition-colors duration-150 break-words">{{ $item->label }}</a>
                                            @else
                                                <span class="font-body text-body-md break-words">{{ $item->label }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach

                    @if ($links->isEmpty())
                        <p class="font-body text-body-md text-primary-90">Belum ada tautan resmi yang aktif.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-gutter-xl pt-gutter-lg border-t border-primary-30 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-primary-90 text-center sm:text-left">
            <span class="font-body text-body-md">&copy; {{ date('Y') }} Politeknik Nusantara. Seluruh hak cipta dilindungi.</span>
            <span class="font-label text-label-md">Terakreditasi Unggul BAN-PT</span>
        </div>
    </div>
</footer>
