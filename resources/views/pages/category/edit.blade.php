<x-layout.app title="Edit Category">
    <div class="rui-page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name</label>
                            <input
                                type="text"
                                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                id="name"
                                name="name"
                                placeholder="Enter Category Name"
                                value="{{ old('name', $category->name) }}"
                            />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Category Slug</label>
                            <input
                                type="text"
                                class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                                id="slug"
                                name="slug"
                                placeholder="category-slug"
                                value="{{ old('slug', $category->slug) }}"
                            />
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button
                                type="submit"
                                class="btn btn-primary"
                            >Update Category</button>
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
