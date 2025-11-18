@extends('templates.app')

@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data SAMPAH : Film</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movies as $key => $movie)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage') . '/' . $movie->poster }}" alt="{{ $movie->title }}" style="width: 100px;">
                    </td>
                    <td>{{ $movie->title }}</td>
                    <td>
                        @if ($movie->activated == 1)
                            <div class="badge badge-success">Aktif</div>
                        @else
                            <div class="badge badge-danger">Non-Aktif</div>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.movies.restore', $movie->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.movies.delete_permanent', $movie->id) }}" method="POST"
                            class="ms-2">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus Selamanya</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
