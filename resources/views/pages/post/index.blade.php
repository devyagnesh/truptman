<x-layout.app title="Posts">
    <div class="table-responsive-md">
        <div class="d-flex justify-content-between align-items-center my-6 px-6">
            <h5 class="mb-0">Posts</h5>
            <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">
                <span data-feather="plus" class="rui-icon rui-icon-stroke-1_5"></span>
                Add Post
            </a>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-6" role="alert">
                <span data-feather="check-circle" class="rui-icon rui-icon-stroke-1_5 me-2"></span>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-6" role="alert">
                <span data-feather="alert-circle" class="rui-icon rui-icon-stroke-1_5 me-2"></span>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mx-6" role="alert">
                <span data-feather="alert-triangle" class="rui-icon rui-icon-stroke-1_5 me-2"></span>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <table id="postTable" class="rui-datatable table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Tags</th>
                    <th scope="col">Status</th>
                    <th scope="col">Author</th>
                    <th scope="col">Published</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    @push('scripts')
        <script>
            $(function() {
                const table = $('#postTable').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('posts.data') }}',
                        type: 'GET',
                    },
                    columns: [{
                            data: 'serial',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'title'
                        },
                        {
                            data: 'category'
                        },
                        {
                            data: 'tags',
                            orderable: false
                        },
                        {
                            data: 'status'
                        },
                        {
                            data: 'author'
                        },
                        {
                            data: 'published_at'
                        },
                        {
                            data: 'action',
                            orderable: false,
                            searchable: false
                        },
                    ],
                    order: [
                        [6, 'desc']
                    ],
                    pageLength: 10,
                    drawCallback: function() {
                        feather.replace();
                    }
                });

                $('#postTable').on('click', '.btn-delete-post', function() {
                    const id = $(this).data('id');
                    if (!confirm('Are you sure you want to delete this post?')) return;

                    $.ajax({
                        url: '/posts/' + id,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            if (res.success) {
                                table.ajax.reload(null, false);
                                showAlert('success', res.message || 'Post deleted successfully.');
                            }
                        },
                        error: function(xhr) {
                            const msg = xhr.responseJSON?.message ?? 'Something went wrong. Please try again.';
                            showAlert('danger', msg);
                        }
                    });
                });

                function showAlert(type, message) {
                    const icon = type === 'success' ? 'check-circle' : 'alert-circle';
                    const alert = `
                        <div class="alert alert-${type} alert-dismissible fade show mx-6 mt-2 ajax-alert" role="alert">
                            <span data-feather="${icon}" class="rui-icon rui-icon-stroke-1_5 me-2"></span>
                            ${message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>`;
                    $('.ajax-alert').remove();
                    $('#postTable').before(alert);
                    feather.replace();
                    setTimeout(() => $('.ajax-alert').alert('close'), 4000);
                }
            });
        </script>
    @endpush
</x-layout.app>
