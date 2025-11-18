<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{
    public function index()
    {
        // Ambil user dengan role staff dan admin
        $users = User::whereIn('role', ['staff', 'admin'])->get();

        // Kirim ke view
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        // (Request $request) : class yang digunakan untuk mengambil value request, form get/post
        //validasi
        $request->validate([
            //'name_input' => 'validasi'
            //required : wajib di isi, min : minimal 3 character
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            //email:dns -> memastikan email valid, @gmail, dll
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ], [
            //custom tulisan error
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data yang valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
            //'name_input.validasi' => 'pesan'
        ]);

        // proses kirim data
        // create() : membuat data baru
        // 'column' => $request->name_input
        $createUser = User::create([
            // . concat
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            // Hash : enskripsi data agar yang tersimpan di db karakter acak, untuk menghindari kebocoran data password
            'password' => Hash::make($request->password),
            // role diisi langsung dengnan user, agar tidak mengakses admin/staff
            'role' => 'user'
        ]);

        //menentukan perpindahan halaman

        if ($createUser) {
            // redirect() : memindahkan halaman, route() : memanggil name route, with() : mengirimkan session data, biasanya untuk notifikasi
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun! silakan login');
        } else {
            return redirect()->back()->with('error', 'Gagal silakan coba lagi');
        }
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3',
            'email'    => 'required|email:dns|unique:users,email',
            'password' => 'nullable|min:8'
        ], [
            'name.required'     => 'Nama lengkap harus diisi',
            'name.min'          => 'Nama lengkap minimal 3 karakter',
            'email.required'    => 'Email harus diisi',
            'email.email'       => 'Format email tidak valid',
            'email.unique'      => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min'      => 'Password minimal 6 karakter',
        ]);

        $createData = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'staff'
        ]);


        if ($createData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil menambahkan staff!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);
        //Mengambil data yang akan dicek kecocokan nya : email-pw, username-pw
        $data = $request->only(['email', 'password']);
        //Auth -> Class Authentication pada laravel yang menyimpan data session yang berhubungan dengan pengguna
        //Attemp -> Melakukan pengecekan data, jika sesuai maka data pengguna disimpan pada session auth
        if (Auth::attempt($data)) {
            //kalau admin masuk ke dashboard selain itu ke home
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil dilakukan!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.promos.index')->with('login', 'Berhasil Login!');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal Login! coba lagi');
        }
    }

    public function logout()
    {
        //menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silakan login kembali untuk akses lengkap');
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id,
        ], [
            'name.required'  => 'Nama lengkap harus diisi',
            'name.min'       => 'Nama lengkap minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email'    => 'Format email tidak valid',
            'email.unique'   => 'Email sudah terdaftar',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        if ($user) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data staff!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silakan coba lagi');
        }
    }

    public function destroy($id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus staff!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! silakan coba lagi');
        }
    }

    public function exportExcel()
    {
        $file_name = 'users.xlsx';
        return Excel::download(new UserExport, $file_name);
    }

    public function trash()
    {
        //onlytrashed cma ngambil data dari table yang udah deleted atnya keisi
        $users = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('users'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!');
    }

    public function datatables()
    {
        $data = User::whereIn('role', ['admin', 'staff'])->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('roleBadge', function ($row) {
                if ($row->role == 'admin') {
                    return '<span class="badge bg-primary">admin</span>';
                } elseif ($row->role == 'staff') {
                    return '<span class="badge bg-success">staff</span>';
                } else {
                    return '<span class="badge bg-secondary">' . $row->role . '</span>';
                }
            })
            ->addColumn('buttons', function ($row) {
                $edit = '<a href="' . route('admin.users.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">Edit</a>';
                $delete = '
                <form action="' . route('admin.users.delete', $row->id) . '" method="POST" style="display:inline-block;" onsubmit="return confirm(\'Yakin mau hapus data ini?\')">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>';
                return $edit . $delete;
            })
            ->rawColumns(['roleBadge', 'buttons'])
            ->make(true);
    }
}
