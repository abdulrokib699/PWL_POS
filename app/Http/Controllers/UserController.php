<?php

namespace App\Http\Controllers;

use App\Models\LevelModel;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $breadcrumb = (object) ['title' => 'Daftar User', 'list' => ['Home', 'User']];
        $page = (object) ['title' => 'Daftar user yang terdaftar dalam sistem'];
        $activeMenu = 'user';
        $levels = LevelModel::all();

        return view('user.index', compact('breadcrumb', 'page', 'activeMenu', 'levels'));
    }

    public function list(Request $request)
    {
        $users = UserModel::select('user_id', 'username', 'nama', 'level_id')
                    ->with('level');

        if ($request->level_id) {
            $users->where('level_id', $request->level_id);
        }

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('aksi', function ($user) {
                $btn = '<a href="'.url('/user/'.$user->user_id).'" class="btn btn-info btn-sm">Detail</a> ';
                $btn .= '<a href="'.url('/user/'.$user->user_id.'/edit').'" class="btn btn-warning btn-sm">Edit</a> ';
                $btn .= '<form class="d-inline" method="POST" action="'.url('/user/'.$user->user_id).'">'
                        . csrf_field() . method_field('DELETE')
                        . '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus?\')">Hapus</button></form>';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function create()
    {
        $breadcrumb = (object) ['title' => 'Tambah User', 'list' => ['Home', 'User', 'Tambah']];
        $page = (object) ['title' => 'Tambah user baru'];
        $activeMenu = 'user';
        $levels = LevelModel::all();
        return view('user.create', compact('breadcrumb', 'page', 'activeMenu', 'levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|unique:m_user,username',
            'nama'     => 'required|string|max:100',
            'password' => 'required|min:5',
            'level_id' => 'required|integer',
        ]);

        UserModel::create([
            'username' => $request->username,
            'nama'     => $request->nama,
            'password' => Hash::make($request->password),
            'level_id' => $request->level_id,
        ]);

        return redirect('/user')->with('success', 'Data user berhasil disimpan');
    }

    public function show($id)
    {
        $user = UserModel::with('level')->find($id);
        if (!$user) {
            return redirect('/user')->with('error', 'Data tidak ditemukan');
        }
        $breadcrumb = (object) ['title' => 'Detail User', 'list' => ['Home', 'User', 'Detail']];
        $page = (object) ['title' => 'Detail user'];
        $activeMenu = 'user';
        return view('user.show', compact('breadcrumb', 'page', 'activeMenu', 'user'));
    }

    public function edit($id)
    {
        $user = UserModel::find($id);
        if (!$user) {
            return redirect('/user')->with('error', 'Data tidak ditemukan');
        }
        $breadcrumb = (object) ['title' => 'Edit User', 'list' => ['Home', 'User', 'Edit']];
        $page = (object) ['title' => 'Edit user'];
        $activeMenu = 'user';
        $levels = LevelModel::all();
        return view('user.edit', compact('breadcrumb', 'page', 'activeMenu', 'user', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $user = UserModel::find($id);
        if (!$user) {
            return redirect('/user')->with('error', 'Data tidak ditemukan');
        }
        $request->validate([
            'username' => 'required|string|min:3|unique:m_user,username,'.$id.',user_id',
            'nama'     => 'required|string|max:100',
            'password' => 'nullable|min:5',
            'level_id' => 'required|integer',
        ]);
        $user->username = $request->username;
        $user->nama     = $request->nama;
        $user->level_id = $request->level_id;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return redirect('/user')->with('success', 'Data user berhasil diubah');
    }

    public function destroy($id)
    {
        $user = UserModel::find($id);
        if ($user) {
            $user->delete();
            return redirect('/user')->with('success', 'Data user berhasil dihapus');
        }
        return redirect('/user')->with('error', 'Data tidak ditemukan');
    }
}