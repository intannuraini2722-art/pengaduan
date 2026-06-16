@extends('admin2/layouts/template')
@section('page_title', 'Data Pelapor')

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
    
    /* Table enhancements */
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
    
    /* Responsive Table Collapse */
    @media (max-width: 767.98px) {
        .table-responsive-md table, 
        .table-responsive-md thead, 
        .table-responsive-md tbody, 
        .table-responsive-md th, 
        .table-responsive-md td, 
        .table-responsive-md tr { 
            display: block !important; 
        }
        .table-responsive-md thead tr { 
            position: absolute !important;
            top: -9999px !important;
            left: -9999px !important;
        }
        .table-responsive-md tr { 
            border: 1px solid #e2e8f0 !important; 
            margin-bottom: 15px !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02) !important;
            padding: 10px !important;
            background: #fff !important;
        }
        .table-responsive-md td { 
            border: none !important;
            border-bottom: 1px solid #f1f5f9 !important; 
            position: relative !important;
            padding-left: 45% !important; 
            text-align: right !important;
            white-space: normal !important;
        }
        .table-responsive-md td:last-child {
            border-bottom: 0 !important;
        }
        .table-responsive-md td:before { 
            position: absolute !important;
            top: 50% !important;
            left: 15px !important;
            transform: translateY(-50%) !important;
            width: 40% !important; 
            padding-right: 10px !important; 
            white-space: nowrap !important;
            text-align: left !important;
            font-weight: 600 !important;
            color: #475569 !important;
            content: attr(data-label) !important;
        }
        .d-flex.justify-content-center {
            justify-content: flex-end !important;
        }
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
                    <h4 class="card-title" style="font-weight: 700; color: #1e293b;">Daftar Pelapor</h4>
                    <button type="button" class="btn btn-gradient-blue mb-2" data-bs-toggle="modal" data-bs-target="#modalPelapor"><i class="fas fa-plus me-2"></i>Tambah Pelapor</button>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success" id="success-alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger" id="error-alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-responsive-md">
                            <thead>
                                <tr>
                                    <th style="width:50px;"><strong>NO</strong></th>
                                    <th style="width:200px;"><strong>Nama</strong></th>
                                    <th style="width:200px;"><strong>Lokasi</strong></th>
                                    <th style="width:200px;"><strong>No Telp</strong></th>
                                    <th style="width:200px;"><strong>Username</strong></th>
                                    <th style="width:150px; text-align: center !important;" class="text-center"><strong>Action</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($all as $key => $item)
                                <tr>
                                    <td data-label="NO">{{ $key + 1 }}</td>
                                    <td data-label="Nama" style="font-weight: 600; color: #0f172a;">{{ $item->nama}}</td>
                                    <td data-label="Lokasi">{{ $item->nama_lokasi}}</td>
                                    <td data-label="No Telp">{{ $item->no_hp }}</td>
                                    <td data-label="Username">{{ $item->username }}</td>
                                    <td data-label="Action" class="align-middle" style="text-align: center !important;">
                                        <div class="d-flex justify-content-center align-items-center gap-1" style="width: 100%;">
                                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#editPelapor{{ $item->id_pelapor }}"
                                            class="btn btn-primary shadow btn-xs sharp me-1">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <form action="{{ route('admin2.pelapor.destroy', $item->id_pelapor) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger shadow btn-xs sharp" onclick="return confirm('Apakah Anda yakin ingin menghapus pelapor ini?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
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

@push('modals')
    @include('admin2.user.tambah_pelapor')
    @include('admin2.user.edit_pelapor')
@endpush

@section('scripts')
<script>
    $(document).ready(function() {
        // Hapus alert success setelah 3 detik (3000ms) dengan animasi fadeOut
        setTimeout(function() {
            let successAlert = $('#success-alert');
            if (successAlert.length) {
                successAlert.fadeOut('slow', function() {
                    $(this).remove();
                });
            }
        }, 3000);

        // Hapus alert error setelah 3 detik (3000ms) dengan animasi fadeOut
        setTimeout(function() {
            let errorAlert = $('#error-alert');
            if (errorAlert.length) {
                errorAlert.fadeOut('slow', function() {
                    $(this).remove();
                });
            }
        }, 3000);
    });
</script>
@endsection