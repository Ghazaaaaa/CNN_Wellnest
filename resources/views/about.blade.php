@extends('layouts.app')
@section('content')
<div class="about-wrapper mt-5">
    <!-- Section 1: About Wellnest Festival -->
    <div class="about-section" style="background:#36AFB2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="text-white p-3 p-md-4 p-lg-5">
                        <h4 class="fw-semibold mb-2 mb-md-3 text-white about-title">About</h4>
                        <h3 class="fw-semibold mb-3 mb-md-5 text-white about-title">Wellnest Festival</h3>
                        <div class="text-center mb-3 mb-md-5">
                            <img 
                                src="{{ asset('asset/about.png') }}" 
                                alt="Wellnest Festival" 
                                class="img-fluid about-image"
                            >
                        </div>
                        <p class="about-text text-white">
                            CNN Indonesia Wellnest Festival adalah platform wellness publik yang menghadirkan edukasi kesehatan holistik — tubuh,
                            pikiran, nutrisi, dan gaya hidup. Menggabungkan aktivitas interaktif, pengalaman inspiratif, dan konten edukatif
                            dalam satu ruang bersama. Inisiatif ini menjadi wujud komitmen CNN Indonesia dalam memperluas literasi kesehatan
                            keluarga melalui event engagement dan penguatan multi-platform content.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Section 2: Why Does This Festival Matter -->
    <div class="about-section" style="background:#FFFFFF">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="p-3 p-md-4 p-lg-5">
                        <h4 class="fw-semibold mb-2 mb-md-3 why-title">WHY DOES THIS FESTIVAL</h4>
                        <h3 class="fw-semibold mb-3 mb-md-5 why-title">MATTER NOW?</h3>
                        <div class="text-center mb-3 mb-md-5">
                            <img 
                                src="{{ asset('asset/wellnest.png') }}" 
                                alt="Why Wellnest Festival Matters" 
                                class="img-fluid about-image"
                            >
                        </div>
                        <p class="about-text-alt">
                            Masyarakat kini menuntut kesehatan yang lebih holistik: fisik, mental, nutrisi, hingga gaya hidup. Keluarga muda dan perempuan urban mencari ruang publik yang memberi panduan dan pengalaman wellness yang relevan. Di saat yang sama, brand membutuhkan platform kredibel untuk edukasi dan engagement. Wellnest Festival hadir menjawab kebutuhan publik dan brand pada momentum ketika wellness menjadi kebutuhan utama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Section Background Full Width */
    .about-section {
        width: 100%;
        padding: 2rem 0;
    }
    
    /* Remove default margin */
    .about-wrapper {
        margin-top: 0 !important;
    }
    
    /* Title Styles */
    .about-title {
        font-size: clamp(24px, 5vw, 40px);
    }
    
    .why-title {
        font-size: clamp(24px, 5vw, 40px);
        color: #36AFB2;
    }
    
    /* Image Styles */
    .about-image {
        max-width: 100%;
        width: 100%;
        border-radius: 20px;
        height: auto;
    }
    
    /* Text Styles */
    .about-text {
        font-size: clamp(16px, 2.5vw, 26px);
        line-height: 1.8;
        text-align: justify;
    }
    
    .about-text-alt {
        font-size: clamp(16px, 2.5vw, 26px);
        color: #36AFB2;
        line-height: 1.8;
        text-align: justify;
    }
    
    /* Desktop specific */
    @media (min-width: 768px) {
        .about-section {
            padding: 3rem 0;
        }
        
        .about-text,
        .about-text-alt {
            line-height: 2.2;
        }
        
        .about-image {
            max-width: 600px;
        }
    }
    
    /* Mobile specific */
    @media (max-width: 767px) {
        .about-text,
        .about-text-alt {
            text-align: left;
        }
    }
</style>
@endsection