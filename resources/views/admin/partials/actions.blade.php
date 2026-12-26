<div class="inline-flex items-center gap-gutter-xs">
    <a href="{{ $editUrl }}"
       class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm transition-colors duration-150">
        <x-icon name="edit" class="text-label-lg" />
        <span>Edit</span>
    </a>
    <form method="POST" action="{{ $destroyUrl }}" onsubmit="return confirm('Hapus data ini?');" class="inline-flex">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-light-outline-variant text-light-error hover:bg-amber-surface font-label text-label-sm transition-colors duration-150">
            <x-icon name="delete" class="text-label-lg" />
            <span>Hapus</span>
        </button>
    </form>
</div>
