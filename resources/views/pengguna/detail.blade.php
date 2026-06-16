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
    .btn-back-modern {
        background: #ffffff;
        color: #4f46e5 !important;
        border: 1.5px solid #e2e8f0 !important;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 10px;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }
    .btn-back-modern:hover {
        background: #f8fafc;
        border-color: #cbd5e1 !important;
        transform: translateX(-4px);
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

    /* Star Rating CSS (row-reverse pure CSS technique) */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 12px;
        margin: 20px 0;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        font-size: 2.2rem;
        color: #cbd5e1;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
    }
    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #fbbf24;
    }
    .star-rating label:active {
        transform: scale(0.9);
    }

    /* Fixed Stars (For Display State) */
    .stars-display {
        display: flex;
        gap: 6px;
        font-size: 1.5rem;
        color: #cbd5e1;
    }
    .stars-display .filled {
        color: #fbbf24;
    }

    /* Submit Button Modern */
    .btn-submit-apresiasi {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        border: none;
        color: white;
        padding: 11px 24px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        width: 100%;
    }
    .btn-submit-apresiasi:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        opacity: 0.95;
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

    /* Custom form group for appreciation message */
    .form-group-apresiasi .form-control {
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background-color: #f8fafc;
        transition: all 0.2s;
    }
    .form-group-apresiasi .form-control:focus {
        background-color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.12);
        outline: none;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Back Navigation -->
    <div class="mb-3">
        <a href="{{ route('pengguna.history') }}" class="btn btn-back-modern">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Riwayat
        </a>
    </div>

    <!-- Alert Notifications -->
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

    @php
        // Find if this pelapor has already sent an appreciation (rating > 0)
        $apresiasiPelapor = $tanggapan->first(function($t) {
            return $t->id_pelapor == Auth::guard('pelapor')->id() && $t->rating > 0;
        });
    @endphp

    <div class="row">
        <!-- Left Column: Informasi Pengaduan -->
        <div class="col-lg-6">
            <div class="card card-modern-detail">
                <div class="card-header-modern">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="fas fa-info-circle text-primary me-2"></i> Informasi Pengaduan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="info-row-detail">
                        <span class="info-label-detail">Kategori</span>
                        <span class="info-value-detail">{{ $pengaduan->kategori->nama_kategori ?? '-' }}</span>
                    </div>
                    <div class="info-row-detail">
                        <span class="info-label-detail">Tanggal Lapor</span>
                        <span class="info-value-detail">{{ $pengaduan->tgl_pengaduan ?? '-' }}</span>
                    </div>
                    <div class="info-row-detail">
                        <span class="info-label-detail">Status</span>
                        <span class="info-value-detail">
                            @if($pengaduan->status == 'menunggu_ditinjau' || $pengaduan->status == 'Menunggu Ditinjau')
                                <span class="badge bg-danger text-white px-2 py-1 rounded-2">Menunggu Ditinjau</span>
                            @elseif($pengaduan->status == 'selesai_ditinjau')
                                <span class="badge bg-success text-white px-2 py-1 rounded-2">Selesai</span>
                            @else
                                <span class="badge bg-secondary text-white px-2 py-1 rounded-2">{{ $pengaduan->status }}</span>
                            @endif
                        </span>
                    </div>

                    <div class="mt-4 mb-3">
                        <h6 class="fw-bold text-dark mb-2">Deskripsi Masalah:</h6>
                        <div class="bg-light p-3 rounded-3 text-secondary" style="font-size: 0.92rem; line-height: 1.5; border-left: 3px solid #cbd5e1;">
                            {{ $pengaduan->detail->deskripsi ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <h6 class="fw-bold text-dark mb-2">Foto Bukti:</h6>
                        <div class="mt-2 text-center text-sm-start">
                            @if($pengaduan->detail && $pengaduan->detail->foto)
                                <img src="{{ asset('upload/pengaduan/' . $pengaduan->detail->foto) }}" alt="Foto Bukti" class="foto-bukti-detail">
                            @else
                                <img src="{{ asset('assets3/images/no-image.png') }}" alt="Foto Bukti" class="foto-bukti-detail" style="max-height: 150px; opacity: 0.6;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Form Apresiasi -->
        <div class="col-lg-6">
            <div class="card card-modern-detail">
                <div class="card-header-modern">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="fas fa-award text-primary me-2"></i> Apresiasi Pelayanan
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($pengaduan->status == 'selesai_ditinjau')
                        @if($apresiasiPelapor)
                            <!-- Already Submitted Appreciation -->
                            <div class="text-center py-4">
                                <div class="mb-3 text-warning" style="font-size: 3.5rem;">
                                    <i class="fas fa-award"></i>
                                </div>
                                <h5 class="fw-bold text-success mb-2">Apresiasi Telah Terkirim</h5>
                                <p class="text-muted mb-4">Terima kasih telah memberikan apresiasi terhadap pelayanan kami.</p>
                                
                                <div class="d-inline-flex flex-column align-items-center bg-light p-3 rounded-3 border w-100" style="max-width: 320px;">
                                    <span class="text-secondary small fw-bold mb-1">RATING ANDA</span>
                                    <div class="stars-display mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $apresiasiPelapor->rating ? 'filled' : '' }}"></i>
                                        @endfor
                                    </div>
                                    @if($apresiasiPelapor->isi_tanggapan && $apresiasiPelapor->isi_tanggapan != '(Memberikan Apresiasi)')
                                        <div class="mt-2 pt-2 border-top text-center w-100">
                                            <span class="text-secondary small fw-bold block mb-1">PESAN APRESIASI:</span>
                                            <p class="mb-0 text-secondary" style="font-size: 0.88rem; font-style: italic;">
                                                "{{ $apresiasiPelapor->isi_tanggapan }}"
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Appreciation Form -->
                            <form method="POST" action="{{ route('pengguna.tanggapan.store', $pengaduan->id_pengaduan) }}" id="formApresiasi">
                                @csrf
                                <p class="text-secondary fw-semibold text-center mb-3">
                                    Berikan apresiasi pengaduan Anda telah selesai ditindaklanjuti. Bagaimana pelayanan SPPG?
                                </p>
                                
                                <!-- Star Rating Selector -->
                                <div class="star-rating">
                                    <input type="radio" id="star5" name="rating" value="5">
                                    <label for="star5" class="fas fa-star" title="Sangat Baik"></label>
                                    
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" class="fas fa-star" title="Baik"></label>
                                    
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" class="fas fa-star" title="Cukup"></label>
                                    
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" class="fas fa-star" title="Buruk"></label>
                                    
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" class="fas fa-star" title="Sangat Buruk"></label>
                                </div>
                                <div class="text-center text-danger d-none mb-3" id="rating-error">
                                    <small><i class="fas fa-exclamation-circle me-1"></i> Silakan pilih rating bintang terlebih dahulu.</small>
                                </div>

                                <!-- Short Message -->
                                <div class="form-group-apresiasi mb-3">
                                    <label for="isi_tanggapan" class="form-label fw-bold text-secondary" style="font-size: 0.85rem;">Pesan Singkat (Opsional)</label>
                                    <textarea name="tanggapan" id="isi_tanggapan" class="form-control" rows="3" placeholder="Tuliskan saran atau ucapan terima kasih untuk perbaikan layanan kami..."></textarea>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-submit-apresiasi mb-2">
                                    <i class="fas fa-paper-plane me-1"></i> Kirim Apresiasi
                                </button>
                                
                                <!-- Footnote text -->
                                <div class="text-center mt-2">
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        apresiasi hanya dapat dikirim satu kali untuk setiap pengaduan yang selesai.
                                    </small>
                                </div>
                            </form>
                        @endif
                    @else
                        <!-- Complaint is not resolved yet -->
                        <div class="text-center py-5 px-3">
                            <div class="mb-3 text-secondary" style="font-size: 3rem; opacity: 0.5;">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <h6 class="fw-bold text-dark">Apresiasi Belum Tersedia</h6>
                            <p class="text-muted small mb-0 mt-2">
                                Anda dapat memberikan apresiasi pelayanan setelah status pengaduan selesai ditindaklanjuti oleh petugas SPPG.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Full Width: Riwayat Tanggapan / Diskusi -->
        <div class="col-12 mt-2">
            <div class="card card-modern-detail">
                <div class="card-header-modern">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="fas fa-history text-primary me-2"></i> Riwayat Tanggapan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Diskusi Timeline Stream -->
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

        // Validation for Form Apresiasi (rating radio button validation)
        const formApresiasi = $('#formApresiasi');
        if (formApresiasi.length) {
            formApresiasi.on('submit', function(e) {
                const checkedRating = $('input[name="rating"]:checked').val();
                if (!checkedRating) {
                    e.preventDefault();
                    $('#rating-error').removeClass('d-none');
                    return false;
                } else {
                    $('#rating-error').addClass('d-none');
                }
            });
        }
    });
</script>
@endsection
