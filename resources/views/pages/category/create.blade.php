<x-layout.app title="Create Category">
 <form action="{{ route('categories.store') }}" method="POST" class="col-12 row vertical-gap sm-gap justify-content-center">
        @csrf

        <div class="col-12">
            <input
                type="text"
                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                id="name"
                name="name"
                placeholder="Category Name"
                value="{{ old('name') }}"
            />
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <input
                type="text"
                class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}"
                id="slug"
                name="slug"
                placeholder="Category Slug"
                value="{{ old('slug') }}"
            />
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <button
                type="submit"
                class="btn btn-brand btn-block text-center"
            >Create Category</button>
        </div>

    </form>

    @push('scripts')
        <script>
            document.getElementById('name').addEventListener('input', function() {
                document.getElementById('slug').value = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-');
            });
        </script>
    @endpush
</x-layout.app>
