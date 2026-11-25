<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('site.title'))</title>
    <meta name="description" content="@yield('description', config('site.description'))">
    <meta name="author" content="{{ config('site.author.name') }}">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Theme --}}
    <meta name="theme-color" content="#f6f3ea" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#191a16" media="(prefers-color-scheme: dark)">
    <meta name="color-scheme" content="light dark">

    {{-- Icons + feed --}}
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="alternate" type="application/rss+xml" title="{{ config('site.name') }} — RSS" href="{{ url('/feed') }}">

    {{-- Default social card (pages override via @push('head')) --}}
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:locale" content="{{ config('site.locale') }}">
    <meta name="twitter:site" content="{{ config('site.socials.twitter_handle') }}">
    <meta name="twitter:creator" content="{{ config('site.socials.twitter_handle') }}">

    <link rel="preload" href="{{ Vite::asset('resources/fonts/barlow-condensed.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- No-flash theme boot + scroll-reveal opt-in (before first paint) --}}
    <script>
        (function () {
            try {
                var t = localStorage.theme;
                if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    {{-- Global structured data: author + website --}}
    <x-json-ld :data="[
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                '@id' => url('/') . '#person',
                'name' => config('site.author.name'),
                'url' => config('site.author.url'),
                'jobTitle' => config('site.author.job_title'),
                'description' => config('site.author.bio'),
                'sameAs' => array_values(array_filter([
                    config('site.socials.twitter'),
                    config('site.socials.github'),
                    config('site.socials.linkedin'),
                    config('site.socials.portfolio'),
                ])),
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'url' => url('/'),
                'name' => config('site.name'),
                'description' => config('site.description'),
                'inLanguage' => 'en',
                'publisher' => ['@id' => url('/') . '#person'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => [
                        '@type' => 'EntryPoint',
                        'urlTemplate' => url('/search') . '?q={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ]" />

    @stack('head')
</head>
<body class="journal min-h-screen flex flex-col bg-paper text-ink antialiased font-sans selection:bg-accent">

    {{-- Skip link --}}
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-100 focus:rounded-lg focus:bg-ink focus:px-4 focus:py-2 focus:text-paper focus:text-sm">
        Skip to content
    </a>

    {{-- Reading progress (opt-in per page) --}}
    @if($progress ?? false)
        <div id="reading-progress" class="fixed top-0 left-0 z-60 h-0.5 w-0 bg-accent" style="transition: width 120ms linear;"></div>
    @endif

    <header class="journal-nav sticky top-0 z-50">
        <div class="journal-shell nav-inner">
            <a class="wordmark" href="{{ route('blog.index') }}" aria-label="Sourav.dev journal home">
                <img class="brand-mark" src="{{ asset('favicon.ico') }}" alt="" width="30" height="30">
                <span>sourav<span class="text-accent">.dev</span></span>
                <span class="brand-section">Journal</span>
            </a>
            <nav class="nav-links" aria-label="Primary">
                <a href="{{ route('blog.index') }}#writing">Writing</a>
                <a href="{{ config('site.author.url') }}">Portfolio ↗</a>
                @auth <a href="{{ route('admin.posts.index') }}">Dashboard</a> @endauth
            </nav>
            <div class="nav-actions">
                <a href="{{ route('blog.search') }}" data-command-open class="nav-icon" aria-label="Search writing"><x-icon name="search" /></a>
                <button type="button" data-theme-toggle class="nav-icon" aria-label="Switch color theme">
                    <x-icon name="sun" class="hidden dark:block" /><x-icon name="moon" class="dark:hidden" />
                </button>
                <a class="nav-subscribe" href="{{ route('blog.index') }}#subscribe">Subscribe <x-icon name="arrow-right" class="w-4" /></a>
                <button type="button" class="nav-icon mobile-toggle" data-menu-toggle aria-controls="mobile-nav" aria-expanded="false" aria-label="Navigation menu"><x-icon name="menu" /></button>
            </div>
        </div>
        <nav id="mobile-nav" data-menu-panel class="hidden border-t border-line px-5 py-3 md:hidden" aria-label="Mobile">
            <a href="{{ route('blog.index') }}#writing">Writing</a>
            <a href="{{ route('blog.index') }}#subscribe">Subscribe</a>
            <a href="{{ config('site.author.url') }}">Portfolio ↗</a>
            <a href="{{ route('blog.feed') }}">RSS feed</a>
            @auth <a href="{{ route('admin.posts.index') }}">Dashboard</a> @endauth
        </nav>
    </header>

    <main id="main" class="journal-shell grow {{ $py ?? 'py-12 sm:py-16' }}">
        @yield('content')
    </main>

    <footer class="journal-footer">
        <div class="journal-shell">
            <div class="footer-grid">
                <div>
                    <p class="eyebrow">Sourav Dutta’s journal</p>
                    <a href="{{ route('blog.index') }}" class="footer-name">Field Notes<span>.</span></a>
                </div>
                <nav aria-label="Journal links"><p>Journal</p>
                    <a href="{{ route('blog.index') }}#writing">All writing</a>
                    <a href="{{ route('blog.feed') }}">RSS feed</a>
                    <a href="{{ route('blog.sitemap') }}">Sitemap</a>
                </nav>
                <nav aria-label="Elsewhere"><p>Elsewhere</p>
                    <a href="{{ config('site.author.url') }}">Portfolio ↗</a>
                    <a href="{{ config('site.socials.github') }}">GitHub ↗</a>
                    <a href="{{ config('site.socials.linkedin') }}">LinkedIn ↗</a>
                    <a href="{{ config('site.socials.twitter') }}">Twitter / X ↗</a>
                </nav>
            </div>
            <div class="footer-base"><span>© {{ now()->year }} Sourav Dutta</span><span>Kolkata, India</span></div>
        </div>
    </footer>

    {{-- ─── Command palette ────────────────────────────────────────────────── --}}
    <div data-command-palette class="fixed inset-0 z-80 hidden" role="dialog" aria-modal="true" aria-label="Search">
        <div data-command-backdrop class="absolute inset-0 bg-paper/70 backdrop-blur-sm opacity-0 transition-opacity duration-200"></div>
        <div class="relative mx-auto mt-[12vh] w-[92%] max-w-xl">
            <div data-command-card
                 class="overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl opacity-0 scale-95 transition-all duration-200"
                 style="transform-origin: top center;">
                <div class="flex items-center gap-3 border-b border-line px-4">
                    <x-icon name="search" class="w-4 h-4 text-faint" />
                    <input type="text" data-command-input aria-label="Search posts"
                           class="w-full bg-transparent py-4 text-sm text-ink placeholder:text-faint focus:outline-none"
                           placeholder="Search posts…" autocomplete="off" spellcheck="false">
                    <kbd class="rounded border border-line bg-surface-2 px-1.5 py-0.5 font-mono text-[0.6rem] text-faint">ESC</kbd>
                </div>
                <div data-command-results class="max-h-[52vh] overflow-y-auto p-2">
                    <p class="px-3 py-6 text-center text-sm text-faint">Start typing to search…</p>
                </div>
                <div class="flex items-center justify-between border-t border-line px-4 py-2.5 font-mono text-[0.65rem] text-faint">
                    <span class="inline-flex items-center gap-1.5"><x-icon name="sparkles" class="w-3 h-3 text-accent" /> Search the blog</span>
                    <span>↵ to open · ↑↓ to navigate</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Back to top ────────────────────────────────────────────────────── --}}
    <button type="button" data-back-to-top
            class="pressable fixed bottom-6 right-6 z-40 grid h-11 w-11 translate-y-4 place-items-center rounded-full border border-line bg-surface text-muted opacity-0 shadow-lg transition-all duration-300 hover:text-ink"
            aria-label="Back to top">
        <x-icon name="arrow-up" class="w-4 h-4" />
    </button>

    {{-- Site behaviour analytics --}}
    <script>
      (function() {
        try {
          if (window.location && window.location.search && window.location.search.indexOf('capture-sitebehaviour-heatmap') !== -1) {
            sessionStorage.setItem('capture-sitebehaviour-heatmap', '_');
          }
          var sbSiteSecret = 'dbfebdb2-f19c-41bb-857e-745a2328cb57';
          window.sitebehaviourTrackingSecret = sbSiteSecret;
          var s = document.createElement('script');
          s.defer = true;
          s.id = 'site-behaviour-script-v2';
          s.src = 'https://sitebehaviour-cdn.fra1.cdn.digitaloceanspaces.com/index.min.js?sitebehaviour-secret=' + sbSiteSecret;
          document.head.appendChild(s);
        } catch (e) { console.error(e); }
      })();
    </script>

    @if(session('error') === 'Too many requests. Please slow down.')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof window.showRateLimitPopup === 'function') window.showRateLimitPopup();
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
