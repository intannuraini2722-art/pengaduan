@extends('admin2/layouts/template')
@section('title', 'Dashboard')
@section('subtitle', 'Dashboard')

@section('styles')
<style>

	.hover-scale {
		transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
		border-radius: 12px;
	}
	.hover-scale:hover {
		transform: translateY(-5px);
		box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
	}

	.rating-num {
		font-size: 3rem;
		font-weight: 800;
		line-height: 1;
		background: linear-gradient(135deg, #1EAAE7, #0d6efd);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}
	.rating-stars i {
		margin-right: 2px;
	}
	.progress-bar-glow {
		box-shadow: 0 2px 4px rgba(0,0,0,0.05);
	}
	.bgl-primary-light {
		background: rgba(30, 170, 231, 0.1);
	}
	.bgl-warning-light {
		background: rgba(255, 188, 17, 0.1);
	}
	.bgl-success-light {
		background: rgba(43, 193, 85, 0.1);
	}
</style>
@endsection

@section('content')
	<div class="container-fluid">
		<div class="row">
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
								<p class="mb-1 text-white text-uppercase fs-12 fw-semi-bold" style="letter-spacing: 0.5px;">Total Pengaduan</p>
								<h3 class="mb-0 fw-bold text-white fs-28">{{ number_format($totalPengaduan, 0, ',', '.') }}</h3>
							</div>
						</div>
					</div>
				</div>
			</div>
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

		<div class="row">
			<div class="col-xl-8 col-lg-7 mb-4">
				<div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
					<div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
						<h4 class="card-title text-dark fw-bold mb-0">Grafik Pengaduan Berdasarkan Kategori</h4>
						<span class="badge bg-light text-primary fw-medium px-3 py-2" style="border-radius: 30px;">
							<i class="fa fa-chart-bar me-1"></i> Data Realtime
						</span>
					</div>
					<div class="card-body">
						<div class="chart-wrapper" style="position: relative; height: 350px;">
							<canvas id="complaintsCategoryChart"></canvas>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-5 mb-4">
				<div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
					<div class="card-header border-0 pb-0">
						<h4 class="card-title text-dark fw-bold mb-0">Rating & Apresiasi</h4>
					</div>
					<div class="card-body d-flex flex-column justify-content-between">
						<div class="d-flex align-items-center mb-4">
							<div class="text-center me-4">
								<h1 class="rating-num mb-1">{{ number_format($averageRating, 1) }}</h1>
								<div class="rating-stars text-warning my-1">
									@php
										$wholeStars = floor($averageRating);
										$fraction = $averageRating - $wholeStars;
										$hasHalfStar = ($fraction >= 0.25 && $fraction < 0.75);
										$showFullForFraction = ($fraction >= 0.75);
									@endphp
									@for($i = 1; $i <= 5; $i++)
										@if($i <= $wholeStars)
											<i class="fas fa-star text-warning"></i>
										@elseif($i == $wholeStars + 1 && $hasHalfStar)
											<i class="fas fa-star-half-alt text-warning"></i>
										@elseif($i == $wholeStars + 1 && $showFullForFraction)
											<i class="fas fa-star text-warning"></i>
										@else
											<i class="far fa-star text-muted"></i>
										@endif
									@endfor
								</div>
								<p class="text-muted mb-0 fs-12 fw-medium">Rata-rata Rating</p>
							</div>
							<div class="flex-grow-1 border-start ps-4">
								<div class="d-flex align-items-center mb-2">
									<div class="bgl-danger text-danger p-2 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
										<i class="fa fa-heart fs-16"></i>
									</div>
									<div>
										<h5 class="mb-0 fw-bold text-dark fs-18">{{ $totalApresiasi }}</h5>
										<p class="text-muted mb-0 fs-11">Total Apresiasi Pelapor</p>
									</div>
								</div>
							</div>
						</div>

						<div class="rating-breakdown flex-grow-1 d-flex flex-column justify-content-center">
							@php
								$stars = [5, 4, 3, 2, 1];
								$gradients = [
									5 => 'linear-gradient(90deg, #28a745, #4cd137)',
									4 => 'linear-gradient(90deg, #17a2b8, #00d2d3)',
									3 => 'linear-gradient(90deg, #ffc107, #ffdd59)',
									2 => 'linear-gradient(90deg, #fd7e14, #ff9f43)',
									1 => 'linear-gradient(90deg, #dc3545, #ff7675)'
								];
							@endphp
							@foreach($stars as $star)
								@php
									$count = $ratingCountsFinal[$star] ?? 0;
									$percentage = $totalApresiasi > 0 ? ($count / $totalApresiasi) * 100 : 0;
								@endphp
								<div class="d-flex align-items-center mb-3">
									<span class="fs-12 text-dark fw-bold d-flex align-items-center" style="width: 75px;">
										{{ $star }} Bintang
									</span>
									<div class="progress flex-grow-1 mx-3" style="height: 10px; background-color: #f1f5f9; border-radius: 30px;">
										<div class="progress-bar progress-bar-glow" role="progressbar" 
											style="width: {{ $percentage }}%; background: {{ $gradients[$star] }}; border-radius: 30px;" 
											aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
										</div>
									</div>
									<span class="fs-12 text-muted fw-bold text-end" style="width: 30px;">
										{{ $count }}
									</span>
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById("complaintsCategoryChart").getContext("2d");
    
    var categoryNames = @json($categoryNames);
    var categoryCounts = @json($categoryCounts);

    if (categoryNames.length === 0) {
        // Fallback placeholder message if there's no category data
        ctx.font = "16px Poppins";
        ctx.fillStyle = "#94a3b8";
        ctx.textAlign = "center";
        ctx.fillText("Belum ada data pengaduan untuk ditampilkan.", ctx.canvas.width/2, ctx.canvas.height/2);
        return;
    }
    
    // Modern gradients matching the categories
    var colors = [
        ['rgba(30, 170, 231, 0.85)', 'rgba(30, 170, 231, 0.15)', '#1EAAE7'], // Blue
        ['rgba(43, 193, 85, 0.85)', 'rgba(43, 193, 85, 0.15)', '#2BC155'],   // Green
        ['rgba(255, 188, 17, 0.85)', 'rgba(255, 188, 17, 0.15)', '#FFBC11'], // Yellow
        ['rgba(242, 60, 60, 0.85)', 'rgba(242, 60, 60, 0.15)', '#F23C3C'],   // Red
        ['rgba(138, 43, 226, 0.85)', 'rgba(138, 43, 226, 0.15)', '#8A2BE2'], // Purple
        ['rgba(253, 126, 20, 0.85)', 'rgba(253, 126, 20, 0.15)', '#FD7E14']  // Orange
    ];
    
    var backgroundGradients = [];
    var hoverGradients = [];
    var borderColors = [];
    
    for (var i = 0; i < categoryNames.length; i++) {
        var c = colors[i % colors.length];
        
        // Create canvas gradients
        var bgGrad = ctx.createLinearGradient(0, 0, 0, 350);
        bgGrad.addColorStop(0, c[0]);
        bgGrad.addColorStop(1, c[1]);
        
        var hoverGrad = ctx.createLinearGradient(0, 0, 0, 350);
        hoverGrad.addColorStop(0, c[0].replace('0.85', '1.0'));
        hoverGrad.addColorStop(1, c[1].replace('0.15', '0.35'));
        
        backgroundGradients.push(bgGrad);
        hoverGradients.push(hoverGrad);
        borderColors.push(c[2]);
    }
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categoryNames,
            datasets: [{
                label: 'Jumlah Pengaduan',
                data: categoryCounts,
                backgroundColor: backgroundGradients,
                hoverBackgroundColor: hoverGradients,
                borderColor: borderColors,
                borderWidth: 1.5,
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    titleFont: {
                        family: 'Poppins',
                        weight: 'bold',
                        size: 13
                    },
                    bodyFont: {
                        family: 'Poppins',
                        size: 12
                    },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.raw + ' Pengaduan';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: {
                            family: 'Poppins',
                            size: 11,
                            weight: '500'
                        }
                    }
                },
                y: {
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: {
                            family: 'Poppins',
                            size: 11
                        },
                        stepSize: 1,
                        beginAtZero: true
                    }
                }
            }
        }
    });
});
</script>
@endsection
