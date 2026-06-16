<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;

class PenggunaController extends Controller
{
    public function index()
    {
        $pelaporId = Auth::guard('pelapor')->id();

        // 1. Total complaints by this reporter
        $totalPengaduan = Pengaduan::where('id_pelapor', $pelaporId)->count();

        // 2. Pending complaints by this reporter
        $menungguDitinjau = Pengaduan::where('id_pelapor', $pelaporId)
            ->where('status', 'menunggu_ditinjau')
            ->count();

        // 3. Completed complaints by this reporter
        $selesaiDitinjau = Pengaduan::where('id_pelapor', $pelaporId)
            ->where('status', 'selesai_ditinjau')
            ->count();

        // 4. Latest 5 complaints for a dynamic timeline/table on dashboard
        $recentComplaints = Pengaduan::with(['kategori', 'detail'])
            ->where('id_pelapor', $pelaporId)
            ->orderBy('tgl_pengaduan', 'desc')
            ->limit(5)
            ->get();

        return view('admin2.dashboard_pengguna', compact(
            'totalPengaduan',
            'menungguDitinjau',
            'selesaiDitinjau',
            'recentComplaints'
        ));
    }
}
