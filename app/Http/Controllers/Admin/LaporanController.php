<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::all();

        // Default filters
        $filter_type = $request->input('filter_type', 'range');
        $tgl_mulai = $request->input('tgl_mulai');
        $tgl_selesai = $request->input('tgl_selesai');
        $bulan = $request->input('bulan', date('Y-m'));
        $status = $request->input('status', 'all');
        $id_kategori = $request->input('id_kategori', 'all');

        // Query Laporan
        $query = DB::table('pengaduan')
            ->join('pelapor', 'pengaduan.id_pelapor', '=', 'pelapor.id_pelapor')
            ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
            ->join('kategori', 'pengaduan.id_kategori', '=', 'kategori.id_kategori')
            ->leftJoin('detail_pengaduan', 'pengaduan.id_pengaduan', '=', 'detail_pengaduan.id_pengaduan')
            ->select(
                'pengaduan.*',
                'pelapor.nama as nama_pelapor',
                'lokasi.nama_lokasi',
                'kategori.nama_kategori',
                'detail_pengaduan.deskripsi'
            );

        // Apply Date or Month Filter
        if ($filter_type === 'range') {
            if ($tgl_mulai && $tgl_selesai) {
                $query->whereBetween('pengaduan.tgl_pengaduan', [$tgl_mulai, $tgl_selesai]);
            }
        } else {
            if ($bulan) {
                $year = date('Y', strtotime($bulan));
                $month = date('m', strtotime($bulan));
                $query->whereYear('pengaduan.tgl_pengaduan', $year)
                      ->whereMonth('pengaduan.tgl_pengaduan', $month);
            }
        }

        // Apply Status Filter
        if ($status !== 'all') {
            $query->where('pengaduan.status', $status);
        }

        // Apply Kategori Filter
        if ($id_kategori !== 'all') {
            $query->where('pengaduan.id_kategori', $id_kategori);
        }

        // Get results
        $laporan = $query->orderBy('pengaduan.tgl_pengaduan', 'desc')->get();

        // Calculate Stats
        $stats = [
            'total' => $laporan->count(),
            'baru' => $laporan->whereIn('status', ['menunggu_ditinjau'])->count(),
            'proses' => $laporan->whereIn('status', ['proses_ditinjau'])->count(),
            'selesai' => $laporan->where('status', 'selesai_ditinjau')->count(),
        ];

        return view('admin2.laporan.tampil_laporan', compact(
            'kategori',
            'laporan',
            'stats',
            'filter_type',
            'tgl_mulai',
            'tgl_selesai',
            'bulan',
            'status',
            'id_kategori'
        ));
    }

    public function pdf(Request $request)
    {
        // Filter logic sama seperti index()
        $filter_type = $request->input('filter_type', 'range');
        $tgl_mulai = $request->input('tgl_mulai');
        $tgl_selesai = $request->input('tgl_selesai');
        $bulan = $request->input('bulan', date('Y-m'));
        $status = $request->input('status', 'all');
        $id_kategori = $request->input('id_kategori', 'all');

        $query = DB::table('pengaduan')
            ->join('pelapor', 'pengaduan.id_pelapor', '=', 'pelapor.id_pelapor')
            ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
            ->join('kategori', 'pengaduan.id_kategori', '=', 'kategori.id_kategori')
            ->leftJoin('detail_pengaduan', 'pengaduan.id_pengaduan', '=', 'detail_pengaduan.id_pengaduan')
            ->select(
                'pengaduan.*',
                'pelapor.nama as nama_pelapor',
                'lokasi.nama_lokasi',
                'kategori.nama_kategori',
                'detail_pengaduan.deskripsi'
            );

        if ($filter_type === 'range') {
            if ($tgl_mulai && $tgl_selesai) {
                $query->whereBetween('pengaduan.tgl_pengaduan', [$tgl_mulai, $tgl_selesai]);
            }
        } else {
            if ($bulan) {
                $year = date('Y', strtotime($bulan));
                $month = date('m', strtotime($bulan));
                $query->whereYear('pengaduan.tgl_pengaduan', $year)
                      ->whereMonth('pengaduan.tgl_pengaduan', $month);
            }
        }

        if ($status !== 'all') {
            $query->where('pengaduan.status', $status);
        }

        if ($id_kategori !== 'all') {
            $query->where('pengaduan.id_kategori', $id_kategori);
        }

        $laporan = $query->orderBy('pengaduan.tgl_pengaduan', 'desc')->get();

        // Hitung Stats
        $stats = [
            'total' => $laporan->count(),
            'baru' => $laporan->whereIn('status', ['menunggu_ditinjau'])->count(),
            'proses' => $laporan->whereIn('status', ['proses_ditinjau'])->count(),
            'selesai' => $laporan->where('status', 'selesai_ditinjau')->count(),
        ];

        $data = [
            'laporan' => $laporan,
            'stats' => $stats,
            'periode' => $filter_type === 'range' 
                ? ($tgl_mulai ? date('d F Y', strtotime($tgl_mulai)) . ' - ' . date('d F Y', strtotime($tgl_selesai)) : 'Semua Periode')
                : date('F Y', strtotime($bulan))
        ];

        $pdf = PDF::loadView('admin2.laporan.print_laporan', $data);
        
        return $pdf->stream('laporan_pengaduan_' . date('Ymd') . '.pdf');
    }
}
