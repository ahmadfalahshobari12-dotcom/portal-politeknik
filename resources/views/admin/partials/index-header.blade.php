<div class="p-gutter-lg border-b border-light-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs min-w-0">
        <h2 class="font-title text-title-lg text-light-on-surface">{{ $title }}</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $description }}</p>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm shrink-0">
        <form method="GET" action="{{ $searchAction }}" role="search" class="flex items-center gap-gutter-sm">
            <div class="relative flex-1 sm:w-56">
                <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ $q }}" maxlength="100" aria-label="Cari data"
                       placeholder="{{ $placeholder }}"
                       class="w-full pl-9 pr-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-teal-deep focus:outline-none">
            </div>
            <button type="submit" class="btn btn-outline btn-md shrink-0">Cari</button>
            @if ($q !== '')
                <a href="{{ $searchAction }}" class="btn btn-outline btn-md shrink-0">Reset</a>
            @endif
        </form>

        <a href="{{ $createUrl }}" class="btn btn-navy btn-md shrink-0">
            <x-icon name="add" class="text-title-md" />
            <span>{{ $createLabel }}</span>
        </a>
    </div>
</div>
