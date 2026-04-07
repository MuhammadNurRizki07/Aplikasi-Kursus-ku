<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Peserta;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{


    public function index()
    {
        $totalPeserta = Peserta::count();
        $totalJurusan = Jurusan::count();
        $aktifPendaftaran = Pendaftaran::where('status', 'Aktif')->count();
        $selesaiPendaftaran = Pendaftaran::where('status', 'Selesai')->count();
        $batalPendaftaran = Pendaftaran::where('status', 'Batal')->count();
        $pesertaTerbaru = Peserta::with('jurusan')->latest()->take(5)->get();

        // Weekly chart data starting from Monday
        $now = Carbon::now(config('app.timezone'));
        $startOfWeek = $now->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $now->copy()->endOfWeek(Carbon::SUNDAY);

        $weeklyData = Pendaftaran::select(
            DB::raw('DATE(tanggal_daftar) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('tanggal_daftar', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->groupBy('date')
            ->get()
            ->pluck('total', 'date');

        $labels = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $chartData = [];


        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i)->toDateString();
            $chartData[] = $weeklyData[$date] ?? 0;
        }

        $todayIndex = Carbon::now(config('app.timezone'))->dayOfWeek;
        // Adjust for Monday start (Carbon dayOfWeek is 0=Sun, 1=Mon, ..., 6=Sat)
        // Chart labels are Monday-Sunday (0-6)
        $todayIndex = ($todayIndex === 0) ? 6 : $todayIndex - 1;

        return view('dashboard.index', compact(
            'totalPeserta',
            'totalJurusan',
            'aktifPendaftaran',
            'selesaiPendaftaran',
            'batalPendaftaran',
            'pesertaTerbaru',
            'labels',
            'chartData',
            'todayIndex'
        ));
    }



}

