@extends('layouts.dashboard')

@section('title', 'Halaman Kelola User')
@section('header_title', 'Admin Dashboard')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola User</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    + Tambah User
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_users">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const editBaseUrl = "{{ url('/admin/users') }}";

        const table = $('#tb_users').DataTable({
            ajax: {
                url: "{{ route('list-users') }}",
                dataSrc: 'data',
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                error: function () {
                    toastr.error('Gagal memuat data user melalui API Token.');
                }
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                {
                    data: 'phone',
                    defaultContent: '-'
                },
                {
                    data: 'address',
                    defaultContent: '-'
                },
                {
                    data: 'role',
                    render: function (data) {
                        if (data === 'admin') {
                            return '<span class="badge badge-status-hits">Admin</span>';
                        }
                        return '<span class="badge badge-status-tayang">User</span>';
                    }
                },
                {
                    data: null,
                    render: function (data, type, row) {
                        return `
                            <a href="${editBaseUrl}/${row.id}/edit" class="btn btn-sm btn-warning me-1">Edit</a>
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Hapus</button>
                        `;
                    }
                }
            ],
            initComplete: function (settings, json) {
                if (json && json.message) {
                    toastr.success(json.message);
                }
            }
        });

        $(document).on('click', '.btn-delete', function () {
            const id = $(this).data('id');
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                $.ajax({
                    url: "{{ url('/api/users') }}/" + id,
                    type: "DELETE",
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function (res) {
                        toastr.success(res.message || 'User berhasil dihapus.');
                        table.ajax.reload();
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Gagal menghapus user.';
                        toastr.error(msg);
                    }
                });
            }
        });
    });
</script>
@endpush
