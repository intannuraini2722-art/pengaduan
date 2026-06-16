@extends('admin2/layouts/template')
@section('title', 'Dashboard Pengguna')
@section('subtitle', 'Dashboard Pengguna')

@section('styles')
<style>
	/* Micro-animations and hover effects for premium feel */
	.hover-scale {
		transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
		border-radius: 12px;
	}
	.hover-scale:hover {
		transform: translateY(-5px);
		box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
	}
	.table-responsive {
		border-radius: 8px;
		overflow: hidden;
	}
	.text-muted-opacity {
		opacity: 0.4;
	}
</style>
@endsection

@section('content')
	@php
		$hour = now('Asia/Jakarta')->hour; 
		if ($hour >= 4 && $hour < 11) {
			$greeting = 'Selamat Pagi';
		} elseif ($hour >= 11 && $hour < 15) {
			$greeting = 'Selamat Siang';
		} elseif ($hour >= 15 && $hour < 18) {
			$greeting = 'Selamat Sore';
		} else {
			$greeting = 'Selamat Malam';
		}
	@endphp

	<div class="container-fluid">
		<!-- Welcome and Greeting Row -->
		<div class="row">
			<div class="col-xl-12 mb-4">
				<div class="card border-0 text-white shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #1EAAE7, #0d6efd); border-radius: 12px;">
					<div class="card-body p-4 d-flex align-items-center justify-content-between">
						<div>
							<h3 class="fw-bold text-white mb-2">{{ $greeting }}, {{ auth()->user()->nama }}!</h3>
							<p class="mb-0 text-white-50 fs-14">Terima kasih telah berpartisipasi aktif dalam melaporkan dan mengawal Program Makan Bergizi Gratis.</p>
						</div>
						<div class="d-none d-md-block ms-3">
							<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user" style="opacity: 0.25;">
								<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
								<circle cx="12" cy="7" r="4"></circle>
							</svg>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Summary Cards Row -->
		<div class="row">
			<!-- Total Pengaduan Card -->
			<div class="col-xl-4 col-lg-4 col-sm-6 mb-4">
				<div class="widget-stat card shadow-sm border-0 hover-scale" style="background: linear-gradient(135deg, #1EAAE7, #0d6efd) !important;">
					<div class="card-body p-4">
						<div class="media d-flex align-items-center">
							<span class="me-3 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(255, 255, 255, 0.2); color: #fff;">
								<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clipboard">
									<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
									<rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
								</svg>
							</span>
							<div class="media-body">
								<p class="mb-1 text-white text-uppercase fs-12 fw-semi-bold" style="letter-spacing: 0.5px;">Total Pengaduan Saya</p>
								<h3 class="mb-0 fw-bold text-white fs-28">{{ number_format($totalPengaduan, 0, ',', '.') }}</h3>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Menunggu Ditinjau Card -->
			<div class="col-xl-4 col-lg-4 col-sm-6 mb-4">
				<div class="widget-stat card shadow-sm border-0 hover-scale" style="background: linear-gradient(135deg, #FFBC11, #ff9f00) !important;">
					<div class="card-body p-4">
						<div class="media d-flex align-items-center">
							<span class="me-3 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(255, 255, 255, 0.25); color: #fff;">
								<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clock">
									<circle cx="12" cy="12" r="10"></circle>
									<polyline points="12 6 12 12 16 14"></polyline>
								</svg>
							</span>
							<div class="media-body">
								<p class="mb-1 text-white text-uppercase fs-12 fw-semi-bold" style="letter-spacing: 0.5px;">Menunggu Ditinjau</p>
								<h3 class="mb-0 fw-bold text-white fs-28">{{ number_format($menungguDitinjau, 0, ',', '.') }}</h3>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Selesai Card -->
			<div class="col-xl-4 col-lg-4 col-sm-6 mb-4">
				<div class="widget-stat card shadow-sm border-0 hover-scale" style="background: linear-gradient(135deg, #2BC155, #229a43) !important;">
					<div class="card-body p-4">
						<div class="media d-flex align-items-center">
							<span class="me-3 p-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(255, 255, 255, 0.2); color: #fff;">
								<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle">
									<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
									<polyline points="22 4 12 14.01 9 11.01"></polyline>
								</svg>
							</span>
							<div class="media-body">
								<p class="mb-1 text-white text-uppercase fs-12 fw-semi-bold" style="letter-spacing: 0.5px;">Selesai</p>
								<h3 class="mb-0 fw-bold text-white fs-28">{{ number_format($selesaiDitinjau, 0, ',', '.') }}</h3>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Recent Complaints Row -->
		<div class="row">
			<div class="col-xl-12 mb-4">
				<div class="card shadow-sm border-0" style="border-radius: 12px;">
					<div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
						<h4 class="card-title text-dark fw-bold mb-0">Pengaduan Terbaru Saya</h4>
						<a href="{{ route('pengguna.history') }}" class="btn btn-xs btn-primary px-3 py-2" style="border-radius: 30px; font-weight: 500;">
							<i class="fa fa-list me-1"></i> Semua Riwayat
						</a>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-hover align-middle mb-0">
								<thead class="table-light text-muted">
									<tr>
										<th>Tanggal</th>
										<th>Kategori</th>
										<th>Deskripsi</th>
										<th>Status</th>
										<th class="text-end">Aksi</th>
									</tr>
								</thead>
								<tbody>
									@forelse($recentComplaints as $p)
										<tr>
											<td class="fw-medium text-dark">{{ date('d M Y', strtotime($p->tgl_pengaduan)) }}</td>
											<td><span class="badge bg-light text-primary fw-medium px-3 py-2" style="border-radius: 30px;">{{ $p->kategori->nama_kategori }}</span></td>
											<td class="text-truncate" style="max-width: 250px;">{{ Str::limit($p->detail->deskripsi ?? '-', 60) }}</td>
											<td>
												@if($p->status == 'menunggu_ditinjau')
													<span class="badge bg-warning text-white px-3 py-2" style="border-radius: 30px;">Menunggu Ditinjau</span>
												@elseif($p->status == 'proses_ditinjau')
													<span class="badge bg-info text-white px-3 py-2" style="border-radius: 30px;">Proses Ditinjau</span>
												@elseif($p->status == 'selesai_ditinjau')
													<span class="badge bg-success text-white px-3 py-2" style="border-radius: 30px;">Selesai</span>
												@else
													<span class="badge bg-secondary text-white px-3 py-2" style="border-radius: 30px;">{{ $p->status }}</span>
												@endif
											</td>
											<td class="text-end">
												<a href="{{ route('pengguna.pengaduan.detail', $p->id_pengaduan) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 20px; font-weight: 500;">
													<i class="fa fa-eye me-1"></i> Detail
												</a>
											</td>
										</tr>
									@empty
										<tr>
											<td colspan="5" class="text-center py-5 text-muted">
												<div class="mb-3 text-muted-opacity">
													<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-folder-plus">
														<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
														<line x1="12" y1="11" x2="12" y2="17"></line>
														<line x1="9" y1="14" x2="15" y2="14"></line>
													</svg>
												</div>
												<p class="mb-0 fs-14 fw-medium">Anda belum memiliki riwayat pengaduan.</p>
												<a href="{{ route('pengguna.input_pengaduan') }}" class="btn btn-primary btn-sm mt-3" style="border-radius: 30px; padding: 8px 20px;">
													<i class="fa fa-plus me-1"></i> Buat Pengaduan Sekarang
												</a>
											</td>
										</tr>
									@endforelse
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
