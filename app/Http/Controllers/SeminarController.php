<?php
namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\KategoriSeminar;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index(Request $request)
    {
        $query = Seminar::with('kategori');

        if ($request->search) {
            $query->where('judul', 'like', '%'.$request->search.'%')
                  ->orWhere('pembicara', 'like', '%'.$request->search.'%');
        }
        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $seminars  = $query->paginate(10);
        $kategoris = KategoriSeminar::all();
        return view('seminar.index', compact('seminars', 'kategoris'));
    }

    public function create()
    {
        $kategoris = KategoriSeminar::all();
        return view('seminar.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'judul'       => 'required|min:5',
            'pembicara'   => 'required',
            'tanggal'     => 'required|date',
            'lokasi'      => 'required',
            'kuota'       => 'required|integer|min:1',
            'poster'      => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request->except('poster');
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Seminar::create($data);
        return redirect()->route('seminar.index')->with('success', 'Seminar berhasil ditambahkan!');
    }

    public function edit(Seminar $seminar)
    {
        $kategoris = KategoriSeminar::all();
        return view('seminar.edit', compact('seminar', 'kategoris'));
    }

    public function update(Request $request, Seminar $seminar)
    {
        $request->validate([
            'kategori_id' => 'required',
            'judul'       => 'required|min:5',
            'pembicara'   => 'required',
            'tanggal'     => 'required|date',
            'lokasi'      => 'required',
            'kuota'       => 'required|integer|min:1',
            'poster'      => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request->except('poster');
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $seminar->update($data);
        return redirect()->route('seminar.index')->with('success', 'Seminar berhasil diupdate!');
    }

    public function destroy(Seminar $seminar)
    {
        $seminar->delete();
        return redirect()->route('seminar.index')->with('success', 'Seminar berhasil dihapus!');
    }
}