g
@extends('templates.app')

@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data SAMPAH : Promo</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promos as $key => $promo)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $promo->promo_code }}</td>
                    <td>
                        @if ($promo->type === 'percent')
                            {{ $promo->discount }}%
                        @elseif ($promo->type === 'rupiah')
                            Rp {{ number_format($promo->discount, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('staff.promos.restore', $promo->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promos.delete_permanent', $promo->id) }}" method="POST" class="ms-2">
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
