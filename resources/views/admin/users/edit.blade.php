@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto mt-3">
        <nav class="p-2 mb-4 shadow-sm rounded border bg-light">
            <a href="#" style="color: grey;">Pengguna / </a>
            <a href="#" style="color: grey;">Data / </a>
            <a href="#" style="color: grey;">Edit</a>
        </nav>
        <div class="p-4 shadow rounded bg-white">
            @if (Session::get('error'))
                <div class="alert alert-danger">{{ Session::get('error') }}</div>
            @endif
            <h5 class="text-center mb-4 fw-bold">Ubah Data Staff</h5>
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                        class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                        class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">UBAH</button>
                </div>
            </form>
        </div>
    </div>
@endsection
