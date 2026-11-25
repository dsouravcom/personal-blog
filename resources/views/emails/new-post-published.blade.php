@extends('emails.layout', [
    'heading' => $post->title,
    'label' => 'New journal entry',
    'preview' => $post->excerpt ?: 'New writing from '.config('site.author.name').'.',
    'actionUrl' => route('blog.show', $post->slug),
    'actionLabel' => 'Read the article',
])

@section('body')
    <p style="margin:0 0 16px; color:#53574d; font:13px/20px 'Courier New',monospace;">
        {{ config('site.author.name') }}
        @if($post->published_at) &middot; {{ $post->published_at->format('F j, Y') }} @endif
    </p>
    @if($post->cover_image)
        <img src="{{ url($post->cover_image) }}" width="534" alt="{{ $post->cover_image_alt ?: $post->title }}" style="display:block; width:100%; max-width:534px; height:auto; border:0;">
    @endif
    @if($post->excerpt)
        <p style="margin:16px 0 0; color:#363a30; font:18px/28px Georgia,serif;">{{ $post->excerpt }}</p>
    @endif
    @if($post->tags->isNotEmpty())
        <p style="margin:16px 0 0; color:#53574d; font:13px/20px 'Courier New',monospace;">
            {{ $post->tags->pluck('name')->implode(' · ') }}
        </p>
    @endif
@endsection
