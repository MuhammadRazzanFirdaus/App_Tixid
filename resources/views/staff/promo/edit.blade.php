@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{Session::get('failed')}}</div>
        @endif
        <form action="{{ route('staff.promos.update', $promos->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text" name="promo_code" id="promo_code"
                    class="form-control @error('promo_code') is-invalid @enderror"
                    value="{{ $promos['promo_code'] }}">
                @error('promo_code')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Tipe Promo</label>
                <select class="form-select @error('type') is-invalid @enderror" name="type" id="type">
                    <option disabled {{ $promos->type == null ? 'selected' : '' }}>Pilih</option>
                    <option value="percent" {{ $promos->type == 'percent' ? 'selected' : '' }}>%</option>
                    <option value="rupiah" {{ $promos->type == 'rupiah' ? 'selected' : '' }}>Rupiah</option>
                </select>
                @error('type')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="discount" class="form-label">Jumlah Potongan</label>
                <input type="text" name="discount" id="discount"
                    class="form-control @error('discount') is-invalid @enderror"
                    value="{{ $promos['discount'] }}">
                @error('discount')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
