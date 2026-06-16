@extends('admin2/layouts/template')
@section('page_title', 'Input Saran')

@section('styles')
<style>
    /* Card Profile Custom styling */
    .profile-card-modern {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        color: white;
        height: 330px;
        border-radius: 16px;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
    }
    .profile-card-modern::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }
    .profile-card-modern::after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: -20px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        pointer-events: none;
    }
    .profile-card-modern .avatar-circle {
        font-size: 1.4rem;
        background: rgba(255, 255, 255, 0.2);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin: 0;
        flex-shrink: 0;
    }
    .profile-card-modern .profile-info-row {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        padding: 7px 12px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .profile-card-modern .profile-info-row i {
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.85);
        width: 18px;
        text-align: center;
    }
    .profile-card-modern .profile-info-row .info-label {
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 0px;
    }
    .profile-card-modern .profile-info-row .info-value {
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 0;
        color: #ffffff;
    }

    /* Modern Card Layout */
    .card-modern {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        background: #ffffff;
    }
    .card-modern .card-header-modern {
        background: transparent;
        border-bottom: 1px solid #f1f5f9;
        padding: 20px 24px;
    }
    
    /* Input custom form controls */
    .form-group-custom {
        margin-bottom: 20px;
    }
    .form-group-custom .form-label {
        font-weight: 600;
        font-size: 0.88rem;
        color: #334155;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-group-custom .form-control-modern {
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        padding: 11px 16px;
        font-size: 0.95rem;
        transition: all 0.2s ease-in-out;
        background-color: #f8fafc;
        color: #334155;
    }
    .form-group-custom .form-control-modern::placeholder {
        color: #94a3b8;
    }
    .form-group-custom .form-control-modern:focus {
        background-color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.12);
        outline: none;
    }

    /* Modern action buttons */
    .btn-submit-modern {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        border: none;
        color: white;
        padding: 12px 28px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-submit-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        opacity: 0.95;
        color: white;
    }
    .btn-submit-modern:active {
        transform: translateY(0);
    }

    /* Guideline list styling */
    .guide-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background-color: #fafafa;
        height: 320px;
    }
    .guide-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }
    .guide-list li {
        position: relative;
        padding-left: 22px;
        margin-bottom: 12px;
        font-size: 0.78rem;
        color: #475569;
        line-height: 1.5;
    }
    .guide-list li::before {
        content: "\f058";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #10b981;
        font-size: 0.85rem;
    }
    .guide-list li:last-child {
        margin-bottom: 0;
    }

    /* Character count styling */
    .char-counter {
        font-size: 0.75rem;
        color: #94a3b8;
        text-align: right;
        margin-top: 4px;
    }

    /* Float alert styles */
    .alert-float {
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: none;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header Page -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white p-3 rounded-3 shadow-sm d-inline-flex">
                    <i class="fas fa-comments fs-4"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-1 text-dark">Kirim Saran Baru</h4>
                    <p class="text-muted mb-0">Silakan sampaikan masukan atau rekomendasi Anda terkait menu makan bergizi gratis.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show alert-float mb-4" id="success-alert" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show alert-float mb-4" id="error-alert" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-exclamation-triangle fs-5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Grid Content -->
    <div class="row">
        <!-- Main Form Column (Left) -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-edit text-primary me-2"></i> Form Input Saran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pengguna.saran.store') }}" method="POST" enctype="multipart/form-data" id="saran-form">
                        @csrf
                        
                        <!-- Tanggal Saran -->
                        <div class="form-group-custom">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt text-muted"></i> Tanggal Saran
                            </label>
                            <input type="date" name="tgl_saran" class="form-control form-control-modern @error('tgl_saran') is-invalid @enderror" value="{{ date('Y-m-d') }}" required>
                            @error('tgl_saran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Isi Saran -->
                        <div class="form-group-custom">
                            <label class="form-label">
                                <i class="fas fa-comment-alt text-muted"></i> Isi Masukan / Saran
                            </label>
                            <textarea class="form-control form-control-modern @error('isi_saran') is-invalid @enderror" name="isi_saran" id="saran-input" rows="6" placeholder="Tuliskan saran atau rekomendasi Anda secara jelas (contoh: Porsi sayuran ditambah, rotasi buah pisang dengan jeruk, dll.)..." required>{{ old('isi_saran') }}</textarea>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                @error('isi_saran')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @else
                                    <div class="text-muted" style="font-size: 0.8rem;">
                                        Contoh: *Tambahkan variasi buah jeruk atau apel setiap hari Rabu.*
                                    </div>
                                @enderror
                                <div class="char-counter" id="char-counter">0 karakter</div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end border-top pt-4 mt-2">
                            <button type="submit" class="btn btn-submit-modern">
                                <i class="fas fa-paper-plane"></i> Kirim Saran Menu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Columns (Right) -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <!-- Profil Pelapor Card -->
            <div class="card profile-card-modern mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-3 mb-3 text-start">
                        <div class="avatar-circle">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-white">{{ Auth::guard('pelapor')->user()->nama ?? '-' }}</h6>
                            <span class="badge bg-white text-primary fw-semibold px-2 py-0.5 mt-1" style="font-size: 0.7rem; border-radius: 10px;">
                                Pelapor / Pengguna
                            </span>
                        </div>
                    </div>

                    <div class="text-start">
                        <!-- Lokasi -->
                        <div class="profile-info-row">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <p class="info-label mb-0">Lokasi Distribusi</p>
                                <p class="info-value">{{ Auth::guard('pelapor')->user()->lokasi->nama_lokasi ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- No HP -->
                        <div class="profile-info-row">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <p class="info-label mb-0">Nomor Handphone</p>
                                <p class="info-value">{{ Auth::guard('pelapor')->user()->no_hp ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Username -->
                        <div class="profile-info-row">
                            <i class="fas fa-id-card"></i>
                            <div>
                                <p class="info-label mb-0">Username Akun</p>
                                <p class="info-value">{{ Auth::guard('pelapor')->user()->username ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panduan Saran Card -->
            <div class="card card-modern guide-card">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-info-circle text-primary me-2"></i> Panduan Pengisian Saran
                    </h6>
                    <ul class="guide-list">
                        <li>Saran ditujukan untuk **meningkatkan kualitas rasa, porsi, rotasi menu**, atau **proses distribusi**.</li>
                        <li>Sampaikan saran dengan kalimat yang **jelas, sopan, konstruktif, dan mudah dipahami**.</li>
                        <li>Fokus pada rekomendasi spesifik agar memudahkan tim admin/petugas melakukan tindak lanjut.</li>
                        <li>Saran tidak diproses sebagai aduan kritis; jika menemukan kontaminasi makanan, gunakan menu **Input Pengaduan**.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Auto fadeout success and error alerts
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

        // Character counter for textarea
        const saranInput = $('#saran-input');
        const charCounter = $('#char-counter');

        function updateCharCount() {
            const count = saranInput.val().length;
            charCounter.text(count + ' karakter');
        }

        saranInput.on('input', updateCharCount);
        updateCharCount(); // Initialize count on page load
    });
</script>
@endsection
