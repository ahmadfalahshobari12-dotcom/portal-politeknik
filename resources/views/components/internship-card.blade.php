@props(['job', 'variant' => 'compact'])

@if ($variant === 'detailed')
    <article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150">
        <div class="flex flex-col gap-gutter-md">
            <div class="flex items-start justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <div class="w-12 h-12 rounded-md {{ $job['partner']['initials_class'] }} flex items-center justify-center shrink-0">
                        <span class="font-title text-title-md">{{ $job['partner']['initials'] }}</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-teal-deep leading-snug">{{ $job['partner']['short_name'] }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">{{ $job['mode_label'] }}</span>
                    </div>
                </div>
                <x-status-badge :status="$job['status']" class="shrink-0" />
            </div>

            <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                <a href="{{ route('internships.show', $job['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $job['title'] }}</a>
            </h2>

            <div class="grid grid-cols-2 gap-x-gutter-sm gap-y-gutter-sm text-light-on-surface-variant">
                <div class="flex items-center gap-gutter-xs min-w-0">
                    <x-icon name="location_on" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job['location_city'] }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs min-w-0 tabular-nums">
                    <x-icon name="schedule" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job['duration'] }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs min-w-0 tabular-nums">
                    <x-icon name="group" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job['quota_label'] }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs min-w-0 tabular-nums">
                    <x-icon name="payments" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job['allowance_short'] }}</span>
                </div>
            </div>
        </div>

        <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-xs text-light-on-surface-variant tabular-nums">
                <x-icon name="event" class="text-label-lg" />
                <span class="font-label text-label-sm">{{ $job['is_open'] ? 'Batas: ' : 'Ditutup: ' }}{{ $job['deadline_short'] }}</span>
            </div>
            <a href="{{ route('internships.show', $job['slug']) }}" class="btn btn-navy btn-sm">Lihat Detail</a>
        </footer>
    </article>
@else
    <article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-md shadow-sm hover:border-teal-accent transition-colors duration-150">
        <div class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-xs">
                <x-work-mode-badge :mode="$job['mode']" />
                <x-badge variant="navy">{{ $job['quota_label'] }}</x-badge>
            </div>

            <header class="flex flex-col gap-gutter-xs">
                <h3 class="font-title text-title-lg text-light-on-surface text-balance">
                    <a href="{{ route('internships.show', $job['slug']) }}" class="rounded hover:text-teal-deep transition-colors duration-150">{{ $job['title'] }}</a>
                </h3>
                <p class="font-label text-label-md text-teal-deep">{{ $job['partner']['short_name'] }}</p>
            </header>

            <div class="flex flex-col gap-gutter-xs text-light-on-surface-variant">
                <div class="flex items-center gap-gutter-xs">
                    <x-icon name="location_on" class="text-title-md" />
                    <span class="font-body text-body-md">{{ $job['location_full'] }}</span>
                </div>
                <div class="flex items-center gap-gutter-xs tabular-nums">
                    <x-icon name="event" class="text-title-md" />
                    <span class="font-body text-body-md">Batas: {{ $job['deadline_short'] }}</span>
                </div>
            </div>
        </div>

        <footer class="pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('internships.show', $job['slug']) }}" class="btn btn-navy w-full py-gutter-sm text-label-md">Lihat Detail</a>
        </footer>
    </article>
@endif
