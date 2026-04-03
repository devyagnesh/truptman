<x-layout.app title="Edit Tag">
    <div class="rui-page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('tags.update', $tag->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Tag Name</label>
                            <input
                                type="text"
                                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                id="name"
                                name="name"
                                placeholder="Enter Tag Name"
                                value="{{ old('name', $tag->name) }}"
                            />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Tag Slug</label>
                            <input
                                type="text"
                                class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                                id="slug"
                                name="slug"
                                placeholder="tag-slug"
                                value="{{ old('slug', $tag->slug) }}"
                            />
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('tags.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button
                                type="submit"
                                class="btn btn-primary"
                            >Update Tag</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(function() {
                document.getElementById('name').addEventListener('input', function() {
                    document.getElementById('slug').value = this.value
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-');
                });
            });
        </script>
    @endpush
</x-layout.app>
