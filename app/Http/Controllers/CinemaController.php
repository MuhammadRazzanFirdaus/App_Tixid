<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Exports\CinemaExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //mengambil data dari model
        //all() mengambil semua data di model cinema/table cinemas
        $cinemas = Cinema::all();
        //mengirim data ke blade -> compact('namavariable')
        return view('admin.cinema.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter'
        ]);

        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with(
                'success',
                'Berhasil membuat data!'
            );
        } else {
            return redirect()->back()->with('failed', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //($id) : ngambil data dari {id} routenya
        //find($id) : mencari data cinema yang id nya sesuai dengan isi $id
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'name.min' => 'Nama Bioskop harus diisi minimal 3 karakter',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter'
        ]);
        //kirim data
        //where untuk cari data tertentu
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        //perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema, $id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('failed', 'Tidak dapat menghapus data Bioskop! Data ini tertaut dengan jadwal tayang');
        }

        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silakan coba lagi');
        }
    }

    public function exportExcel()
    {
        $file_name = 'cinemas.xlsx';
        return Excel::download(new CinemaExport, $file_name);
    }

    public function trash()
    {
        //onlytrashed cma ngambil data dari table yang udah deleted atnya keisi
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }

    public function restore($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        $cinemas->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        $cinemas->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!');
    }

    public function dataForDataTables()
    {
        $cinemas = Cinema::query();

        return DataTables::of($cinemas)
            ->addIndexColumn()
            ->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . route('admin.cinemas.edit', $data->id) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '<form action="' . route('admin.cinemas.delete', $data->id) . '" method="POST" style="display:inline-block; margin-left: 5px;">'
                    . csrf_field()
                    . method_field('DELETE')
                    . '<button type="submit" class="btn btn-danger">Hapus</button>'
                    . '</form>';
                return '<div class="d-flex justify-content-center">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['buttons'])
            ->make(true);
    }

    public function listCinema()
    {
        $cinemas = Cinema::all();
        return  view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        $cinema = Cinema::find($cinema_id);
        //whereHas ('namerelasi', function($q) {...} : argument 1 (nama relasi) wajib, argumen 2 (function untuk memfilter pada relasi -> opsional)
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('activated', 1);
        })->get();
        $schedulesExist = $schedules[0]['cinema']['location'] ??
                    '<div class="text-center">
                    <div class="display-1 text-secondary mb-3">🎬</div>
                    <h5 class="fw-semibold text-muted">Belum ada film yang tayang di bioskop ini</h5>
                  </div>';
        if($schedulesExist) {
            return view('schedule.cinema-schedule', compact('schedules'));
        }
    }
}
