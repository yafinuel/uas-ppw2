<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index() {
        $male = Pegawai::where('gender', 'male')->count();
        $female = Pegawai::where('gender', 'female')->count();

        $pekerjaanStats = DB::table((new Pegawai)->getTable().' as pg')
            ->join((new Pekerjaan)->getTable().' as p', 'pg.pekerjaan_id', 'p.id')
            ->select('p.nama', DB::raw('count(*) as total'))
            ->groupBy('p.id', 'p.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $pekerjaanLabels = $pekerjaanStats->pluck('nama')->toArray();
        $pekerjaanData = $pekerjaanStats->pluck('total')->toArray();

        return view('index', [
            'genderLabels' => ['Male', 'Female'],
            'genderData' => [$male, $female],
            'pekerjaanLabels' => $pekerjaanLabels,
            'pekerjaanData' => $pekerjaanData,
        ]);
    }
}
