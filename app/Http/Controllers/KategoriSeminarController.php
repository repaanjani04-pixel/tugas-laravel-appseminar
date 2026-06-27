<?php
namespace App\Http\Controllers;

use App\Models\KategoriSeminar;
use Illuminate\Http\Request;

class KategoriSeminarController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriSeminar::query();
        if ($request->search) {
            $query->where('nama_kategori', 'like', '%'.$request->search.'%');
        }
        $kategoris = $query->paginate(10);
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|min:5',
            'deskripsi'     => 'nullable',
        ]);
        KategoriSeminar::create($request->all());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(KategoriSeminar $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriSeminar $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|min:5',
        ]);
        $kategori->update($request->all());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(KategoriSeminar $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}