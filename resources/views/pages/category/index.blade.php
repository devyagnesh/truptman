<x-layout.app title="Category">
    <div class="table-responsive-md">
        <div class="d-flex justify-content-between align-items-center my-6 px-6">
            <h5 class="mb-0">Categories</h5>
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                <span data-feather="plus" class="rui-icon rui-icon-stroke-1_5"></span>
                Add Category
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

        <table id="categoryTable" class="rui-datatable table">
            <thead>
                <tr>
                    <th scope="col">
                        #
                        <span data-feather="chevron-down" class="rui-icon rui-icon-stroke-1_5"></span>
                    </th>
                    <th scope="col">
                        Name
                        <span data-feather="chevron-down" class="rui-icon rui-icon-stroke-1_5"></span>
                    </th>
                    <th scope="col">
                        Slug
                        <span data-feather="chevron-down" class="rui-icon rui-icon-stroke-1_5"></span>
                    </th>
                    <th scope="col">
                        Action
                        <span data-feather="chevron-down" class="rui-icon rui-icon-stroke-1_5"></span>
                    </th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    @push('scripts')
        <script>
            $(function() {

                const table = $('#categoryTable').DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('categories.data') }}',
                        type: 'GET',
                    },
                    columns: [{
                            data: 'serial',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name'
                        },
                        {
                            data: 'slug',
                            orderable: false
                        },
                        {
                            data: 'action',
                            orderable: false,
                            searchable: false
                        },
                    ],
                    order: [
                        [1, 'asc']
                    ],
                    pageLength: 10,
                    drawCallback: function() {
                        feather.replace();
                    }
                });

                $('#categoryTable').on('click', '.btn-delete', function() {
                    const id = $(this).data('id');
                    if (!confirm('Are you sure you want to delete this category?')) return;

                    $.ajax({
                        url: '/categories/' + id,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            if (res.success) {
                                table.ajax.reload(null, false);
                                showAlert('success', 'Category deleted successfully.');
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
                    $('#categoryTable').before(alert);
                    feather.replace();
                    setTimeout(() => $('.ajax-alert').alert('close'), 4000);
                }

            });
        </script>
    @endpush
</x-layout.app>
