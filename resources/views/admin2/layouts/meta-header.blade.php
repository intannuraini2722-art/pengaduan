<head>
	<!--Title-->
	<title>LaporMBG - Sistem Pengaduan Program Makan Bergizi Gratis</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<!-- MOBILE SPECIFIC -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<script>
		window.assetUrl = "{{ asset('') }}";
	</script>

	<!-- Favicon icon -->
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets3/images/favicon.png') }}">


	<link href="{{ asset('assets3/vendor/jqvmap/css/jqvmap.min.css') }}" rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('assets3/vendor/chartist/css/chartist.min.css') }}">
	<!-- Vectormap -->
	<link href="{{ asset('assets3/vendor/jqvmap/css/jqvmap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets3/vendor/owl-carousel/owl.carousel.css') }}" rel="stylesheet">
	<link class="main-css" href="{{ asset('assets3/css/style.css') }}" rel="stylesheet">
	
	@yield('styles')

	<style>
		/* Memastikan main wrapper memiliki tinggi minimal layar penuh */
		#main-wrapper {
			display: flex;
			flex-direction: column;
			min-height: 100vh;
		}

		/* Memastikan konten mengisi sisa layar agar footer tetap di bawah */
		.content-body {
			flex: 1;
			display: flex;
			flex-direction: column;
		}

		/* Memastikan footer utama berada di paling bawah */
		.footer {
			margin-top: auto;
		}

		/* Memastikan sidebar copyright berada di paling bawah menu kiri */
		.deznav-scroll {
			display: flex;
			flex-direction: column;
			height: 100%;
		}

		#menu {
			flex: 1;
		}

		.copyright {
			padding: 20px;
			margin-top: auto;
		}
	</style>

</head>