@props(['id' => 'subscribe'])

<section id="{{ $id }}" class="newsletter-box">
        <div class="newsletter-inner">
            <div>
                <p class="eyebrow"><x-icon name="mail" class="w-4" /> Newsletter</p>
                <h2>Letters from the workbench<span>.</span></h2>
                <p>Get a note when a new essay goes up. Unsubscribe anytime.</p>
            </div>
            <div class="w-full md:max-w-sm">
                @if (session('subscribed'))
                    <div class="animate-pop flex items-center gap-3 rounded-xl border border-accent/40 bg-accent-soft px-4 py-4 text-sm text-ink">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-accent text-white dark:text-[#1a1206]">
                            <x-icon name="check" class="w-4 h-4" />
                        </span>
                        <span>{{ session('subscribed') }}</span>
                    </div>
                @else
                    <form action="{{ route('blog.subscribe') }}" method="POST" class="flex flex-col gap-2.5 sm:flex-row">
                        @csrf
                        {{-- Honeypot --}}
                        <input type="text" name="_hp_email" tabindex="-1" autocomplete="off"
                               class="hidden" aria-hidden="true">

                        <label for="{{ $id }}-email" class="sr-only">Email address</label>
                        <input id="{{ $id }}-email" type="email" name="email" required
                               value="{{ old('email') }}" placeholder="you@example.com"
                               class="min-w-0 flex-1 rounded-lg border border-line bg-surface px-4 py-3 text-sm text-ink
                                      placeholder:text-faint transition-colors duration-200
                                      focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25">
                        <button type="submit" class="btn btn-accent">
                            Subscribe
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </button>
                    </form>
                    @error('email')
                        <p class="mt-2 font-mono text-xs text-red-500">{{ $message }}</p>
                    @enderror
                @endif
            </div>
        </div>
</section>
