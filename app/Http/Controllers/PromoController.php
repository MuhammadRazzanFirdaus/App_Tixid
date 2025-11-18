<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\PromoExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;


class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi dasar
        $request->validate([
            'promo_code' => 'required',
            'type' => 'required|in:percent,rupiah',
            'discount' => 'required|numeric',
        ], [
            'promo_code.required' => 'Kode Promo harus diisi',
            'type.required' => 'Harus memilih tipe kode',
            'type.in' => 'Tipe promo harus dipilih',
            'discount.required' => 'Jumlah potongan harus diisi',
            'discount.numeric' => 'Jumlah potongan harus berupa angka',
        ]);

        // cek kondisi sesuai type
        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Potongan persen maksimal 100%.'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 1000) {
            return back()->withErrors(['discount' => 'Potongan rupiah minimal Rp1.000.'])->withInput();
        }

        // simpan data kalau lolos
        $createPromo = Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount
        ]);

        if ($createPromo) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil menambahkan data! ');
        } else {
            return redirect()->back()->with('failed', 'Gagal menambah promo! silakan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promos = Promo::find($id);
        return view('staff.promo.edit', compact('promos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'promo_code' => 'required',
            'type' => 'required|in:percent,rupiah',
            'discount' => 'required|numeric',
        ], [
            'promo_code.required' => 'Kode Promo harus diisi',
            'type.required' => 'Harus memilih tipe kode',
            'type.in' => 'Tipe promo harus dipilih',
            'discount.required' => 'Jumlah potongan harus diisi',
            'discount.numeric' => 'Jumlah potongan harus berupa angka',
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return back()->withErrors(['discount' => 'Potongan persen maksimal 100%.'])->withInput();
        }

        if ($request->type === 'rupiah' && $request->discount < 1000) {
            return back()->withErrors(['discount' => 'Potongan rupiah minimal Rp1.000.'])->withInput();
        }

        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount
        ]);

        if ($updateData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengubah data promo!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deletePromo = Promo::where('id', $id)->delete();
        if ($deletePromo) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silakan coba lagi');
        }
    }

    public function exportExcel()
    {
        $file_name = 'promo_list.xlsx';
        return Excel::download(new PromoExport, $file_name);
    }

    public function trash()
    {
        //onlytrashed cma ngambil data dari table yang udah deleted atnya keisi
        $promos = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promos'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!');
    }

    public function dataForDataTables()
    {
        $promos = Promo::select(['id', 'promo_code', 'type', 'discount']);

        return DataTables::of($promos)
            ->addIndexColumn()
            ->addColumn('discountColumn', function ($row) {
                if ($row->type === 'percent') {
                    return $row->discount . '%';
                } else {
                    return 'Rp ' . number_format($row->discount, 0, ',', '.');
                }
            })
            ->addColumn('buttons', function ($row) {
                $edit = '<a href="' . route('staff.promos.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">Edit</a>';
                $delete = '<form action="' . route('staff.promos.delete', $row->id) . '" method="POST" style="display:inline-block" onsubmit="return confirm(\'Yakin mau hapus?\')">'
                    . csrf_field() . method_field('DELETE')
                    . '<button type="submit" class="btn btn-sm btn-danger">Hapus</button></form>';
                return $edit . $delete;
            })
            ->rawColumns(['buttons'])
            ->make(true);
    }
}
