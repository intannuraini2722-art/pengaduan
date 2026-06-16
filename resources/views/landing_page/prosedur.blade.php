@extends('landing_page/layouts/layouts')

@section('content')
<!-- breadcrumb-area -->
<section class="breadcrumb__area breadcrumb__bg" data-background="assets/img/bg/breadcrumb_bg.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="breadcrumb__content">
                    <h2 class="title">About Us</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="breadcrumb__shape">
        <img src="assets/img/images/breadcrumb_shape01.png" alt="">
        <img src="assets/img/images/breadcrumb_shape02.png" alt="" class="rightToLeft">
        <img src="assets/img/images/breadcrumb_shape03.png" alt="">
        <img src="assets/img/images/breadcrumb_shape04.png" alt="">
        <img src="assets/img/images/breadcrumb_shape05.png" alt="" class="alltuchtopdown">
    </div>
</section>
<!-- breadcrumb-area-end -->
<!-- about-area -->
<section class="about__area-four">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-6 col-md-9 col-sm-10">
                <div class="about__img-wrap-four">
                    <img src="assets/img/images/inner_about01.jpg" alt="">
                    <img src="assets/img/images/inner_about02.jpg" alt="">
                    <div class="about__award-box">
                        <div class="icon">
                            <i class="flaticon-trophy"></i>
                        </div>
                        <div class="content">
                            <h2 class="title">15+</h2>
                            <p>World Best Agency <br> Award Got</p>
                        </div>
                    </div>
                    <div class="shape">
                        <img src="assets/img/images/inner_about_shape.jpg" alt="" class="alltuchtopdown">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about__content-four">
                    <div class="section-title mb-30">
                        <span class="sub-title">Simply Know About</span>
                        <h2 class="title">We Help Organizations To Make Ultimate Businesses Growth Success</h2>
                    </div>
                    <div class="about__content-inner-three">
                        <div class="about__list-box">
                            <ul class="list-wrap">
                                <li><i class="flaticon-arrow-button"></i>Medicare Advantage Plans</li>
                                <li><i class="flaticon-arrow-button"></i>Analysis & Research</li>
                                <li><i class="flaticon-arrow-button"></i>100% Secure Money Back</li>
                            </ul>
                        </div>
                        <div class="about__list-img-two">
                            <img src="assets/img/images/about_list_img02.png" alt="">
                        </div>
                    </div>
                    <p>We successfully cope with tasks of varying complexityprovide longerty term guarantees and regularly master new Practice Area technol ogiesOur portfolio includes dozen</p>
                    <a href="contact.html" class="btn">Contact With Us</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about-area-end -->
@endsection
