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
                        <h1>Contact Us</h1>
                    </div>
                    <h2 class="page-title">Contact Us</h2>
                    <ul class="page-switcher">
                        <li><a href={{route('home')}}>Home <i class="bi bi-caret-right"></i></a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ===============  breadcrumb area end =============== -->

<!-- ===============  Contact wrapper start =============== -->

<div class="contact-wrapper overflow-hidden">
    <div class="container pt-120 position-relative">
        <div class="background-title text-style-one">
            <h2>Contact Now</h2>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="contact-card mt-0">
                    <div class="contact-box-corner1">
                        <img src=={{asset('images/shapes/cornoer-shape1.png')}} alt="">
                    </div>
                    <div class="contact-box-corner2">
                        <img src={{asset('images/shapes/cornoer-shape2.png')}} alt="">
                    </div>
                    <div class="contact-icon">
                        <img src={{asset('images/icons/c-location.png')}} alt="">
                    </div>
                    <div class="contact-info">
                        <h3 class="contact-title">Event Locations</h3>
                        <a href="#">Plenary Hall Jakarta Convention Centre,</a>
                        <a href="#">Jl. Gatot Subroto No.1, RT.1/RW.3, Gelora, Kecamatan Tanah Abang,</a>
                        <a href="#">Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10270</a>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-box-corner1">
                        <img src={{asset('images/shapes/cornoer-shape1.png')}} alt="">
                    </div>
                    <div class="contact-box-corner2">
                        <img src={{asset('images/shapes/cornoer-shape2.png')}} alt="">
                    </div>
                    <div class="contact-icon">
                        <img src={{asset('images/icons/c-phone.png')}} alt="">
                    </div>
                    <div class="contact-info">
                        <h3 class="contact-title">Phone</h3>
                        <a href="tel:+6281299599986">SANTI +62 812 995 999 86</a>
                        <a href="tel:+6282308236131">CACA +62 823 082 361 31</a>
                        <a href="tel:+6282308236426">CUT +62 823 082 364 26</a>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-box-corner1">
                        <img src={{asset('images/shapes/cornoer-shape1.png')}} alt="">
                    </div>
                    <div class="contact-box-corner2">
                        <img src={{asset('images/shapes/cornoer-shape2.png')}} alt="">
                    </div>
                    <div class="contact-icon">
                        <img src={{asset('images/icons/c-massege.png')}} alt="">
                    </div>
                    <div class="contact-info">
                        <h3 class="contact-title">Email</h3>
                        <a href="mailto:info@halal-festival.id">info@halal-festival.id </a>
                    </div>
                </div>
            </div>
            <!--<div class="col-lg-6">
                <form action="#" id="contact-form">
                    <div class="contact-form-wrapper">
                        <h4 class="contact-form-title">Write a Message</h4>

                        <div class="primary-input-group">
                            <input type="text" id="name" placeholder="Your Name">
                        </div>
                        <div class="primary-input-group">
                            <input type="email" id="email" placeholder="Your Email">
                        </div>
                        <div class="primary-input-group">
                            <input type="tel" id="phone" placeholder="Your Phone">
                        </div>
                        <div class="primary-input-group">
                            <input type="text" id="subject" placeholder="Subject">
                        </div>
                        <div class="primary-input-group">
                            <textarea name="massege" id="message" cols="30" rows="7" placeholder="Write Message"></textarea>
                        </div>
                        <div class="submit-btn">
                            <button type="submit" class="primary-submit">Submit Now</button>
                        </div>
                    </div>
                </form>
            </div>-->
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="contact-map-wrap mt-120">
                <div class="mapouter">
                    <div class="gmap_canvas">
                        <iframe id="gmap_canvas" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3966.3786230273276!2d106.8077791!3d-6.2136948!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f7da4582a3a3%3A0xef33f58938b8c699!2sPlenary%20Hall%20Jakarta%20Convention%20Centre!5e0!3m2!1sid!2sid!4v1746695621407!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></a><br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===============  Contact wrapper end =============== -->
@endsection