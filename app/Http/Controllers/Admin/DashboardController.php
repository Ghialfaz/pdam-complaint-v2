<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();

        $pending = Pengaduan::where('status', 'menunggu')->count();

        $proses = Pengaduan::where('status', 'diproses')->count();

        $selesai = Pengaduan::where('status', 'selesai')->count();

        $latest = Pengaduan::with([
            'user',
            'kategori'
        ])
        ->latest()
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'total',
            'pending',
            'proses',
            'selesai',
            'latest'
        ));
    }
}