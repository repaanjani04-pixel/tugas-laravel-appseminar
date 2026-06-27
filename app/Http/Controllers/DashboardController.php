<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSeminar      = Seminar::count();
        $totalPeserta      = Peserta::count();
        $totalPendaftaran  = \DB::table('pendaftarans')->count();

        return view('dashboard', compact('totalSeminar', 'totalPeserta', 'totalPendaftaran'));
    }
}
