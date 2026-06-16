@extends('admin2/layouts/template')
@section('page_title', 'Input Pengaduan')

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
    .form-group-custom .form-control-modern, 
    .form-group-custom .form-select-modern {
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
    .form-group-custom .form-control-modern:focus, 
    .form-group-custom .form-select-modern:focus {
        background-color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.12);
        outline: none;
    }

    /* Custom drag & drop area */
    .upload-drag-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 28px 20px;
        text-align: center;
        background-color: #f8fafc;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        position: relative;
    }
    .upload-drag-zone:hover, .upload-drag-zone.dragover {
        border-color: #4f46e5;
        background-color: #f5f3ff;
    }
    .upload-drag-zone.dragover {
        transform: scale(1.01);
    }
    .upload-drag-zone .upload-icon {
        font-size: 2.5rem;
        color: #a78bfa;
        margin-bottom: 12px;
        transition: transform 0.25s ease;
    }
    .upload-drag-zone:hover .upload-icon {
        transform: translateY(-4px);
    }
    .upload-drag-zone .upload-text {
        font-size: 0.95rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 4px;
    }
    .upload-drag-zone .upload-subtext {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0;
    }

    /* Live Preview Area */
    .preview-container {
        margin-top: 16px;
        display: none;
    }
    .preview-card {
        max-width: 280px;
        margin: 0 auto;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        position: relative;
        background: #ffffff;
    }
    .preview-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
    }
    .preview-info {
        padding: 8px 12px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .preview-name {
        font-size: 0.78rem;
        color: #475569;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 180px;
        font-weight: 500;
    }
    .btn-remove-preview {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }
    .btn-remove-preview:hover {
        background: rgba(220, 38, 38, 1);
        transform: scale(1.1);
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
        margin-bottom: 8px;
        font-size: 0.78rem;
        color: #475569;
        line-height: 1.4;
    }
    .guide-list li::before {
        content: "\f058";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 1px;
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
                    <i class="fas fa-edit fs-4"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-1 text-dark">Input Pengaduan Baru</h4>
                    <p class="text-muted mb-0">Silakan sampaikan keluhan atau masukan Anda terkait kualitas makanan MBG.</p>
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
                        <i class="fas fa-file-alt text-primary me-2"></i> Form Pengaduan
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin2.pengaduan.store') }}" method="POST" enctype="multipart/form-data" id="pengaduan-form">
                        @csrf
                        
                        <div class="row">
                            <!-- Tanggal Pengaduan -->
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt text-muted"></i> Tanggal Pengaduan
                                    </label>
                                    <input type="date" name="tgl_pengaduan" class="form-control form-control-modern @error('tgl_pengaduan') is-invalid @enderror" value="{{ date('Y-m-d') }}" required>
                                    @error('tgl_pengaduan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Kategori Pengaduan -->
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label class="form-label">
                                        <i class="fas fa-tags text-muted"></i> Kategori Pengaduan
                                    </label>
                                    <select name="id_kategori" class="form-select form-select-modern @error('id_kategori') is-invalid @enderror" required>
                                        <option value="" selected disabled>Pilih Kategori</option>
                                        @foreach($kategori as $item)
                                            <option value="{{ $item->id_kategori }}" {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}>
                                                {{ $item->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_kategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi Pengaduan -->
                        <div class="form-group-custom">
                            <label class="form-label">
                                <i class="fas fa-comment-alt text-muted"></i> Deskripsi Masalah
                            </label>
                            <textarea class="form-control form-control-modern @error('deskripsi') is-invalid @enderror" name="deskripsi" id="deskripsi-input" rows="5" placeholder="Jelaskan secara detail masalah yang Anda temukan (contoh: rasa makanan asin, porsi kurang, kemasan rusak, dll.)..." required>{{ old('deskripsi') }}</textarea>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                @error('deskripsi')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @else
                                    <div></div>
                                @enderror
                                <div class="char-counter" id="char-counter">0 karakter</div>
                            </div>
                        </div>

                        <!-- Upload Foto Bukti -->
                        <div class="form-group-custom">
                            <label class="form-label">
                                <i class="fas fa-camera text-muted"></i> Foto Bukti Pendukung
                            </label>
                            
                            <label class="upload-drag-zone" id="upload-zone" for="foto-input" style="display: block;">
                                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                <p class="upload-text">Tarik & lepas foto di sini, atau <span class="text-primary text-decoration-underline">klik untuk memilih</span></p>
                                <p class="upload-subtext">Hanya file JPG, JPEG, PNG dengan ukuran maksimal 2MB</p>
                                
                                <input type="file" name="foto" id="foto-input" accept="image/png, image/jpeg, image/jpg" style="display: none;">
                            </label> @error('foto')
                                <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                            @enderror

                            <div class="preview-container" id="preview-container">
                                <div class="preview-card">
                                    <button type="button" class="btn-remove-preview" id="btn-remove" title="Hapus foto">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <img src="" id="image-preview" alt="Preview Bukti">
                                    <div class="preview-info">
                                        <span class="preview-name" id="preview-filename">filename.jpg</span>
                                        <span class="badge bg-secondary" id="preview-size">0 KB</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="text-end border-top pt-4 mt-2">
                            <button type="submit" class="btn btn-submit-modern">
                                <i class="fas fa-paper-plane"></i> Kirim Pengaduan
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

            <!-- Panduan Pengaduan Card -->
            <div class="card card-modern guide-card">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i> Panduan Pengaduan
                    </h6>
                    <ul class="guide-list">
                        <li>Sesuaikan <strong>Tanggal Pengaduan</strong> dengan waktu kejadian.</li>
                        <li>Pilih <strong>Kategori</strong> yang paling menggambarkan masalah.</li>
                        <li>Jelaskan <strong>Deskripsi</strong> secara jelas (menu, keluhan, kronologi).</li>
                        <li>Unggah <strong>Foto Bukti</strong> yang jelas dengan cahaya cukup.</li>
                        <li>Ukuran foto maksimal <strong>2MB</strong> (JPG, JPEG, PNG).</li>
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
        const deskripsiInput = $('#deskripsi-input');
        const charCounter = $('#char-counter');

        function updateCharCount() {
            const count = deskripsiInput.val().length;
            charCounter.text(count + ' karakter');
        }

        deskripsiInput.on('input', updateCharCount);
        updateCharCount(); // Initialize count on page load

        // Custom Drag & Drop File Upload Implementation
        const uploadZone = $('#upload-zone');
        const fileInput = $('#foto-input');
        const previewContainer = $('#preview-container');
        const imagePreview = $('#image-preview');
        const previewFilename = $('#preview-filename');
        const previewSize = $('#preview-size');
        const btnRemove = $('#btn-remove');


        // Prevent default drag behaviors
        $(document).on('dragenter dragover dragleave drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
        });

        // Add class on drag over
        uploadZone.on('dragenter dragover', function() {
            uploadZone.addClass('dragover');
        });

        // Remove class on drag leave or drop
        uploadZone.on('dragleave drop', function() {
            uploadZone.removeClass('dragover');
        });

        // Handle dropped files
        uploadZone.on('drop', function(e) {
            const dt = e.originalEvent.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput[0].files = files;
                handleFileSelect(files[0]);
            }
        });

        // Handle file input selection change
        fileInput.on('change', function() {
            if (this.files.length > 0) {
                handleFileSelect(this.files[0]);
            }
        });

        // Process and validate selected file
        function handleFileSelect(file) {
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Tipe file tidak didukung! Harap unggah foto dengan format JPG, JPEG, atau PNG.');
                clearFile();
                return;
            }

            // Validate file size (2MB = 2 * 1024 * 1024 bytes)
            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('Ukuran file terlalu besar! Maksimal ukuran file adalah 2MB.');
                clearFile();
                return;
            }

            // Set filename text
            previewFilename.text(file.name);
            
            // Format and set file size text
            const sizeInKb = (file.size / 1024).toFixed(1);
            if (sizeInKb > 1000) {
                previewSize.text((sizeInKb / 1024).toFixed(2) + ' MB');
            } else {
                previewSize.text(sizeInKb + ' KB');
            }

            // Read file for preview
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.attr('src', e.target.result);
                previewContainer.slideDown(250);
                uploadZone.css('border-style', 'solid');
                uploadZone.css('border-color', '#10b981'); // success color border
            };
            reader.readAsDataURL(file);
        }

        // Clear files from input and reset UI
        function clearFile() {
            fileInput.val('');
            previewContainer.slideUp(200, function() {
                imagePreview.attr('src', '');
            });
            uploadZone.css('border-style', 'dashed');
            uploadZone.css('border-color', '#cbd5e1');
        }

        // Remove button click
        btnRemove.on('click', function(e) {
            e.stopPropagation(); // prevent triggering uploadZone click
            clearFile();
        });
    });
</script>
@endsection