<x-layout.app title="Edit Post">
    <div class="rui-page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" id="postForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                                value="{{ old('title', $post->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug"
                                value="{{ old('slug', $post->slug) }}">
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <div id="quillEditor" class="bg-white border rounded" style="min-height: 220px;"></div>
                            <textarea name="content" id="content" class="d-none @error('content') is-invalid @enderror">{{ old('content', $post->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($post->thumbnail_path)
                            <div class="mb-2">
                                <span class="form-label d-block">Current thumbnail</span>
                                <img src="{{ asset('storage/'.$post->thumbnail_path) }}" alt="" class="img-thumbnail" style="max-height: 120px;">
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Replace thumbnail</label>
                            <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" id="thumbnail"
                                name="thumbnail" accept="image/*">
                            @error('thumbnail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                <option value="">Select category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <select name="tags[]" id="tags" class="form-control" multiple size="6">
                                @php
                                    $selectedTags = old('tags', $post->tags->pluck('id')->all());
                                @endphp
                                @foreach ($tags as $tag)
                                    <option value="{{ $tag->id }}" @selected(collect($selectedTags)->contains($tag->id))>{{ $tag->name }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</div>
                            @error('tags')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required
                                    data-initial-status="{{ old('status', $post->status) }}">
                                    <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
                                    <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="published_at" class="form-label">Published at</label>
                                <input type="datetime-local" name="published_at" id="published_at"
                                    class="form-control @error('published_at') is-invalid @enderror"
                                    value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
                                <div class="form-text">The public blog shows this post only after this date and time. When you switch status to Published, the time is set to <strong>now</strong> if it was empty or still in the future. Use a future time here only to schedule.</div>
                                @error('published_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/vendor/quill/dist/quill.snow.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/vendor/quill/dist/quill.min.js') }}"></script>
        <script>
            $(function() {
                const slugInput = document.getElementById('slug');
                let slugTouched = true;

                document.getElementById('title').addEventListener('input', function() {
                    if (!slugTouched && slugInput) {
                        slugInput.value = this.value
                            .toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9\s-]/g, '')
                            .replace(/\s+/g, '-');
                    }
                });
                slugInput.addEventListener('input', function() {
                    slugTouched = true;
                });

                const quill = new Quill('#quillEditor', {
                    theme: 'snow',
                });
                const contentField = document.getElementById('content');
                if (contentField.value) {
                    quill.root.innerHTML = contentField.value;
                }

                $('#postForm').on('submit', function(e) {
                    contentField.value = quill.root.innerHTML;
                    const plain = (quill.getText() || '').replace(/\s+/g, ' ').trim();
                    if (plain.length === 0) {
                        e.preventDefault();
                        window.alert('Please enter post content.');
                        return false;
                    }
                });

                function toDatetimeLocalValue(d) {
                    const pad = (n) => String(n).padStart(2, '0');
                    return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
                }

                function publishedAtIsEmptyOrFuture() {
                    const v = $('#published_at').val();
                    if (!v) {
                        return true;
                    }
                    return new Date(v).getTime() > Date.now();
                }

                function togglePublishedAt() {
                    const published = $('#status').val() === 'published';
                    $('#published_at').prop('required', published);
                }

                let previousStatus = $('#status').data('initial-status') || 'draft';
                $('#status').on('change', function() {
                    const published = $(this).val() === 'published';
                    if (published && previousStatus !== 'published' && publishedAtIsEmptyOrFuture()) {
                        $('#published_at').val(toDatetimeLocalValue(new Date()));
                    }
                    previousStatus = $(this).val();
                    togglePublishedAt();
                });
                togglePublishedAt();
            });
        </script>
    @endpush
</x-layout.app>
