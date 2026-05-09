<?php

namespace App\Http\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\SupplierModel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BarangController extends Controller
{
    public function index()
    {
        $breadcrumb = (object) ['title' => 'Daftar Barang', 'list' => ['Home', 'Barang']];
        $page = (object) ['title' => 'Daftar barang yang terdaftar'];
        $activeMenu = 'barang';
        return view('barang.index', compact('breadcrumb', 'page', 'activeMenu'));
    }

    public function list(Request $request)
    {
        $barangs = BarangModel::select('barang_id', 'barang_kode', 'barang_nama', 'harga_beli', 'harga_jual', 'kategori_id', 'supplier_id')
                    ->with('kategori', 'supplier');
        return DataTables::of($barangs)
            ->addIndexColumn()
            ->addColumn('kategori_nama', function($barang) {
                return $barang->kategori->kategori_nama ?? '-';
            })
            ->addColumn('supplier_nama', function($barang) {
                return $barang->supplier->supplier_nama ?? '-';
            })
            ->addColumn('aksi', function ($barang) {
                $btn = '<a href="'.url('/barang/'.$barang->barang_id).'" class="btn btn-info btn-sm">Detail</a> ';
                $btn .= '<a href="'.url('/barang/'.$barang->barang_id.'/edit').'" class="btn btn-warning btn-sm">Edit</a> ';
                $btn .= '<form class="d-inline" method="POST" action="'.url('/barang/'.$barang->barang_id).'">'
                        . csrf_field() . method_field('DELETE')
                        . '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin hapus?\')">Hapus</button></form>';
                return $btn;
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function create()
    {
        $breadcrumb = (object) ['title' => 'Tambah Barang', 'list' => ['Home', 'Barang', 'Tambah']];
        $page = (object) ['title' => 'Tambah barang baru'];
        $activeMenu = 'barang';
        $kategoris = KategoriModel::all();
        $suppliers = SupplierModel::all();
        return view('barang.create', compact('breadcrumb', 'page', 'activeMenu', 'kategoris', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_kode' => 'required|string|min:3|unique:m_barang,barang_kode',
            'barang_nama' => 'required|string|max:100',
            'harga_beli'  => 'required|integer',
            'harga_jual'  => 'required|integer',
            'kategori_id' => 'required|integer',
            'supplier_id' => 'required|integer',
        ]);
        BarangModel::create($request->all());
        return redirect('/barang')->with('success', 'Data barang berhasil disimpan');
    }

    public function show($id)
    {
        $barang = BarangModel::with('kategori', 'supplier')->find($id);
        if (!$barang) return redirect('/barang')->with('error', 'Data tidak ditemukan');
        $breadcrumb = (object) ['title' => 'Detail Barang', 'list' => ['Home', 'Barang', 'Detail']];
        $page = (object) ['title' => 'Detail barang'];
        $activeMenu = 'barang';
        return view('barang.show', compact('breadcrumb', 'page', 'activeMenu', 'barang'));
    }

    public function edit($id)
    {
        $barang = BarangModel::find($id);
        if (!$barang) return redirect('/barang')->with('error', 'Data tidak ditemukan');
        $breadcrumb = (object) ['title' => 'Edit Barang', 'list' => ['Home', 'Barang', 'Edit']];
        $page = (object) ['title' => 'Edit barang'];
        $activeMenu = 'barang';
        $kategoris = KategoriModel::all();
        $suppliers = SupplierModel::all();
        return view('barang.edit', compact('breadcrumb', 'page', 'activeMenu', 'barang', 'kategoris', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $barang = BarangModel::find($id);
        if (!$barang) return redirect('/barang')->with('error', 'Data tidak ditemukan');
        $request->validate([
            'barang_kode' => 'required|string|min:3|unique:m_barang,barang_kode,'.$id.',barang_id',
            'barang_nama' => 'required|string|max:100',
            'harga_beli'  => 'required|integer',
            'harga_jual'  => 'required|integer',
            'kategori_id' => 'required|integer',
            'supplier_id' => 'required|integer',
        ]);
        $barang->update($request->all());
        return redirect('/barang')->with('success', 'Data barang berhasil diubah');
    }

    public function destroy($id)
    {
        $barang = BarangModel::find($id);
        if ($barang) {
            $barang->delete();
            return redirect('/barang')->with('success', 'Data barang berhasil dihapus');
        }
        return redirect('/barang')->with('error', 'Data tidak ditemukan');
    }
}