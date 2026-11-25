@extends('layouts.app', ['py' => 'pb-16'])

@php $pageUrl = $posts->currentPage() > 1 ? $posts->url($posts->currentPage()) : route('blog.index'); @endphp
@section('canonical', $pageUrl)
@section('title', config('site.title') . ($posts->currentPage() > 1 ? ' · Page ' . $posts->currentPage() : ''))
@section('description', config('site.description'))

@push('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('site.title') }}">
    <meta property="og:description" content="{{ config('site.description') }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ url(config('site.og_image')) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ url(config('site.og_image')) }}">

    <x-json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        '@id' => route('blog.index') . '#blog',
        'name' => config('site.name'),
        'description' => config('site.description'),
        'url' => route('blog.index'),
        'inLanguage' => 'en',
        'author' => ['@id' => url('/') . '#person'],
        'blogPost' => $posts->take(10)->map(fn ($p) => [
            '@type' => 'BlogPosting',
            'headline' => $p->title,
            'url' => route('blog.show', $p->slug),
            'datePublished' => $p->published_at?->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => config('site.author.name')],
        ])->all(),
    ]" />
@endpush

@section('content')
    @if($posts->onFirstPage())
        <section class="journal-hero">
            <div class="hero-copy">
                <p class="eyebrow"><span class="signal"></span> The engineering journal of Sourav Dutta</p>
                <h1>Field Notes<span>.</span></h1>
                <p class="hero-intro">Notes from the workbench on building software, designing for the web, and figuring things out along the way.</p>
                <div class="hero-actions">
                    <a href="#writing" class="journal-button">Explore writing <span aria-hidden="true">↓</span></a>
                    <a href="{{ config('site.author.url') }}#about" class="author-link">About the author ↗</a>
                </div>
            </div>
            <figure class="notebook-figure">
                <img src="{{ asset('images/field-notebook.webp') }}" width="960" height="640"
                     alt="An open graph-paper notebook with interface sketches, flow diagrams, and an orange pencil."
                     fetchpriority="high">
                <figcaption>Workbench sketches</figcaption>
            </figure>
        </section>
    @else
        <header class="archive-heading"><p class="eyebrow">Field Notes / Archive</p><h1>Writing<span>.</span></h1></header>
    @endif

    <section id="writing" class="writing-section" aria-labelledby="writing-title">
        <div class="section-rule"><h2 id="writing-title">{{ $featured ? 'Latest writing' : 'All writing' }}</h2><span class="eyebrow">{{ $posts->total() }} {{ Str::plural('entry', $posts->total()) }}</span></div>
        @if($featured)
            <article class="feature-card">
                <a class="feature-art" href="{{ route('blog.show', $featured->slug) }}" aria-label="Read {{ $featured->title }}">
                    @if($featured->cover_image)
                        <img src="{{ $featured->cover_image }}" alt="{{ $featured->cover_image_alt ?? '' }}" width="1200" height="630">
                    @else
                        <span class="type-art" aria-hidden="true">&lcub; / &rcub;</span>
                    @endif
                </a>
                <div class="feature-copy">
                    <div class="eyebrow"><span class="signal"></span> Latest entry @if($featured->tags->isNotEmpty()) / {{ $featured->tags->first()->name }} @endif</div>
                    <h3><a href="{{ route('blog.show', $featured->slug) }}">{{ $featured->title }}</a></h3>
                    @if($featured->excerpt)<p>{{ $featured->excerpt }}</p>@endif
                    <div class="entry-meta"><time datetime="{{ $featured->published_at?->toDateString() }}">{{ $featured->published_at?->format('M j, Y') }}</time> · {{ $featured->readingTime() }} min read</div>
                    <a class="text-link" href="{{ route('blog.show', $featured->slug) }}">Read entry <x-icon name="arrow-right" class="w-4"/></a>
                </div>
            </article>
        @endif
        @if($tags->isNotEmpty())
            <nav class="topic-strip" aria-label="Browse by topic"><span class="eyebrow">Topics</span>
                @foreach($tags as $tag)<a href="{{ route('blog.tag', $tag->slug) }}" class="tag">{{ $tag->name }} <span>{{ $tag->posts_count }}</span></a>@endforeach
            </nav>
        @endif
        @foreach ($posts as $post)
            @continue($featured && $post->is($featured))
            <x-post-card :post="$post" />
        @endforeach
        @if($posts->isEmpty())<p class="py-10 text-muted">No entries yet. Subscribe below to receive the first one.</p>@endif
        <x-pager :paginator="$posts" />
    </section>
    <div class="mt-16"><x-newsletter /></div>
@endsection
