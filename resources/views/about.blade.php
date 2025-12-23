@extends('layouts.app')
@section('title')
Indonesia International Halal Festival
@endsection


@section('styles')

@endsection


@section('content')

<!-- ===============  breadcrumb area start =============== -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <div class="page-outlined-text">
                        <h1>about event</h1>
                    </div>
                    <h2 class="page-title">About Event</h2>
                    <ul class="page-switcher">
                        <li><a href="index.html">Home <i class="bi bi-caret-right"></i></a></li>
                        <li>About Event</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ===============  breadcrumb area end =============== -->


<!-- =============== About wrapper start =============== -->
<div class="about-wrapper mt-96">
    <div class="container">
        <div class="about-company">
            <div class="row">
                <div class="col-lg-6">
                    <div class="company-info">
                        <h5>About</h5>
                        <h2>Indonesia International Halal Festifal.</h2>
                        <p>BADAN PENYELENGARA JAMINAN PRODUK HALAL OR BPJPH IN COLLABORATION WITH CNN INDONESIA CREATED THE HALAL EXPO EVENT. THIS EVENT IS SET TO INVIGORATE THE HALAL ECOSYSTEM IN INDONESIA BY UNITING INDUSTRY LEADERS/ SCHOLARS,\ AND THE COMMUNITY IN A COLLABORATIVE SPACE FOR KNOWLEDGE SHARING AND INNOVATION// ATTENDEES CAN LOOK FORWARD TO AN ARRAY OF ENGAGING ACTIVITIES CRAFTED TO DEEPEN THEIR UNDERSTANDING OF HALAL PRODUCTS AND THE INTRICACIES OF THE CERTIFICATION PROCESS</p>

                        <div class="row">
                            <div class="col-sm-4 col-6">
                                <div class="about-infobox">
                                    <div class="info-icon">
                                        <img src={{asset('images/icons/speaker-sm.png')}} alt="">
                                    </div>
                                    <div class="info-content">
                                        <h3>100+</h3>
                                        <h6>Speaker</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-6">
                                <div class="about-infobox">
                                    <div class="info-icon">
                                        <img src={{asset('images/icons/event-sm.png')}} alt="">
                                    </div>
                                    <div class="info-content">
                                        <h3>400+</h3>
                                        <h6>Event</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-6">
                                <div class="about-infobox">
                                    <div class="info-icon">
                                        <img src={{asset('images/icons/sed-sm.png')}} alt="">
                                    </div>
                                    <div class="info-content">
                                        <h3>100+</h3>
                                        <h6>Schedule</h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--<div class="about-more-btn">
                            <a href="#" class="primary-btn-fill">Read More</a>
                        </div>-->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="company-mini-gallary">
                        <div class="Gallary-item1 Gallary-item">
                            <img src={{asset('images/about/a-mini1_260_146.png')}} alt="" class="img-fluid">
                        </div>
                        <div class="Gallary-item2 Gallary-item">
                            <img src={{asset('images/about/a-mini2_260_146.png')}} alt="" class="img-fluid">
                        </div>
                        <div class="Gallary-item3 Gallary-item Gallary-video">
                            <img src={{asset('images/about/a-mini-video_260_375.png')}} alt="" class="img-fluid">

                            <div class="video-icon">
                                <a data-fancybox href="https://www.youtube.com/watch?v=_sI_Ps7JSEk" class="video-popup"><img src="assets/images/shapes/play-btn.png" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="company-feature mt-96">
            <div class="row">
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="company-feature-box">
                                <div class="feature-icon">
                                    <img src={{asset('images/icons/speaker-md.png')}} alt="">
                                </div>
                                <h5>Menemukan inovasi terbaru dalam industri halal</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="company-feature-box">
                                <div class="feature-icon">
                                    <img src={{asset('images/icons/sound-md.png')}} alt="">
                                </div>
                                <h5>Ajang untuk menjalin kerja sama dan kolaborasi antara pelaku bisnis</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="company-feature-box">
                                <div class="feature-icon">
                                    <img src={{asset('images/icons/gaust-md.png')}} alt="">
                                </div>
                                <h5>Bertemu pelanggan yang tertarik dengan produk dan layanan yang ditawarkan</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="company-feature-box">
                                <div class="feature-icon">
                                    <img src={{asset('images/icons/speaker-md.png')}} alt="">
                                </div>
                                <h5>Menjadi platform untuk menemukan tren pasar baru</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="feature-info">
                        <h5>Why Choose us</h5>
                        <h2>We have any events.</h2>
                        <h5>Exhibition.</h5>
                        <p>Pameran produk halal mulai dari makanan minuman, skin care dan kosmetik, travel serta Obat dan Vitamin.</p>
                        <h5>Coaching Clinic.</h5>
                        <p>program intensif yang dirancang untuk memberikan panduan komprehensif dan praktis bagi para pelaku usaha, khususnya UMKM, dalam memahami dan menerapkan sistem jaminan produk halal (SJPH). Program ini bertujuan untuk meningkatkan kesadaran akan pentingnya sertifikasi halal, memberikan pengetahuan mendalam mengenai persyaratan dan proses sertifikasi halal.</p>
                        <h5>Business Matching.</h5>
                        <p>Business Matching menjadi pusat pertemuan yang menghubungkan produsen Internasional dengan para pembeli ataupun importir lokal.
                            Produk dari produsen yang akan masuk indonesia tentunya harus mendapatkan sertifikasi halal dari BPJPH untuk menjamin kelayakan produk untuk seluruh warga indonesia.</p>
                        <h5>Seminar.</h5>
                        <p>Memberikan solusi dan strategi bagi pelaku usaha untuk meningkatkan daya saing produk halal di pasar global.</p>
                        <h5>Kajian.</h5>
                        <p>Kajian Bersama Hanan Attaki.</p>
                        <h5>Entertainment.</h5>
                        <p>Mendatangkan musisi ternama di Indonesia untuk seluruh pengunjung Indonesia Halal Expo.</p>

                        <!--<div class="feature-list row ">
                            <div class="col-xl-4 col-sm-6">
                                <div class="single-feature"><i class="bi bi-check"></i> <span>Free Certificate</span></div>
                            </div>
                            <div class="col-xl-4 col-sm-6">
                                <div class="single-feature"><i class="bi bi-check"></i> <span>Conference Lunch</span></div>
                            </div>
                            <div class="col-xl-4 col-sm-6">
                                <div class="single-feature"><i class="bi bi-check"></i> <span>Conference Snaks</span></div>
                            </div>
                            <div class="col-xl-4 col-sm-6">
                                <div class="single-feature"><i class="bi bi-check"></i> <span>24/7 Support </span></div>
                            </div>
                            <div class="col-xl-4 col-sm-6">
                                <div class="single-feature"><i class="bi bi-check"></i> <span>All Type Event</span></div>
                            </div>
                        </div>-->

                    </div>
                </div>
            </div>
        </div>

        <!--<div class="about-history position-relative mt-120">
                <h3 class="float-title position-absolute">Exhibition Story</h3>
                <div class="qoute-icon position-absolute"><img src="assets/images/icons/qoute-icon.png" alt=""></div>
                <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque, posuere in est. Suspendisse bibendum vestibulum elit eu placerat. In ut ipsum in odio euismod tincidunt non lacinia nunc. Donec ligula augue, mattis eu varius ac, tempus vel ex. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nam viverra porttitor urna, quis ultricies turpis euismod et. Ut sapien quam, iaculis eu purus at, egestas pharetra nisi. Cras tristique.</p>
                <p>mauris convallis molestie lacinia, orci massa lobortis felis, at auctor ipsum leo sit amet diam. Donec vel euismod erat, at gravida metus. Quisque nunc quam, pretium ornare tristique sed, porttitor id dolor.Nulla nisl tellus, hendrerit nec dignissim pellentesque, posuere in est. Suspendisse bibendum vestibulum elit eu placerat. In ut ipsum in odio euismod tincidunt non lacinia nunc. Donec ligula augue, mattis eu varius ac, tempus vel ex. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nam viverra porttitor urna, quis ultricies turpis euismod et. Ut sapien quam Nulla nisl tellus, hendrerit nec dignissim.</p>
            </div>-->
    </div>
</div>
<!-- =============== About wrapper end =============== -->



<!-- ===============  achievement area start  =============== -->
<!--<div class="achievement-area pt-120">
                <div class="achievement-overlay">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 com-sm-6">
                                <div class="single-achievement">
                                    <div class="achievement-icon">
                                        <img src="assets/images/icons/speaker.png" alt="">
                                    </div>
                                    <h2><span class="number">150</span>+</h2>
                                    <h5>Best Speaker</h5>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 com-sm-6">
                                <div class="single-achievement">
                                    <div class="achievement-icon">
                                        <img src="assets/images/icons/calander.png" alt="">
                                    </div>
                                    <h2><span class="number">300</span>+</h2>
                                    <h5>Ideal Event</h5>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 com-sm-6">
                                <div class="single-achievement">
                                    <div class="achievement-icon">
                                        <img src="assets/images/icons/schedule.png" alt="">
                                    </div>
                                    <h2><span class="number">500</span>+</h2>
                                    <h5>New Schedule</h5>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 com-sm-6">
                                <div class="single-achievement">
                                    <div class="achievement-icon">
                                        <img src="assets/images/icons/people.png" alt="">
                                    </div>
                                    <h2><span class="number">700</span>+</h2>
                                    <h5>Participants</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>-->
<!-- ===============  achievement area end  =============== -->

@endsection