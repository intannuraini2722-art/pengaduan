<!-- Sidebar start/Menu Kiri -->
<div class="deznav">
	<div class="deznav-scroll">
		<ul class="metismenu" id="menu">
			@if(auth()->user()->role == 'admin')
			<li class="{{ request()->is('admin2/dashboard*') ? 'mm-active' : '' }}">
				<a href="{{ route('admin2.dashboard') }}" aria-expanded="false">
					<i class="fas fa-tachometer-alt"></i>
					<span class="nav-text">Dashboard</span>
				</a>
			</li>
            <li class="{{ request()->is('admin2/masterdata*') ? 'mm-active' : '' }}">
				<a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
					<i class="fas fa-database"></i>
					<span class="nav-text">Master Data</span>
				</a>
                <ul aria-expanded="false">
					<li><a href="{{ route('admin2.lokasi.tampil') }}">Data Lokasi Distribusi</a></li>
					<li><a href="{{ route('admin2.kategori.tampil') }}">Data Kategori</a></li>
                    <li><a href="{{ route('admin2.petugas.tampil') }}">Data Petugas</a></li>
					<li><a href="{{ route('admin2.pelapor.tampil') }}">Data Pelapor</a></li>
				</ul>
			</li>
			<li class="{{ request()->is('admin2/pengaduan*') ? 'mm-active' : '' }}">
				<a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
					<i class="fas fa-exclamation-circle"></i>
					<span class="nav-text">Pengaduan</span>
				</a>
                <ul aria-expanded="false">
					<li><a href="{{ route('admin2.pengaduan.tampil') }}">Data Pengaduan</a></li>
                    <li><a href="{{ route('admin2.riwayat.tampil') }}">Riwayat</a></li>
				</ul>
			</li>
			<li class="{{ request()->is('admin2/saran*') ? 'mm-active' : '' }}">
				<a href="{{ route('admin2.saran.tampil') }}" aria-expanded="false">
					<i class="fas fa-comments"></i>
					<span class="nav-text">Data Saran</span>
				</a>
			</li>
            <li class="{{ request()->is('admin2/laporan*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin2.laporan.tampil') }}" aria-expanded="false">
                    <i class="fas fa-chart-line"></i>
                    <span class="nav-text">Laporan</span>
                </a>
            </li>
            <li class="{{ request()->is('admin2/sistem*') ? 'mm-active' : '' }}">
                <a href="page-error-404.html" class="ai-icon has-arrow" aria-expanded="false">
                    <i class="fas fa-cog"></i>
                    <span class="nav-text">Sistem</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="widget-card.html">Notifikasi</a></li>
                    <li><a href="widget-chart.html">Chart</a></li>
                </ul>
            </li>
			@elseif(auth()->user()->role == 'pengguna')
			<li class="{{ request()->is('admin2/pengguna/dashboard*') ? 'mm-active' : '' }}">
				<a href="{{ route('pengguna.dashboard') }}" aria-expanded="false">
					<i class="fas fa-tachometer-alt"></i>
					<span class="nav-text">Dashboard </span>
				</a>
			</li>
            <li class="{{ request()->is('admin2/pengguna/lapor*') ? 'mm-active' : '' }}">
				<a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
					<i class="fas fa-exclamation-circle"></i>
					<span class="nav-text">Pengaduan</span>
				</a>
                <ul aria-expanded="false">
					<li><a href="{{ route('pengguna.input_pengaduan') }}">Input Pengaduan</a></li>
                    <li><a href="{{ route('pengguna.history') }}">Riwayat</a></li>
				</ul>
			</li>
            <li class="{{ request()->is('admin2/pengguna/saran*') ? 'mm-active' : '' }}">
				<a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
					<i class="fas fa-comments"></i>
					<span class="nav-text">Saran</span>
				</a>
                <ul aria-expanded="false">
					<li><a href="{{ route('pengguna.input_saran') }}">Input Saran</a></li>
                    <li><a href="{{ route('pengguna.riwayat') }}">Riwayat</a></li>
				</ul>
			</li>
			@endif
		</ul>

		<div class="copyright">
			<p><strong>LaporMBG Admin Dashboard</strong> © 2026 All Rights Reserved</p>
		</div>
	</div>
</div>
<!-- Sidebar end/Akhir Menu Kiri -->
