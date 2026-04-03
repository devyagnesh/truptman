<x-layout.blog title="Blog">
    <h1 class="h3 mb-4">Latest posts</h1>

    @if ($posts->isEmpty())
        <p class="text-muted">No posts have been published yet.</p>
    @else
        <div class="row g-4">
            @foreach ($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm">
                        @if ($post->thumbnail_path)
                            <a href="{{ route('blog.show', $post->slug) }}" class="ratio ratio-16x9 bg-secondary bg-opacity-10 overflow-hidden d-block">
                                <img src="{{ asset('storage/'.$post->thumbnail_path) }}" alt="" class="w-100 h-100 object-fit-cover">
                            </a>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h2 class="h5 card-title">
                                <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">{{ $post->title }}</a>
                            </h2>
                            <p class="card-text text-muted small mb-2">
                                {{ $post->published_at?->format('M j, Y g:i A') }}
                                · {{ $post->author->name ?? 'Author' }}
                                @if ($post->category)
                                    · {{ $post->category->name }}
                                @endif
                            </p>
                            @if ($post->tags->isNotEmpty())
                                <p class="small mb-2">
                                    @foreach ($post->tags as $tag)
                                        <span class="badge bg-secondary bg-opacity-10 text-dark me-1">{{ $tag->name }}</span>
                                    @endforeach
                                </p>
                            @endif
                            <p class="card-text flex-grow-1">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 160) }}</p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary btn-sm mt-auto align-self-start">Read more</a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    @endif
</x-layout.blog>
