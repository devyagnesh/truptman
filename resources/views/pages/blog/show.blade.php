<x-layout.blog :title="$post->title">
    <article class="mx-auto" style="max-width: 760px;">
        @if ($previewMode ?? false)
            <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
                <strong>Preview</strong> — This post is not on the public blog yet (draft, scheduled, or unpublished). Only you can open this link while logged in.
            </div>
        @endif
        <p class="text-muted small mb-2">
            <a href="{{ route('blog.index') }}" class="text-decoration-none">&larr; Back to blog</a>
        </p>
        <h1 class="h2 mb-3">{{ $post->title }}</h1>
        <p class="text-muted mb-3">
            {{ $post->published_at?->format('F j, Y g:i A') }}
            · By {{ $post->author->name ?? 'Author' }}
            @if ($post->category)
                · {{ $post->category->name }}
            @endif
        </p>
        @if ($post->tags->isNotEmpty())
            <p class="mb-4">
                @foreach ($post->tags as $tag)
                    <span class="badge bg-secondary bg-opacity-10 text-dark me-1">{{ $tag->name }}</span>
                @endforeach
            </p>
        @endif

        @if ($post->thumbnail_path)
            <div class="mb-4 rounded overflow-hidden bg-light">
                <img src="{{ asset('storage/'.$post->thumbnail_path) }}" alt="" class="img-fluid w-100">
            </div>
        @endif

        <div class="blog-content lh-lg">
            {!! $post->content !!}
        </div>
    </article>
</x-layout.blog>
