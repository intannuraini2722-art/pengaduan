@extends('admin2.layouts.template')
@section('page_title', 'Laporan Pengaduan')

@section('styles')
<style>
    /* Custom Modern Styles */
    .card {
        border: none !important;
        border-radius: 16px !important;
        transform: translateY(-8px) !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease !important;
        overflow: hidden;
    }
    .card-header {
        background: transparent !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 24px !important;
        color: inherit !important;
    }
    .card-header h5 {
        color: #1e293b !important;
        font-weight: 700 !important;
    }
    
    .btn-gradient-blue {
        background: linear-gradient(135deg, #0052d4 0%, #4364f7 60%, #ffffff 130%) !important;
        border: none !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        padding: 10px 24px !important;
        border-radius: 30px !important;
        box-shadow: 0 4px 15px rgba(0, 82, 212, 0.25) !important;
        transition: all 0.3s ease !important;
    }
    .btn-gradient-blue:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(0, 82, 212, 0.4) !important;
        filter: brightness(1.05);
        color: #ffffff !important;
    }

    /* 3D Floating Cards */
    .card-3d {
        border: none !important;
        border-radius: 16px !important;
        transform: translateY(-12px) !important;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease !important;
        position: relative;
        overflow: visible !important;
    }
    
    .card-3d.bg-primary {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%) !important;
        box-shadow: 0 15px 30px rgba(58, 123, 213, 0.35), 0 5px 15px rgba(0, 0, 0, 0.1) !important;
        border-bottom: 6px solid #205ca8 !important;
    }

    .card-3d.bg-warning {
        background: linear-gradient(135deg, #f89b29 0%, #ff6200 100%) !important;
        box-shadow: 0 15px 30px rgba(255, 98, 0, 0.35), 0 5px 15px rgba(0, 0, 0, 0.1) !important;
        border-bottom: 6px solid #b34500 !important;
    }

    .card-3d.bg-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important;
        box-shadow: 0 15px 30px rgba(17, 153, 142, 0.35), 0 5px 15px rgba(0, 0, 0, 0.1) !important;
        border-bottom: 6px solid #0c6e66 !important;
    }

    /* 3D PDF Download Button */
    .btn-3d-pdf {
        background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%) !important;
        border: none !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        padding: 10px 24px !important;
        border-radius: 30px !important;
        box-shadow: 0 8px 20px rgba(217, 83, 79, 0.3), 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        transition: all 0.2s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
    }
    .btn-3d-pdf:hover {
        transform: translateY(-3px) !important;
        box-shadow: 0 12px 25px rgba(217, 83, 79, 0.45), 0 6px 10px rgba(0, 0, 0, 0.15) !important;
        color: #ffffff !important;
    }
    .btn-3d-pdf:active {
        transform: translateY(1px) !important;
        border-bottom-width: 1px !important;
        box-shadow: 0 4px 10px rgba(217, 83, 79, 0.2) !important;
    }
    
    /* Table enhancements */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
    .table thead th {
        background-color: #f8fafc !important;
        color: #475569 !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0 !important;
        padding: 16px !important;
    }
    .table tbody td {
        padding: 16px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9 !important;
        color: #334155 !important;
    }
    .table tbody tr:hover {
        background-color: #f8fafc !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Pengaduan</h3>
            <p class="text-muted mb-0">
                Rekapitulasi laporan pengaduan MBG
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header text-white" style="background: transparent !important;">
            <h5 class="mb-0">Filter Laporan</h5>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jenis Filter</label>
                        <select name="filter_type" id="filter_type" class="form-select">
                            <option value="month" {{ $filter_type == 'month' ? 'selected' : '' }}>
                                Bulanan
                            </option>
                            <option value="range" {{ $filter_type == 'range' ? 'selected' : '' }}>
                                Rentang Tanggal
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3 month-filter">
                        <label class="form-label">Pilih Bulan</label>
                        <input type="month" name="bulan" value="{{ $bulan }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3 range-filter">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" value="{{ $tgl_mulai }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3 range-filter">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" value="{{ $tgl_selesai }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="all">Semua Status</option>
                            <option value="menunggu_ditinjau" {{ $status == 'menunggu_ditinjau' ? 'selected' : '' }}>
                                Baru
                            </option>
                            <option value="proses_ditinjau" {{ $status == 'proses_ditinjau' ? 'selected' : '' }}>
                                Sedang Ditinjau
                            </option>
                            <option value="selesai_ditinjau" {{ $status == 'selesai_ditinjau' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-select">
                            <option value="all">Semua Kategori</option>
                            @foreach($kategori as $item)
                                <option value="{{ $item->id_kategori }}"
                                    {{ $id_kategori == $item->id_kategori ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2 align-items-center">
                    <button class="btn btn-gradient-blue">
                        Tampilkan Data
                    </button>
                    <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn-3d-pdf">
                        <i class="fas fa-file-pdf"></i> Cetak Laporan
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row mb-4" style="margin-top: 20px;">
        <div class="col-md-4 mb-4">
            <div class="card-3d bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2">Total Pengaduan</h6>
                    <h2 class="text-white fw-bold mb-0">{{ $stats['total'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card-3d bg-warning text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2">Sedang Ditinjau</h6>
                    <h2 class="text-white fw-bold mb-0">{{ $stats['proses'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card-3d bg-success text-white">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2">Selesai</h6>
                    <h2 class="text-white fw-bold mb-0">{{ $stats['selesai'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card shadow-sm border-0">
        <div class="card-header">
            <h5 class="mb-0">Data Laporan Pengaduan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelapor</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    {{ $item->tgl_pengaduan }}
                                </td>
                                <td>{{ $item->nama_pelapor }}</td>
                                <td>{{ $item->nama_lokasi }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>
                                    @if($item->status == 'menunggu_ditinjau' || $item->status == 'Baru')
                                        <span class="badge light badge-danger">
                                            <i class="fa fa-circle text-danger me-1"></i> Baru
                                        </span>
                                    @elseif($item->status == 'proses_ditinjau')
                                        <span class="badge light badge-warning">
                                            <i class="fa fa-circle text-warning me-1"></i> Proses Ditinjau
                                        </span>
                                    @elseif($item->status == 'selesai_ditinjau')
                                        <span class="badge light badge-success">
                                            <i class="fa fa-circle text-success me-1"></i> Selesai
                                        </span>
                                    @else
                                        <span class="badge light badge-dark">
                                            <i class="fa fa-circle text-dark me-1"></i> {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted">
                                    Tidak ada data laporan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const filterType = document.getElementById('filter_type');
    function toggleFilter(){
        let monthFilter =
            document.querySelectorAll('.month-filter');
        let rangeFilter =
            document.querySelectorAll('.range-filter');
        if(filterType.value === 'month'){
            monthFilter.forEach(el => el.style.display='block');
            rangeFilter.forEach(el => el.style.display='none');
        }else{
            monthFilter.forEach(el => el.style.display='none');
            rangeFilter.forEach(el => el.style.display='block');
        }
    }

    toggleFilter();
    filterType.addEventListener('change', toggleFilter);
});
</script>
@endsection