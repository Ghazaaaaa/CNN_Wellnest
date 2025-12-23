@extends('layouts.app')

@section('title')
Indonesia International Halal Festival
@endsection

@section('content')
<div class="main-slider-wrapper gray-300 pt-100">

    <!-- ===============  hero area start  =============== -->

    @include('swiper-hero-two-slider')

    <!-- ===============  hero area end  =============== -->


    <!-- ===============  Event area start  =============== -->
    <div class="event-style-two pt-110 position-relative">
        <div class="watermark-bg mt-110">
            <img src={{asset('images/background-texts/event-bg2.png')}} alt="" class="img-fluid">
        </div>
        <div class="container">
            <div class="row">
                <div class="section-head-style-two">
                    <h5>Event</h5>
                    <h3>Upcoming <span>Event</span></h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="event-category-buttons ">
                        <ul class="nav nav-pills mb-3" id="events-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-tab1" data-bs-toggle="pill" data-bs-target="#pills-event1" type="button" role="tab" aria-controls="pills-event1" aria-selected="true">TALKSHOW & SPEAKERS </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-tab2" data-bs-toggle="pill" data-bs-target="#pills-event2" type="button" role="tab" aria-controls="pills-event2" aria-selected="false">PERFORMANCES </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-tab3" data-bs-toggle="pill" data-bs-target="#pills-event3" type="button" role="tab" aria-controls="pills-event3" aria-selected="false">BUSINESS & MARKET </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-tab4" data-bs-toggle="pill" data-bs-target="#pills-event4" type="button" role="tab" aria-controls="pills-event4" aria-selected="false">FUN GAME & COMPETITIONS </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="all-event-cards">
                        <div class="tab-content" id="events-tabContent">

                            <div class="tab-pane fade show active" id="pills-event1" role="tabpanel" aria-labelledby="pills-tab1">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md13.png')}} alt="">

                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 20, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Babe Haikal. Kepala BPJPH Republik Indonesia.</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--<div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-perry_warijoyo_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 09, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">PERRY WARJIYO. Gubernur Bank Indonesia</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-hery_gunardi_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 09, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">HERY GUNARDI. Direktur utama BSI</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>-->
                                </div>
                            </div>


                            <div class="tab-pane fade" id="pills-event2" role="tabpanel" aria-labelledby="pills-tab2">
                                <div class="row">

                                    <!--<div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-pashion_show_370_230.png')}} alt="">

                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 21, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Fashion Show.</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>-->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/el-corona_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">EL CORONA</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/raim_laode_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 20, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">RAIM LAODE</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-fabio_asher_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 21, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">FABIO ASHER</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--<div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/musisi_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Musisi Dalam Negeri</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>-->

                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/nasaruddin_umar_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 21, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">NASARUDDIN UMAR</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/dennis-lim_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">DENNIS LIM</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/hilman-fauzi-1_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 20, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">HILMAN FAUZI</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade" id="pills-event3" role="tabpanel" aria-labelledby="pills-tab3">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-bpjph_booth_370_230.png')}} alt="">

                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Klinik Halal</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-business_matching_370_230.png')}} alt="">

                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Business Matching</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-pameran_booth_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Booth Pameran </a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-pashion_show_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Fashion Show</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="pills-event4" role="tabpanel" aria-labelledby="pills-tab4">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-photo_booth_370_230.png')}} alt="">

                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Photo Booth</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-fun_zone_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Fun Zone</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/speaker/sp-games_370_230.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall Jakarta Convention Centre (JCC), Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Game</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===============  Event area end  =============== -->

    <!-- ===============  Recent schedule start  =============== -->
    @include('recent-schedule')
    <!-- ===============  Recent schedule end  =============== -->
    @include('speaker-area')

    @include('venue-area')
    @include('sponsors')
    @endsection