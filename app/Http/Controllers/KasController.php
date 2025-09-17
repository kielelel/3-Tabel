<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function index()
    {
        $kas = Kas::with('siswa')->latest()->get();
        return view('kas.index', compact('kas'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        return view('kas.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1000',
        ]);
        Kas::create($request->all());
        return redirect()->route('kas.index')->with('success', 'Kas berhasil ditambahkan.');
    }

    // Rekap Harian
    public function rekapHarian()
    {
        $rekap = Kas::selectRaw('date(tanggal) as hari, sum(jumlah) as total')
            ->groupBy('hari')->get();
        return view('rekap.harian', compact('rekap'));
    }

    // Rekap Mingguan
    public function rekapMingguan()
    {
        $rekap = Kas::selectRaw("strftime('%W', tanggal) as minggu, sum(jumlah) as total")
            ->groupBy('minggu')->get();
        return view('rekap.mingguan', compact('rekap'));
    }

    // Rekap Bulanan
    public function rekapBulanan()
    {
        $rekap = Kas::selectRaw("strftime('%m-%Y', tanggal) as bulan, sum(jumlah) as total")
            ->groupBy('bulan')->get();
        return view('rekap.bulanan', compact('rekap'));
    }
}
