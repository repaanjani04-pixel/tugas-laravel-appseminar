<?php
namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('pendaftarans')
            ->join('pesertas', 'pendaftarans.peserta_id', '=', 'pesertas.id')
            ->join('seminars', 'pendaftarans.seminar_id', '=', 'seminars.id')
            ->select('pendaftarans.*', 'pesertas.nama as nama_peserta', 'seminars.judul as judul_seminar');

        $pendaftarans = $query->paginate(10);
        return view('pendaftaran.index', compact('pendaftarans'));
    }

    public function create()
    {
        $pesertas = Peserta::all();
        $seminars = Seminar::all();
        return view('pendaftaran.create', compact('pesertas', 'seminars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peserta_id' => 'required',
            'seminar_id' => 'required',
        ]);
        DB::table('pendaftarans')->insert([
            'peserta_id'    => $request->peserta_id,
            'seminar_id'    => $request->seminar_id,
            'tanggal_daftar'=> now(),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil!');
    }

    public function destroy($id)
    {
        DB::table('pendaftarans')->where('id', $id)->delete();
        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus!');
    }
}