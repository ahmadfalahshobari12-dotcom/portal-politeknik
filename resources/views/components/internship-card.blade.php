@props(['job', 'variant' => 'compact'])

@php
    $partner = $job->partner;
    $partnerName = $partner?->name ?? 'Mitra Industri';
    $partnerInitials = $partner?->initials ?? 'MI';
    $deadline = $job->deadline?->copy()->locale('id')->translatedFormat('d M Y') ?? '-';
@endphp

@if ($variant === 'detailed')
    <article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150">
        <div class="flex flex-col gap-gutter-md">
            <div class="flex items-start justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    @if ($partner?->logo_url)
                        <img src="{{ $partner->logo_url }}" alt="Logo {{ $partnerName }}" class="w-12 h-12 rounded-md object-cover border border-light-outline-variant shrink-0" loading="lazy">
                    @else
                        <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                            <span class="font-title text-title-md">{{ $partnerInitials }}</span>
                        </div>
                    @endif
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-teal-deep leading-snug break-words">{{ $partnerName }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant break-words">{{ $partner?->sector ?? 'Mitra Industri' }}</span>
                    </div>
                </div>
                <x-status-badge :status="$job->status" class="shrink-0" />
            </div>

            <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                <a href="{{ route('internships.show', $job->slug) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $job->title }}</a>
            </h2>

            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ \Illuminate\Support\Str::limit($job->description, 140) }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-gutter-sm gap-y-gutter-sm text-light-on-surface-variant">
                <div class="flex items-center gap-gutter-xs min-w-0">
                    <x-icon name="location_on" class="text-title-md" />
                    <span class="font-body text-body-md break-words">{{ $job->location ?: 'Lokasi belum diinformasikan' }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs min-w-0">
                    <x-icon name="laptop_mac" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job->work_mode_label }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs min-w-0 tabular-nums">
                    <x-icon name="schedule" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job->duration ?: 'Durasi fleksibel' }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs min-w-0 tabular-nums">
                    <x-icon name="event" class="text-title-md" />
                    <span class="font-body text-body-md">Batas: {{ $deadline }}</span>
                </div>
            </div>
        </div>

        <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-md text-teal-deep">Magang Bersertifikat</span>
            <a href="{{ route('internships.show', $job->slug) }}" class="btn btn-navy btn-sm">
                <span>Lihat Detail</span>
                <x-icon name="arrow_forward" class="text-title-md" />
            </a>
        </footer>
    </article>
@else
    <article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150">
        <div class="flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                <x-work-mode-badge :mode="$job->work_mode" />
                <x-status-badge :status="$job->status" />
            </div>

            <header class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-lg text-light-on-surface text-balance">
                    <a href="{{ route('internships.show', $job->slug) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $job->title }}</a>
                </h3>
                <p class="font-label text-label-md text-teal-deep break-words">{{ $partnerName }}</p>
            </header>

            <div class="flex flex-col gap-gutter-xs text-light-on-surface-variant">
                <div class="flex items-center gap-gutter-xs min-w-0">
                    <x-icon name="location_on" class="text-title-md" />
                    <span class="font-body text-body-md break-words">{{ $job->location ?: 'Lokasi belum diinformasikan' }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs tabular-nums">
                    <x-icon name="event" class="text-title-md" />
                    <span class="font-body text-body-md">Batas: {{ $deadline }}</span>
                </div>
            </div>
        </div>

        <footer class="pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('internships.show', $job->slug) }}" class="btn btn-navy w-full py-gutter-sm text-label-md">Lihat Detail</a>
        </footer>
    </article>
@endif
