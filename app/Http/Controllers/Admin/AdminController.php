<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pengaduan;
use App\Models\Kategori;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Total number of complaints
        $totalPengaduan = Pengaduan::count();

        // 2. Pending review complaints
        $menungguDitinjau = Pengaduan::where('status', 'menunggu_ditinjau')->count();

        // 3. Completed complaints (status = selesai_ditinjau)
        $selesaiDitinjau = Pengaduan::where('status', 'selesai_ditinjau')->count();

        // 4. Complaints by category (ordered by total count descending)
        $categories = Kategori::leftJoin('pengaduan', 'kategori.id_kategori', '=', 'pengaduan.id_kategori')
            ->select('kategori.nama_kategori', DB::raw('count(pengaduan.id_pengaduan) as total'))
            ->groupBy('kategori.id_kategori', 'kategori.nama_kategori')
            ->orderByDesc('total')
            ->get();

        $categoryNames = $categories->pluck('nama_kategori')->toArray();
        $categoryCounts = $categories->pluck('total')->toArray();

        // 5. Ratings / appreciation data
        $ratingsQuery = DB::table('tanggapan')
            ->whereNotNull('rating')
            ->where('rating', '>', 0);

        $totalApresiasi = $ratingsQuery->count();
        $averageRating = $totalApresiasi > 0 ? $ratingsQuery->avg('rating') : 0.0;

        $ratingCounts = $ratingsQuery->select('rating', DB::raw('count(*) as count'))
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray(); // e.g. [5 => 10, 4 => 3, ...]

        // Ensure 1-5 stars are populated even if count is 0
        $ratingCountsFinal = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingCountsFinal[$i] = $ratingCounts[$i] ?? 0;
        }

        return view('admin2/dashboard', compact(
            'totalPengaduan',
            'menungguDitinjau',
            'selesaiDitinjau',
            'categoryNames',
            'categoryCounts',
            'totalApresiasi',
            'averageRating',
            'ratingCountsFinal'
        ));
    }
}
