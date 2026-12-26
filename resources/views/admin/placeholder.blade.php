@extends('layouts.admin')

@section('title', $title)
@section('page-title', $title)

@section('content')
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg lg:p-gutter-xl flex flex-col items-start gap-gutter-md">
        <span class="w-12 h-12 rounded bg-teal-surface text-teal-deep flex items-center justify-center">
            <x-icon name="construction" class="text-headline-sm" />
        </span>
        <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <h2 class="font-title text-title-lg text-light-on-surface">{{ $title }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $description }}</p>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Modul ini siap dikembangkan pada tahap berikutnya dengan tetap mengikuti aturan hak akses admin dan editor.
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-md">
            <x-icon name="arrow_back" class="text-title-md" />
            <span>Kembali ke Dashboard</span>
        </a>
    </section>
@endsection
