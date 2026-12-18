@extends('layouts.app', ['py' => 'py-16'])

@section('title', 'Unsubscribe — ' . config('site.name'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="flex min-h-[55vh] items-center justify-center">
    <div class="reveal w-full max-w-md text-center">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-line bg-surface">
            <x-icon name="mail" class="w-6 h-6 text-muted" />
        </div>
        <h1 class="mt-6 text-2xl sm:text-3xl font-semibold tracking-tight text-ink">Unsubscribe from the newsletter?</h1>
        <p class="mx-auto mt-3 max-w-sm leading-relaxed text-muted">
            Confirm below to stop receiving new posts by email.
        </p>

        <form action="{{ request()->fullUrl() }}" method="POST" class="mt-8 flex flex-wrap justify-center gap-3">
            @csrf
            <button type="submit" class="btn btn-primary pressable">Confirm unsubscribe</button>
            <a href="{{ route('blog.index') }}" class="btn btn-ghost pressable">Keep my subscription</a>
        </form>
    </div>
</div>
@endsection
