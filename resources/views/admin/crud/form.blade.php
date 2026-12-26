@extends('layouts.admin')

@section('title', $title)
@section('page-title', $title)

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs min-w-0">
                <h2 class="font-title text-title-lg text-light-on-surface">{{ $title }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Lengkapi kolom bertanda * lalu simpan perubahan.</p>
            </div>
            <a href="{{ $cancelUrl }}" class="btn btn-outline btn-md shrink-0 self-start sm:self-auto">
                <x-icon name="arrow_back" class="text-title-md" />
                <span>Kembali</span>
            </a>
        </div>

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="p-gutter-lg flex flex-col gap-gutter-lg">
            @csrf
            @if (strtoupper($method) !== 'POST')
                @method($method)
            @endif

            @if ($errors->any())
                <div class="rounded bg-amber-surface text-on-amber-surface px-gutter-md py-gutter-sm flex items-start gap-gutter-sm" role="alert">
                    <x-icon name="error" class="text-title-md shrink-0" />
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md">Periksa kembali isian berikut:</span>
                        <ul class="list-disc pl-5 font-body text-body-md">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                @foreach ($fields as $field)
                    @php
                        $name = $field['name'];
                        $type = $field['type'] ?? 'text';
                        $required = $field['required'] ?? false;
                        $full = in_array($type, ['textarea', 'file'], true) || ! empty($field['full']);
                        $value = old($name, $item->{$name} ?? '');
                        if ($value instanceof \Carbon\CarbonInterface) {
                            $value = $type === 'datetime-local' ? $value->format('Y-m-d\TH:i') : $value->format('Y-m-d');
                        }
                    @endphp

                    <div class="{{ $full ? 'md:col-span-2' : '' }} flex flex-col gap-gutter-xs min-w-0">
                        <label for="field-{{ $name }}" class="font-label text-label-lg text-light-on-surface">
                            {{ $field['label'] }}@if ($required) <span class="text-light-error" aria-hidden="true">*</span>@endif
                        </label>

                        @if ($type === 'textarea')
                            <textarea id="field-{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}"
                                      @required($required)
                                      class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface focus:border-teal-deep focus:outline-none">{{ $value }}</textarea>
                        @elseif ($type === 'select')
                            <select id="field-{{ $name }}" name="{{ $name }}" @required($required)
                                    class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface focus:border-teal-deep focus:outline-none">
                                @if (! empty($field['placeholder']))
                                    <option value="">{{ $field['placeholder'] }}</option>
                                @endif
                                @foreach ($field['options'] ?? [] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif ($type === 'checkbox')
                            <input type="hidden" name="{{ $name }}" value="0">
                            <label for="field-{{ $name }}" class="inline-flex items-center gap-gutter-sm font-body text-body-md text-light-on-surface cursor-pointer self-start">
                                <input id="field-{{ $name }}" type="checkbox" name="{{ $name }}" value="1" @checked((bool) $value)
                                       class="w-4 h-4 rounded border-light-outline text-deep-navy focus:ring-deep-navy">
                                <span>Ya, aktifkan</span>
                            </label>
                        @elseif ($type === 'file')
                            @php $current = ($item?->exists ?? false) ? \App\Support\Media::url($item->{$name}) : null; @endphp
                            @if ($current)
                                <div class="flex flex-col gap-gutter-xs">
                                    <img src="{{ $current }}" alt="Gambar saat ini" class="w-28 h-20 rounded object-cover border border-light-outline-variant">
                                    <label class="inline-flex items-center gap-gutter-sm font-body text-body-md text-light-on-surface-variant cursor-pointer">
                                        <input type="checkbox" name="remove_{{ $name }}" value="1" @checked(old('remove_'.$name))
                                               class="w-4 h-4 rounded border-light-outline text-deep-navy">
                                        <span>Hapus gambar saat ini</span>
                                    </label>
                                </div>
                            @endif
                            <input id="field-{{ $name }}" type="file" name="{{ $name }}" accept="{{ $field['accept'] ?? 'image/jpeg,image/png,image/webp' }}"
                                   class="w-full px-gutter-sm py-gutter-xs rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface file:mr-gutter-sm file:px-gutter-sm file:py-gutter-xs file:rounded file:border-0 file:bg-light-primary-container file:text-deep-navy file:font-label file:text-label-md">
                            <span class="font-body text-body-xs text-light-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
                        @else
                            <input id="field-{{ $name }}" type="{{ $type }}" name="{{ $name }}"
                                   value="{{ $type === 'password' ? '' : $value }}"
                                   @if ($type === 'number') min="{{ $field['min'] ?? 0 }}" @endif
                                   @if (! empty($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif
                                   @required($required)
                                   @if ($type === 'password') autocomplete="new-password" @endif
                                   class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-teal-deep focus:outline-none">
                        @endif

                        @if (! empty($field['help']))
                            <span class="font-body text-body-xs text-light-on-surface-variant">{{ $field['help'] }}</span>
                        @endif
                        @error($name)
                            <span class="font-label text-label-sm text-light-error">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                <button type="submit" class="btn btn-primary btn-md">
                    <x-icon name="save" class="text-title-md" />
                    <span>Simpan</span>
                </button>
                <a href="{{ $cancelUrl }}" class="btn btn-outline btn-md">Batal</a>
            </div>
        </form>
    </section>
@endsection
