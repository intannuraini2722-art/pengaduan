@extends('admin2.layouts.template')
@section('page_title', 'Pengaduan')

@section('styles')
<link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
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
    }
    
    /* Table enhancements */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
    table.dataTable thead th {
        background-color: #f8fafc !important;
        color: #475569 !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0 !important;
        padding: 16px !important;
    }
    table.dataTable tbody td {
        padding: 16px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9 !important;
        color: #334155 !important;
    }

    .dataTables_wrapper .dataTables_filter {
        float: right;
        text-align: right;
        margin-bottom: 10px;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e2e2e2;
        padding: 5px 10px;
        border-radius: 5px;
    }
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 10px;
    }
    .dataTables_wrapper .dataTables_paginate {
        float: right;
        margin-top: 10px;
    }
    .dataTables_wrapper .dataTables_info {
        margin-top: 10px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Pengaduan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example5" class="display w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pelapor</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($all as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->nama_lokasi }}</td>
                                    <td>{{ $item->nama_kategori }}</td>
                                    <td>{{ $item->tgl_pengaduan }}</td>
                                    <td>
                                         @if($item->status == 'menunggu_ditinjau' || $item->status == 'Menunggu Ditinjau')
                                             <span class="badge bg-danger text-white px-2 py-1 rounded-2">Menunggu Ditinjau</span>
                                         @elseif($item->status == 'selesai_ditinjau')
                                             <span class="badge bg-success text-white px-2 py-1 rounded-2">Selesai</span>
                                         @else
                                             <span class="badge bg-dark text-white px-2 py-1 rounded-2">
                                                 <i class="fa fa-circle text-dark me-1"></i> {{ $item->status }}
                                             </span>
                                         @endif
                                     </td>
                                    <td>
                                        <a href="{{ route('admin2.pengaduan.detail', $item->id_pengaduan) }}" class="text-primary text-decoration-underline">
                                             Detail
                                        </a>
                                    </td>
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

@section('scripts')
<script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#example5')) {
            $('#example5').DataTable().destroy();
        }
        $('#example5').DataTable({
            "pageLength": 10,
            "autoWidth": false,
            "responsive": true,
            "order": [[0, "desc"]],
            "dom": '<"row"<"col-sm-6"l><"col-sm-6"f>>rt<"row"<"col-sm-6"i><"col-sm-6"p>>',
            "columnDefs": [
                { "orderable": false, "targets": [6] } /* Kolom Aksi tidak bisa diurutkan */
            ],
            "language": {
                "paginate": {
                    "next": '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                    "previous": '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                }
            }
        });

        $('#example5').on('click', '.detailBtn', function() {
            var button = $(this);
            $('#detailNama').text(button.data('name'));
            $('#detailLokasi').text(button.data('lokasi'));
            $('#detailKategori').text(button.data('kategori'));
            $('#detailDeskripsi').text(button.data('deskripsi'));
            $('#detailStatus').text(button.data('status'));
            $('#detailFoto').attr('src', button.data('foto'));
        });
    });
</script>
@endsection
