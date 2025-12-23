@extends('layouts.app')

@section('title')
Indonesia International Halal Festival
@endsection

@section('content')
<!-- ===============  breadcrumb area start =============== -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <div class="page-outlined-text">
                        <h1>Event</h1>
                    </div>
                    <h2 class="page-title">Popular Event</h2>
                    <ul class="page-switcher">
                        <li><a href="index.html">Home <i class="bi bi-caret-right"></i></a></li>
                        <li>Popular Event</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ===============  breadcrumb area end =============== -->

<!-- ===============  Event Area start  =============== -->
<div class="event-area ">
    <div class="container position-relative pt-110">
        <div class="row">
            <div class="col-lg-12">
                <div class="background-title text-style-one">
                    <h2>Business</h2>
                </div>
                <div class="section-head">
                    <h3>Popular Event</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="event-category-buttons">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-tab1" data-bs-toggle="pill" data-bs-target="#pills-event1" type="button" role="tab" aria-controls="pills-event1" aria-selected="true">Exhibition <span>10</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-tab2" data-bs-toggle="pill" data-bs-target="#pills-event2" type="button" role="tab" aria-controls="pills-event2" aria-selected="false">Coaching Clinic <span>10</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-tab3" data-bs-toggle="pill" data-bs-target="#pills-event3" type="button" role="tab" aria-controls="pills-event3" aria-selected="false">Business Matching <span>10</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-tab4" data-bs-toggle="pill" data-bs-target="#pills-event4" type="button" role="tab" aria-controls="pills-event4" aria-selected="false">Talkshow & Kajian<span>10</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-tab5" data-bs-toggle="pill" data-bs-target="#pills-event5" type="button" role="tab" aria-controls="pills-event5" aria-selected="false">Entertainment <span>10</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-tab6" data-bs-toggle="pill" data-bs-target="#pills-event6" type="button" role="tab" aria-controls="pills-event6" aria-selected="false">Fashion Show <span>10</span></button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="all-event-cards">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-event1" role="tabpanel" aria-labelledby="pills-tab1">
                            <div class="row">

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-pameran_booth_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-event2" role="tabpanel" aria-labelledby="pills-tab2">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-business_matching_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Media companies need to better one then educate advertisers.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>

                        </div>
                        <div class="tab-pane fade" id="pills-event3" role="tabpanel" aria-labelledby="pills-tab3">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-business_matching_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Media companies need to better one then educate advertisers.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-event4" role="tabpanel" aria-labelledby="pills-tab4">
                            <div class="row">

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/seminar_1.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/nasaruddin_umar_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>NASARUDDIN UMAR</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/hilman-fauzi-1_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>HILMAN FAUZI</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/dennis-lim_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>DENNIS LIM</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-event5" role="tabpanel" aria-labelledby="pills-tab5">
                            <div class="row">

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/el-corona_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>EL CORONA</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Media companies need to better one then educate advertisers.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/raim_laode_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>RAIM LAODE</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href={{route('visitor.index')}}>companies share strategies to Then capture audiences on mobile.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-fabio_asher_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>FABIO ASHER</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-games_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-fun_zone_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Media companies need to better one then educate advertisers.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-photo_booth_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">companies share strategies to Then capture audiences on mobile.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>


                        </div>
                        <div class="tab-pane fade" id="pills-event6" role="tabpanel" aria-labelledby="pills-tab6">

                            <div class="row">
                                <div class="col-lg-4 col-md-6 wow fadeInUp animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                    <div class="event-card-md">
                                        <div class="event-thumb">
                                            <img src={{asset('images/speaker/sp-pashion_show_370_230.png')}} alt="">
                                            <div class="event-lavel">
                                                <i class="bi bi-diagram-3"></i> <span>Availability</span>
                                            </div>
                                        </div>

                                        <div class="event-content">
                                            <div class="event-info">
                                                <div class="event-date"><a href="#"> <i class="bi bi-calendar2-week"></i> June 20-22, 2025</a></div>
                                                <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Plenary Hall, JICC</a></div>
                                            </div>
                                            <!--<h5 class="event-title"><a href="event-details.html">Proactive transformation requires embrace of technology.</a></h5>-->

                                            <div class="event-bottom">
                                                <div class="event-readme">
                                                    <a href={{route('visitor.index')}}>Book Now</a>
                                                </div>

                                                <div class="event-share-icons">
                                                    <ul class="share-options">
                                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                    </ul>
                                                    <div class="share-btn"><i class="bi bi-share"></i></div>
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
</div>
<!-- ===============  Event Area end  =============== -->

@endsection