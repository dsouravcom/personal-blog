@props(['post', 'activeTag' => null, 'heading' => 'h3'])

<article class="archive-row">
    <div class="entry-meta"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time><span>{{ $post->readingTime() }} min read</span></div>
    <div>
        <{{ $heading }}><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></{{ $heading }}>
        @if($post->excerpt)<p class="line-clamp-2">{{ $post->excerpt }}</p>@endif
        @if($post->tags->isNotEmpty())
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach($post->tags as $tag)<a class="tag" href="{{ route('blog.tag', $tag->slug) }}" @if($activeTag?->is($tag)) aria-current="page" @endif>{{ $tag->name }}</a>@endforeach
            </div>
        @endif
    </div>
    @if($post->cover_image)
        <img src="{{ $post->cover_image }}" loading="lazy" decoding="async" width="120" height="80" alt="{{ $post->cover_image_alt ?? '' }}">
    @endif
</article>
