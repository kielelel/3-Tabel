<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kas;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index()
    {
        $rekapHarian = Kas::whereDate('tanggal', Carbon::today())->sum('jumlah');
        $rekapMingguan = Kas::whereBetween('tanggal', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->sum('jumlah');
        $rekapBulanan = Kas::whereMonth('tanggal', Carbon::now()->month)
                           ->whereYear('tanggal', Carbon::now()->year)
                           ->sum('jumlah');

        return view('rekap.index', compact('rekapHarian', 'rekapMingguan', 'rekapBulanan'));
    }
}
