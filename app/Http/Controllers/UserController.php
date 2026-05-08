<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\LevelModel;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = UserModel::all();
        return view('user', ['users' => $users]);
    }

    public function show(int $id)
    {
        $user = UserModel::findOrFail($id);
        return view('user_detail', ['user' => $user]);
    }

    public function aggregate()
    {
        $count = UserModel::count();
        $maxId = UserModel::max('user_id');
        $sumLevel = UserModel::sum('level_id');
        return "Jumlah user: $count, Max ID: $maxId, Total level_id: $sumLevel";
    }

    public function firstOrCreateExample()
    {
        $user = UserModel::firstOrCreate(
            ['username' => 'manager'],
            ['level_id' => 2, 'nama' => 'Manager Baru', 'password' => Hash::make('123')]
        );
        return "User ditemukan/dibuat dengan ID: " . $user->user_id;
    }

    public function firstOrNewExample()
    {
        $user = UserModel::firstOrNew(
            ['username' => 'staff'],
            ['level_id' => 3, 'nama' => 'Staf Baru', 'password' => Hash::make('123')]
        );
        $user->save();
        return "User ID: " . $user->user_id . " (disimpan: " . ($user->wasRecentlyCreated ? 'baru' : 'lama') . ")";
    }

    public function attributeChanges()
    {
        $user = UserModel::find(1);
        $user->nama = 'Nama Baru';
        
        $dirty = $user->isDirty();
        $dirtyNama = $user->isDirty('nama');
        $cleanUsername = $user->isClean('username');
        
        $user->save();
        $wasChanged = $user->wasChanged();
        $wasChangedNama = $user->wasChanged('nama');
        
        return "isDirty: {$dirty}, isDirty('nama'): {$dirtyNama}, isClean('username'): {$cleanUsername}, wasChanged: {$wasChanged}";
    }

    public function tambah()
    {
        return view('user_tambah');
    }

    public function tambah_simpan(Request $request)
    {
        UserModel::create([
            'level_id' => $request->level_id,
            'username' => $request->username,
            'nama' => $request->nama,
            'password' => Hash::make($request->password),
        ]);
        return redirect('/user');
    }

    public function ubah(int $id)
    {
        $user = UserModel::findOrFail($id);
        return view('user_ubah', ['user' => $user]);
    }

    public function ubah_simpan(int $id, Request $request)
    {
        $user = UserModel::findOrFail($id);
        $user->level_id = $request->level_id;
        $user->username = $request->username;
        $user->nama = $request->nama;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return redirect('/user');
    }

    public function hapus(int $id)
    {
        $user = UserModel::findOrFail($id);
        $user->delete();
        return redirect('/user');
    }
}