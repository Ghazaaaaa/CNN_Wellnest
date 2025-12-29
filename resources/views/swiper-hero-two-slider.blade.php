<!-- ===============  Hero style two start =============== -->
<div class="hero-section w-100"
     style="width: 100%; height: 100%;">

    <div class="d-flex flex-column justify-content-center align-items-center text-center text-md-start py-5"
         style="width: 100%;">
        
        <div class=" bg-dark bg-opacity-75 text-white shadow-lg p-4 p-md-5 w-100"
             style="
                min-height: 350px;
                background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                url('{{ asset('images/backgrounds/event-bg.png') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
             ">

            <div class="container px-4 px-md-5 py-3">
                <h1 class="fw-bold mb-2">Wellnest Festival</h1>

                <div class="text-uppercase small opacity-75">
                    SOUTH QUARTER – DOME AREA
                </div>

                <div class="fw-semibold mb-4">
                    29–30 JANUARI 2026
                </div>

                <div class="d-flex justify-content-center justify-content-md-start gap-4 mb-4">
                    <div>
                        <div class="fs-2 fw-bold" id="days_h2">12</div>
                        <div class="small opacity-75">Days</div>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold" id="hours_h2">08</div>
                        <div class="small opacity-75">Hours</div>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold" id="minutes_h2">45</div>
                        <div class="small opacity-75">Minutes</div>
                    </div>
                </div>

                <div class="text-start">
                    <a href="{{ route('visitor.index') }}"
                       class="btn btn-primary rounded-pill px-3 py-1 fw-semibold"
                       style="font-size: 0.9rem;">
                        Visitor Registration
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- ===============  Hero style two end =============== -->