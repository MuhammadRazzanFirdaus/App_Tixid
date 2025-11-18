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
            <div class="alert alert-danger">{{Session::get('error')}}</div>
        @endif
        <h5 class="text-center mb-3">Buat Data Staff</h5>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="name" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')
                <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input name="email" id="email" class="form-control @error ('email') is-invalid @enderror" value="{{ old ('email') }}">
                @error('email')
                <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label"> Password</label>
                <input type="password" name="password" class="form-control @error ('password') is-invalid @enderror" value="{{ old ('password') }}">
                @error('password')
                <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary w-100">Kirim Data</button>
        </form>
    </div>
</div>

@endsection
