@extends('admin2/layouts/template')
@section('page_title', 'Saran Menu')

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
        background: #fff;
    }
    .card-header {
        background: transparent !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 24px !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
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
    <!-- row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Saran Menu</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive-md">
                            <thead>
                                <tr>
                                    <th><strong>NO</strong></th>
                                    <th><strong>Nama </strong></th>
                                    <th><strong>Lokasi</strong></th>
                                    <th><strong>Isi Saran</strong></th>
                                    <th style="width:120px; text-align: center !important;" class="text-center"><strong>Tanggal</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach ($all as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->nama_pelapor }}</td>
                                    <td>{{ $item->nama_lokasi }}</td>
                                    <td>{{ $item->isi_saran }}</td>
                                    <td style="text-align: center !important;">{{ $item->tgl_saran }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
