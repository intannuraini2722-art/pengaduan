@extends('admin2.layouts.template')
@section('page_title', 'Detail Pengaduan')

@section('styles')
<style>
    /* Custom Modern Styles */
    .card-modern-detail {
        border: none !important;
        border-radius: 16px !important;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05) !important;
        background: #fff;
        margin-bottom: 24px;
    }
    .card-modern-detail .card-header-modern {
        background: transparent !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 20px 24px !important;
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
    .info-row-detail {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px dashed #f1f5f9;
        font-size: 0.95rem;
    }
    .info-row-detail:last-child {
        border-bottom: none;
    }
    .info-label-detail {
        width: 140px;
        font-weight: 600;
        color: #64748b;
        flex-shrink: 0;
    }
    .info-value-detail {
        color: #334155;
        font-weight: 500;
    }

    .foto-bukti-detail {
        max-width: 100%;
        max-height: 280px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: transform 0.25s ease;
    }
    .foto-bukti-detail:hover {
        transform: scale(1.02);
    }


    /* Timeline Discussion styling */
    .tanggapan-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .tanggapan-item {
        display: flex;
        flex-direction: column;
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        border-left: 4px solid #94a3b8;
    }
    .tanggapan-item.petugas {
        border-left-color: #10b981;
        background: #f0fdf4;
    }
    .tanggapan-item.apresiasi {
        border-left-color: #fbbf24;
        background: #fffbeb;
    }
    .tanggapan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.85rem;
    }
    .tanggapan-sender {
        font-weight: 700;
        color: #1e293b;
    }
    .tanggapan-date {
        color: #64748b;
    }
    .tanggapan-body {
        font-size: 0.92rem;
        color: #334155;
        line-height: 1.5;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" id="success-alert" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" id="error-alert" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-exclamation-triangle fs-5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card card-modern-detail">
                <div class="card-header-modern">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="fas fa-info-circle text-primary me-2"></i>Informasi Pengaduan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="info-row-detail">
                        <span class="info-label-detail">Nama Pelapor</span>
                        <span class="info-value-detail">{{ $all->nama_pelapor }}</span>
                    </div>
                    <div class="info-row-detail">
                        <span class="info-label-detail">Lokasi</span>
                        <span class="info-value-detail">{{ $all->nama_lokasi }}</span>
                    </div>
                    <div class="info-row-detail">  
                        <span class="info-label-detail">Kategori</span>
                        <span class="info-value-detail">{{ $all->nama_kategori }}</span>
                    </div>
                    <div class="info-row-detail">
                        <span class="info-label-detail">Tanggal Laporan</span>
                        <span class="info-value-detail">{{ $all->tgl_pengaduan }}</span>
                    </div>
                    <div class="info-row-detail">
                        <span class="info-label-detail">Status</span>
                        <span class="info-value-detail">
                            @if($all->status == 'menunggu_ditinjau' || $all->status == 'Menunggu Ditinjau')
                                <span class="badge bg-danger text-white px-2 py-1 rounded-2">Menunggu Ditinjau</span>
                            @elseif($all->status == 'selesai_ditinjau')
                                <span class="badge bg-success text-white px-2 py-1 rounded-2">Selesai</span>
                            @else
                                <span class="badge bg-dark text-white px-2 py-1 rounded-2">{{ $all->status }}</span>
                            @endif
                        </span>
                    </div>

                    <div class="mt-4 mb-3">
                        <h6 class="fw-bold text-dark mb-2">Deskripsi Masalah:</h6>
                        <div class="bg-light p-3 rounded-3 text-secondary" style="font-size: 0.92rem; line-height: 1.5; border-left: 3px solid #cbd5e1;">
                            {{ $all->deskripsi }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <h6 class="fw-bold text-dark mb-2">Foto Bukti:</h6>
                        <div class="mt-2 text-center text-sm-start">
                            @if($all->foto && $all->foto)
                                <img src="{{ asset('upload/pengaduan/' . $all->foto) }}" alt="Foto Bukti" class="foto-bukti-detail">
                            @else
                                <img src="{{ asset('assets3/images/no-image.png') }}" alt="Foto Bukti" class="foto-bukti-detail" style="max-height: 150px; opacity: 0.6;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-modern-detail">
                <div class="card-header-modern">
                    <h5 class="card-title fw-bold mb-0 text-dark"><i class="fas fa-comment-dots text-success me-2"></i>Form Tanggapan</h5>
                </div>
                <div class="card-body p-4">
                    <form id="formTanggapan" method="POST" action="{{ route('admin2.tanggapan.store',$id_detail) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="isi_tanggapan" class="form-label fw-semibold">Tanggapan</label>
                            <textarea name="isi_tanggapan" id="isi_tanggapan" class="form-control" rows="5" placeholder="Isi tanggapan..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="tgl_tanggapan" class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tgl_tanggapan" id="tgl_tanggapan" class="form-control" value="{{ date('Y-m-d') }}"></input>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label fw-semibold">Unggah Foto Bukti (Opsional)</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maks. 2MB</small>
                        </div>
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Ubah Status</label>
                            <select name="status" id="status" class="form-select custom-status-select">
                                <option value="selesai_ditinjau">Selesai </option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-gradient-blue">Kirim Tanggapan</button>
                        </div>
                    </form>
                    <div id="formMessage" class="mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-12 mt-2">
            <div class="card card-modern-detail">
                <div class="card-header-modern">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="fas fa-history text-primary me-2"></i>Riwayat Tanggapan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="tanggapan-list">
                        @forelse($tanggapan as $t)
                            @if($t->rating > 0)
                                <!-- Appreciation style item -->
                                <div class="tanggapan-item apresiasi">
                                    <div class="tanggapan-header">
                                        <span class="tanggapan-sender">
                                            <i class="fas fa-award text-warning me-1"></i> 
                                            {{ $t->nama_pelapor ?? 'Anda' }} (Apresiasi Pelayanan)
                                            <span class="badge bg-warning text-dark ms-2 font-weight-normal">
                                                {{ $t->rating }} Bintang
                                            </span>
                                        </span>
                                        <span class="tanggapan-date">{{ $t->tgl_tanggapan }}</span>
                                    </div>
                                    <div class="tanggapan-body">
                                        {{ $t->isi_tanggapan }}
                                    </div>
                                </div>
                            @else
                                <!-- Normal text feedback item -->
                                <div class="tanggapan-item {{ ($t->pengirim == 'petugas' || $t->pengirim == 'admin') ? 'petugas' : '' }}">
                                    <div class="tanggapan-header">
                                        <span class="tanggapan-sender">
                                            <i class="fas fa-user-circle me-1 text-muted"></i>
                                            @if($t->pengirim == 'petugas' || $t->pengirim == 'admin')
                                                {{ $t->nama_petugas ?? 'Admin/Petugas' }} 
                                                <span class="badge bg-success text-white ms-2 font-weight-normal" style="font-size: 0.7rem;">Petugas</span>
                                            @else
                                                {{ $t->nama_pelapor ?? 'Anda' }} 
                                                <span class="badge bg-info text-white ms-2 font-weight-normal" style="font-size: 0.7rem;">Pelapor</span>
                                            @endif
                                        </span>
                                        <span class="tanggapan-date">{{ $t->tgl_tanggapan }}</span>
                                    </div>
                                    <div class="tanggapan-body">
                                        {{ $t->isi_tanggapan }}
                                        @if($t->link_foto)
                                            <div class="mt-2">
                                                <a href="{{ asset($t->link_foto) }}" target="_blank" title="Klik untuk memperbesar">
                                                    <img src="{{ asset($t->link_foto) }}" alt="Foto Bukti" class="rounded border" style="max-height: 120px; max-width: 180px; object-fit: cover;">
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="text-center py-4 text-muted">
                                <div class="fs-1 mb-2"><i class="far fa-comments text-muted opacity-4"></i></div>
                                Belum ada tanggapan atau aktivitas terkait pengaduan ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Auto fadeout alerts
        setTimeout(function() {
            let successAlert = $('#success-alert');
            if (successAlert.length) {
                successAlert.fadeOut('slow', function() {
                    $(this).remove();
                });
            }
        }, 4000);

        setTimeout(function() {
            let errorAlert = $('#error-alert');
            if (errorAlert.length) {
                errorAlert.fadeOut('slow', function() {
                    $(this).remove();
                });
            }
        }, 4000);

    
</script>
@endsection
