D:\CNN Indonesia\Project\Wellnest-Festival-v2\resources\views\index.blade.php


@extends('layouts.app')

@section('title')
Indonesia International Halal Festival
@endsection

@section('content')
<div class="content-wrapper mx-auto py-4">

    <!-- Hero Section -->
    <div class="main-slider-wrapper pt-5">
        <div class="d-flex justify-content-center pt-4">
            @include('swiper-hero-two-slider')
        </div>
    </div>

    <!-- Upcoming Event Section -->
    <div class="upcoming-event-section d-flex">
        <div class="container px-3 px-md-5">
            <h4 class="mb-4 fw-bold" style="color: #1AA7A1; font-size: 2rem;">
                Upcoming Event
            </h4>

            <div class="d-flex flex-column align-items-center gap-4">
                @foreach ([ 
                    ['event-bg-1.png', 'Brand Exhibition & <br> Interactive Showcase'],
                    ['event-bg-2.png', 'Wellness Experience'],
                    ['event-bg-3.png', 'Family & Creative Zone']
                ] as [$img, $title])
                
                <div class="card text-white border-0 rounded-5 shadow-lg position-relative w-100 overflow-hidden"
                     style="
                        height: 320px;
                        background: url('{{ asset('images/event/' . $img) }}') center/cover no-repeat;
                     ">
                    
                    <!-- Overlay hitam -->
                    <div class="overlay position-absolute top-0 start-0 w-100 h-100"
                         style="background: rgba(0, 0, 0, 0.4);"></div>

                    <!-- Teks di tengah -->
                    <div class="position-relative z-2 d-flex align-items-center justify-content-center h-100">
                        <h5 class="fw-bold text-center mb-0" style="color: #ffffff !important;">{!! $title !!}</h5>
                    </div>
                </div>

                @endforeach
            </div>
        </div>
    </div>

</div>

@include('recent-schedule')
@include('speaker-area')
@include('venue-area')
@include('sponsors')
@endsection