@extends('landing_page/layouts/layouts')

@section('content')
    <style>
        /* Responsive overrides for Banner Area */
        @media (max-width: 1199.98px) {
            .banner__bg-two {
                min-height: 600px !important;
                padding: 150px 0 80px !important;
            }
            .banner__content-two .title {
                font-size: 46px !important;
            }
        }
        @media (max-width: 991.98px) {
            .banner__bg-two {
                min-height: 480px !important;
                padding: 120px 0 70px !important;
            }
            .banner__content-two .title {
                font-size: 36px !important;
            }
            .banner__content-two p {
                margin-left: auto;
                margin-right: auto;
            }
        }
        @media (max-width: 575.98px) {
            .banner__bg-two {
                min-height: 380px !important;
                padding: 100px 0 50px !important;
                background-position: 70% center !important;
            }
            .banner__content-two .title {
                font-size: 26px !important;
                line-height: 1.25 !important;
            }
            .banner__content-two p {
                font-size: 14px !important;
                margin-bottom: 20px !important;
                line-height: 1.4 !important;
            }
            .banner__shape-two {
                display: none !important;
            }
        }
        /* Style for FontAwesome inside service & tab icons */
        .services__icon-three i,
        .nav-tabs .nav-link i {
            font-size: 32px;
            vertical-align: middle;
            margin-right: 5px;
        }
        .services__icon-three i {
            font-size: 40px;
            color: var(--tg-theme-primary);
        }
        .services__item-three:hover .services__icon-three i {
            color: #fff;
            transition: all 0.3s ease-in-out;
        }
    </style>

    <!-- banner-area -->
    <section class="banner__area-two banner__bg-two" data-background="assets/img/banner/background.png">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="banner__content-two">
                        <h2 class="title" data-aos="fade-up" data-aos-delay="100">Layanan Pengaduan <span>Kualitas Program MBG</span></h2>
                        <p data-aos="fade-up" data-aos-delay="300">Sarana penyampaian pengaduan terkait kualitas distribusi makanan bergizi secara cepat, transparan, dan terintegrasi.</p>
                        <a href="{{ route('login') }}" class="btn border-btn" data-aos="fade-up" data-aos-delay="600">Lapor!</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="banner__shape-two">
            <img src="assets/img/banner/h3_banner_shape01.png" alt="" class="heartbeat">
        </div>
    </section>
    <!-- banner-area-end -->
    <!-- services-area -->
    <section class="services__area-three services__bg-three" data-background="assets/img/bg/h3_services_bg.jpg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title white-title text-center mb-50 tg-heading-subheading animation-style3">
                        <span class="sub-title">ALUR PELAYANAN</span>
                        <h2 class="title tg-element-title">3 Langkah Mudah Melaporkan Aduan Anda</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center gutter-24">
                <div class="col-lg-4 col-md-6">
                    <div class="services__item-three">
                        <div class="services__item-top">
                            <div class="services__icon-three">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="services__item-top-title">
                                <h2 class="title">1. Pilih Kategori & Isi Laporan</h2>
                            </div>
                        </div>
                        <div class="services__content-three">
                            <p>Pahami deskripsi pada setiap kategori. Tulis pengaduan Anda dengan jelas dan lampirkan bukti foto.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="services__item-three">
                        <div class="services__item-top">
                            <div class="services__icon-three">
                                <i class="fas fa-search"></i>
                            </div>
                            <div class="services__top-title">
                                <h2 class="title">2. Proses Verifikasi</h2>
                            </div>
                        </div>
                        <div class="services__content-three">
                            <p>Pengaduan Anda akan ditinjau and diverifikasi oleh pengelola untuk ditindaklanjuti.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="services__item-three">
                        <div class="services__item-top">
                            <div class="services__icon-three">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="services__top-title">
                                <h2 class="title">3. Tindak Lanjut & Selesai</h2>
                            </div>
                        </div>
                        <div class="services__content-three">
                            <p>Anda akan mendapatkan notifikasi perkembangan pengaduan secara berkala. Anda dapat memantau progresnya di halaman history.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- services-area-end -->
    <section class="pricing__area pricing__bg" data-background="assets/img/bg/pricing_bg.jpg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section-title text-center mb-30 tg-heading-subheading animation-style3">
                        <span class="sub-title">Flexible Pricing Plan</span>
                        <h2 class="title tg-element-title">Kategori Pengaduan</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="services__tab-wrap">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="health-tab" data-bs-toggle="tab" data-bs-target="#health-tab-pane" type="button" role="tab" aria-controls="health-tab-pane" aria-selected="true"><i class="fas fa-utensils"></i> Rasa & Kematangan</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="travel-tab" data-bs-toggle="tab" data-bs-target="#travel-tab-pane" type="button" role="tab" aria-controls="travel-tab-pane" aria-selected="false"><i class="fas fa-shield-alt"></i>Keamanan Pangan & Higienitas</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="cargo-tab" data-bs-toggle="tab" data-bs-target="#cargo-tab-pane" type="button" role="tab" aria-controls="cargo-tab-pane" aria-selected="false"><i class="fas fa-shipping-fast"></i>Kualitas Layanan</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="health-tab-pane" role="tabpanel" aria-labelledby="health-tab" tabindex="0">
                                <div class="services__item-four shine-animate-item">
                                    <div class="services__content-four">
                                        <h2 class="title">Rasa & Kematangan</h2>
                                        <p></p>
                                        <div class="about__list-box">
                                            <ul class="list-wrap">
                                                <li><i class="fas fa-check"></i>Rasa: <p>Terlalu asin, hambar, terlalu pedas, atau rasa yang aneh (getir/pahit)</p></li>
                                                <li><i class="fas fa-check"></i>Aroma: <p>Bau amis (pada ikan/telur), bau tengik (pada minyak/gorengan), bau tidak sedap lainnya.</p></li>
                                                <li><i class="fas fa-check"></i>Tekstur: <p>Nasi mentah/keras, terlalu lembek, daging alot, gorengan yang sudah melempem atau tekstur yang tidak normal</p></li>
                                                <li><i class="fas fa-check"></i>Warna: <p>Warna pucat, terlihat kurang menarik, atau warna yang tidak wajar pada makanan (misal menghitam/gosong).</p></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="travel-tab-pane" role="tabpanel" aria-labelledby="travel-tab" tabindex="0">
                                <div class="services__item-four shine-animate-item">
                                    <div class="services__content-four">
                                        <h2 class="title"><a href="javascript:void(0)">Keamanan Pangan & Higienitas</a></h2>
                                        <p>Kondisi fisik dan kebersihan makanan serta wadahnya.</p>
                                        <div class="about__list-box">
                                            <ul class="list-wrap">
                                                <li><i class="fas fa-check"></i>Kondisi Makanan: <p>Makanan basi/berlendir, berjamur, atau adanya benda asing (rambut, kerikil, potongan plastik, serangga, dll).</p></li>
                                                <li><i class="fas fa-check"></i>Higienitas Wadah: <p>Wadah ompreng makanan kotor atau berbau tidak sedap, serta kemasan yang rusak.</p></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="cargo-tab-pane" role="tabpanel" aria-labelledby="cargo-tab" tabindex="0">
                                <div class="services__item-four shine-animate-item">
                                    <div class="services__content-four">
                                        <h2 class="title"><a href="javascript:void(0)">Kualitas Layanan</a></h2>
                                        <p>Ketepatan waktu dan pelayanan dari pihak distributor makanan.</p>
                                        <div class="about__list-box">
                                            <ul class="list-wrap">
                                                <li><i class="fas fa-check"></i>Ketepatan Waktu: <p>Makanan yang didistribusikan datang terlambat.</p></li>
                                                <li><i class="fas fa-check"></i>Sikap Driver: <p>Driver kurang ramah, tidak sopan, atau sikap kurang menyenangkan lainnya saat mengantar.</p></li>
                                                <li><i class="fas fa-check"></i>Pengambilan Ompreng: <p>Proses pengambilan kembali wadah ompreng oleh driver memakan waktu terlalu lama atau terlambat diambil.</p></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pricing__shape-wrap">
            <img src="assets/img/images/pricing_shape01.png" alt="" data-aos="fade-right" data-aos-delay="400">
            <img src="assets/img/images/pricing_shape02.png" alt="" data-aos="fade-left" data-aos-delay="400">
        </div>
    </section>
 @endsection