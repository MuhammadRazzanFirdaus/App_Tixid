<?php

namespace App\Http\Controllers;


use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function home()
    {
        //format pencarian data : where('column', 'operator', 'value')
        //jika operator ==/= operator bisa TIDAK DITULIS
        //operator yang dgunakan : < kurang dari | > lebih dari | <> tidak sama dengan
        //format mengurutkan data : orderBy('column', 'DESC/ASC')-> DESC z-a/9-0,ASC a-z/0-9
        //fisrt() ngambil satu film terdepan
        //get() ngambil semua
        //tambah limit
        $movies = Movie::where('activated', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        $title = $request->search_movie;
        //OPERATOR LIKE : mencari data yang mirip/mengandung kata tertentu
        // % digunakan untu mengaktifkan LIKE
        //%kata :mencari kata belakang
        //kata% : mencari kata depan
        // %kata% : mencari kata depan, tengah, belakang
        // LIKE adalah perintah atau syntax bawaan dari sql
        if ($title != "") {
            $movies = Movie::where('title', 'LIKE', '%'.$title.'%')->where('activated', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('activated', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        // Request $request mengambil data dari form atau href="?"
        $sortPrice = $request['sort-price'];
        if($sortPrice) {
            //karena mau mengurutkan berdasarkan price yang ada di schedule, maka sorting (orderBy) disimpan di relasi with schedules
            //$q : mewakilkan model schedule
            //'schedules' => function($q) {...} : melakukan filter/menjalankan eloquent didalam relasi
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q) use($sortPrice) {
                $q->orderBy('price', $sortPrice);
            },  'schedules.cinema'])->first();
        } else {
            //mengambil relasi didalam relasi
            //relasi hanya ada di schedule -> schedues.cinema (.)
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
            //first() : karna 1 data di form, diambilnya satu
        }

        $sortAlfabet = $request['sort-alfabet'];
        if($sortAlfabet == 'ASC') {
            //ambil collection, collection : hasil dari get, first, all
            //$movie->schedules mengacu pada data relasi schedules
            // sortBy : mengurutkan collection (ASC), orderBy : mengurutkan query eloquent
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name; //mengurutkan berdasarkan name dari relasi cinema
            })->values();
        } elseif($sortAlfabet == 'DESC') {
            //kalau sortAlfabet bukan ASC berarti DESC gunakan sortByDesc (untuk mengurutkan secara DESC)
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
            //WhereHas('namelerasi') : mengambil data utama hanya jika memiliki relasi ini
            //wherehas('namelerasi', function($q) {...}) : mengambil dara utama hanya jika memiliki relasi ini dan data pada relasinya memiliki kriteria tertentu
            //ambil data movie yang memiliki data schedules dan data schedules bagian cinema_id nya sesuai dengan $searchCinema
            //'cinema_id' yang di maksud disini cinema_id yang dimiliki model schedule, karna $q mewakilkan model schedule
        }

        //list dropdown nya yang murni biar ga keganti
        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            //mimes => jenis file yang boleh di upload
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.required' => 'Poster file harus diisi',
            'poster.mimes' => 'Poster file harus berupa JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis harus diisi minimal 10 karakter'
        ]);
        //ambil file
        $gambar = $request->file('poster');
        //buat nama baru, nama acak untuk membedakan tiap file
        //abc-poster.jpg
        //getClientOriginalExtension() : ambil extensi file
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        //StoreAs() : menyimpan file, format StoreAs('namaFolder', namafile, visibility)
        //hasil StoreAs() berupa alamat file, visibility : public/private
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            //yang disimpan di db lokasi filenya dari StoreAs() -> $path
            'poster' => $path,
            'description' => $request->description,
            'activated' => 1,
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil tambah data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            //mimes => jenis file yang boleh di upload
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sturadara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.mimes' => 'Poster file harus berupa JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis harus diisi minimal 10 karakter'
        ]);

        //data sebelumnya
        $movie = Movie::find($id);
        //kalau ada request file masuk yang baru
        if ($request->file('poster')) {
            //dimasukin ke app/public
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
            //jika ada file lama
            if (file_exists($fileSebelumnya) && is_file($fileSebelumnya)) {
                //duarrr di hapus
                unlink($fileSebelumnya);
            }
            //ambil file
            $gambar = $request->file('poster');
            //buat nama baru, nama acak untuk membedakan tiap fil
            //abc-poster.jpg
            //getClientOriginalExtension() : ambil extensi file
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            //StoreAs() : menyimpan file, format StoreAs('namaFolder', namafile, visibility)
            //hasil StoreAs() berupa alamat file, visibility : public/private
            $path = $gambar->storeAs("poster", $namaGambar, "public");
        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            //?? ternary : (if, jika ada ambil) ?? (else, jika gaada ambil yang di else)
            //kalau path ada di file baru, ambil yang ada di data $movie sebelumnya
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'activated' => 1,
        ]);
        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Ubah data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silakan coba lagi');
        }
    }

    public function dataChart()
    {
        $movieActive = Movie::where('activated', 1)->count();
        $movieNonActive = Movie::where('activated', 0)->count();

        $labels = ['Film Aktif', 'Film Non-Aktif'];
        $data = [$movieActive, $movieNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('error', 'Tidak dapat menghapus data Film! Data ini tertaut dengan jadwal tayang');
        }

        $deleteData = Movie::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }



    public function deactivate($id)
    {
        $movie = Movie::findOrFail($id);

        // toggle status (kalau 1 jadi 0, kalau 0 jadi 1)
        $movie->activated = $movie->activated == 1 ? 0 : 1;
        $movie->save();

        return redirect()->back()->with('success', 'Status film berhasil diubah!');
    }


    public function exportExcel()
    {
        $fileName = 'data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);
    }


    public function trash()
    {
        //onlytrashed cma ngambil data dari table yang udah deleted atnya keisi
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);

        // baru bener-bener hapus file
        $filePath = storage_path("app/public/" . $movie->poster);
        if (file_exists($filePath) && is_file($filePath)) {
            unlink($filePath);
        }

        $movie->forceDelete();
        return redirect()->back()->with("success", "Berhasil dihapus permanen");
    }

    public function dataForDatatables()
    {
        //siapkan query eloquent dari model movie
        $movies = Movie::query();
        //Datatables::of($movies) : menyiapkan data untuk Datatables, data diambil dari $movies
        //addIndexColumn memberikan nomor 1,2,dst di column table
        //addColumn menambahkan data selain dari table movies, digunakan untuk table movies, untuk button aksi dan data yang perlu di manipulasi
        return DataTables::of($movies)->addIndexColumn()->addColumn('imgPoster', function($data) {
            $urlImage = asset('storage') . "/" . $data['poster'];
            //menambahkan data baru bernama imgPoster dengan hasil tag img yang link nya udah nyambung ke storage. "' untuk konten ke variabel
            return '<img src="' . $urlImage . '" width="200px">';
        })
        ->addColumn('activatedBadge', function($data){
            if($data->activated == 1) {
                //membuat data activatedBadge yang akan mengembalikan badge warna sesuai status
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('buttons', function($data) {
            $btnDetail = '<button onclick=\'showModal(' . json_encode($data) . ')\' class="btn btn-secondary ms-2">Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $data['id']) . '" class="btn btn-primary ms-2">Edit</a>';
            $btnDelete = '<form class"me-2" action="' . route('admin.movies.delete', $data['id']) . '" method="POST">' .
                            csrf_field() .
                            method_field('DELETE') .
                            '<button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if($data->activated == 1) {
                $btnNonAktif = '<form action="' . route('admin.movies.deactivate', $data['id']) . '" method="POST">' .
                                csrf_field() .
                                method_field('PATCH') .
                                '<button type="submit" class="btn btn-warning ms-2">Non-Aktifkan Film</button>
                                </form>';
            } else {
                $btnNonAktif = '<form action="' . route('admin.movies.deactivate', $data['id']) . '" method="POST">' .
                                csrf_field() .
                                method_field('PATCH') .
                                '<button type="submit" class="btn btn-primary  ms-2">Aktifkan Film</button>
                                </form>';
            }
            return '<div class="d-flex justify-content-center">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        //rawColumns([]) : mendaftarkan column yang dibuat di addColumn
        ->rawColumns(['imgPoster', 'activatedBadge', 'buttons'])
        ->make(true);//mengubah query menjadi JDON (format yang bisa dibaca datatables)
    }
}
