@extends('templates.app')

@section('content')
    @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    <div class="container my-5 card">
        <div class="card-body text-center">
            @if (count($schedules) > 0)
                {{-- karena data schedule diambil dengan get() dan data lebih dari satu maka untuk mengambil data cinema nya ambil dari 1 data aja index 0 --}}
                <div class="text-start">
                    <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
                </div>
                <hr>

                @foreach ($schedules as $schedule)
                    <div class="my-2 text-start">
                        <div class="d-flex">
                            <div style="width: 150px; height: 200px;">
                                <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt=""
                                    class="w-100" width="150px" height="200px">
                            </div>
                            <div class="ms-5 mt-4">
                                <h5>{{ $schedule['movie']['title'] }}</h5>
                                <table>
                                    <tr>
                                        <td><b class="text-secondary">Genre</b></td>
                                        <td class="px-3"></td>
                                        <td>{{ $schedule['movie']['genre'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Durasi</b></td>
                                        <td class="px-3"></td>
                                        <td>{{ $schedule['movie']['duration'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Sutradara</b></td>
                                        <td class="px-3"></td>
                                        <td>{{ $schedule['movie']['director'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Rating Usia</b></td>
                                        <td class="px-3"></td>
                                        <td><span class="badge bg-success">{{ $schedule['movie']['age_rating'] }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="w-100 my-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                                </div>
                            </div>
                            <div class="d-flex gap-3 ps-3 my-2">
                                @foreach ($schedule['hours'] as $index => $hours)
                                    <div class="btn btn-outline-secondary" style="cursor: pointer"
                                        onclick="selectedHours('{{ $schedule->id }}', '{{ $index }}', this)">
                                        {{ $hours }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr>
                @endforeach
            @else
                <div class="text-center">
                    <div class="display-1 text-secondary mb-3">🎬</div>
                    <h5 class="fw-semibold text-muted">Belum ada film yang tayang di bioskop ini</h5>
                </div>
            @endif
        </div>
    </div>

    {{-- tombol BELI TIKET hanya muncul jika ada film --}}
    @if (count($schedules) > 0)
        <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
            <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
        </div>
    @endif
@endsection

@push('script')
    <script>
        let elementBefore = null;

        function selectedHours(scheduleID, hourID, el) {
            if (elementBefore) {
                elementBefore.style.background = "";
                elementBefore.style.color = "";
                elementBefore.style.borderColor = "";
            }
            el.style.background = "#112646";
            el.style.color = "white";
            el.style.borderColor = "#112646";
            elementBefore = el;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTicket = document.querySelector("#btnTicket");

            wrapBtn.classList.remove("bg-light");
            wrapBtn.style.background = "#112646";

            let url = "{{ route('schedules.show_seats', ['scheduleID' => ':scheduleID', 'hourID' => ':hourID']) }}"
                .replace(':scheduleID', scheduleID)
                .replace(':hourID', hourID);

            btnTicket.href = url;
            btnTicket.style.color = 'white';
        }
    </script>
@endpush
