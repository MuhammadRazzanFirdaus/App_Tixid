@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if(Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        @if(Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mt-3">
            <h4 class="mb-0">Data Pengguna (Admin & Staff)</h4>
            <div class="d-flex justify-content-end align-items-center mt-3">
                <a href="{{ route('admin.users.export') }}" class="btn btn-secondary me-2">Export Excel</a>
                <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Data</a>
            </div>
        </div>

        <table class="table table-bordered mt-3" id="userTable">
            <thead class="text-center">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#userTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'roleBadge', name: 'role', orderable: true, searchable: true },
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endpush
