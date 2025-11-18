@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4" style="margin-bottom: 10% !important;">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br>
            <b>{{ \Carbon\Carbon::now()->format('d M, Y') }} || {{ $hour }}</b>

            <div class="d-flex justify-content-center">
                <div class="row w-50">
                    <div class="col-4 d-flex">
                        <div class="" style="width: 25px; height: 25px; background: #112646;"></div>
                        <p class="ms-2">Kursi Kosong</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div class="" style="width: 25px; height: 25px; background: #eaeaea;"></div>
                        <p class="ms-2">Kursi Terjual</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div class="" style="width: 25px; height: 25px; background: #3e85ef;"></div>
                        <p class="ms-2">Kursi Dipilih</p>
                    </div>
                </div>
            </div>

            @php
                //looping untuk membuat baris A-H
                $row = range('A', 'H');
                $col = range(1, 18);
            @endphp
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center my-1">
                    {{-- looping buat kursi disatu baris --}}
                    @foreach ($col as $kursi)
                        {{-- jika kursi nomor 7 tambahkan space kosong di satu baris --}}
                        @if ($kursi == 7)
                            <div style="width: 25px;"></div>
                        @endif

                        @php
                            $seat = $baris . "-" . $kursi;
                        @endphp
                        @if (in_array($seat, $seatsFormat))
                        <div style="background: #eaeaea; border-radius: 10px; width: 45px; height: 45px; cursor: pointer;"
                            class="p-2 mx-1 text-dark text-center">
                            <span style="font-size: 12px;">{{ $baris }}-{{ $kursi }}</span>
                        </div>
                        @else
                        {{-- munculkan A1, A2 dst --}}
                        <div style="background: #112646; border-radius: 10px; width: 45px; height: 45px; cursor: pointer;"
                            class="p-2 mx-1 text-white text-center"
                            onclick="selectedSeat('{{ $schedule->price }}', '{{ $baris }}', '{{ $kursi }}', this)">
                            <span style="font-size: 12px;">{{ $baris }}-{{ $kursi }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
        <b class="text-center p-3">LAYAR BIOSKOP</b>
        <div class="row">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1;">
                <p>Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Kursi Dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>
        <div class="pt-2">
            {{-- menyimpan value yang diperlukan untuk aksi ringkasan pemesanan --}}
            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
            {{-- <a href="javascript:void(0)" style="color: black; font-weight: bold; cursor: not-allowed;"
                class="w-100 text-center" id="btnOrder">RINGKASAN PEMESANAN</a> --}}
            <input type="hidden" name="hour" value="{{ $hour }}" id="hour">
            <div style="color: black; font-weight: bold; cursor: not-allowed;" class="w-100 text-center" id="btnOrder">
                RINGKASAN PEMESANAN</div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        //array data kursi yang sudah dipilih
        let seats = [];
        let totalPrice = null;

        function selectedSeat(price, row, col, el) {
            //membuat A1 sesuai row dan col yang dipilih
            let seatItem = row + "-" + col;
            //apakah kursi ini udah ada di array seats
            let indexSeat = seats.indexOf(seatItem);
            //jika ada akan muncul indexnya jika ga ada -1
            if (indexSeat == -1) {
                //kalau ga ada simpen kursi yang dipilih ke array
                seats.push(seatItem);
                //kasih warna biru muda ke element yang dipilih
                el.style.background = '#3e85ef';
            } else {
                //kalau ada di array artinya klik kali ini untuk membatalkan pilihan (klik ke 2 pada kursi)
                seats.splice(indexSeat, 1);
                //kembalikan warna biru tua
                el.style.background = '#112646';
            }

            //menghitung total harga sesuai kursi yang dipilih
            let totalPrice = price * (seats.length); // seats.length : jumlah item array
            totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp. " + totalPrice.toLocaleString('id-ID');
            //memunculkan daftar kursi yang dipilih
            let selectedSeatsEl = document.querySelector("#selectedSeats");
            //seats.join(", ") mengubah array jadi string, dipisahkan dengan tanda tertentu
            selectedSeatsEl.innerText = seats.join(", ");

            //jika seats >= 1 aktifkan orden dan tambah fungsi onclick untuk proses data ticket
            let brnOrder = document.querySelector('#btnOrder');
            if (seats.length > 0) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.onclick = createTicketData;
            } else {
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }
        }

        function createTicketData() {
            // ajax = asynchronus javascript and xml, jika mau akses data ke server melalui JS gunakan method ajax({}). bisa digunakan hanya melalui jquery ($)
            $.ajax({
                //routing untuk akses data
                url: "{{ route('tickets.store') }}",
                //http method
                method: "POST",
                // data yang dikirim diambil pake Request $request
                data: {
                    //csrf token
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour: $("#hour").val()
                },

                success: function(response) {
                    // console.log(response)
                    // jika berhasil menambahkan data arahkan ke halaman ticket order
                    // response : messaga & data
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;
                },

                error: function(message) {
                    console.log(message);
                    alert("Terjadi kesalahan ketika membuat data Tiket!");
                }
            })
        }
    </script>
@endpush
