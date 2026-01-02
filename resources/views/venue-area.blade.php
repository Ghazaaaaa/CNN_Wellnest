<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <!-- Swiper -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
  />

  <title>Layout Venue</title>

  <style>
    /* ===== VENUE SWIPER FIX ===== */
    .venueSwiper {
      width: 100%;
      height: auto;
    }

    .venueSwiper .swiper-wrapper {
      height: auto;
    }

    .venueSwiper .swiper-slide {
      height: auto !important;
      text-align: center;
      position: relative;
      padding: 2px 0;
    }

    .venue-image-wrapper {
      max-width: 70%;
      margin: 0 auto;
    }

    .venue-image-wrapper img {
      width: 100%;
      height: auto;
      object-fit: contain;
    }
  </style>
</head>

<body style="overflow-x: hidden;">

<div class="upcoming-event-section mt-4">
  <div class="container">

    <h4 class="fw-bold" style="color:#36AFB2; font-size:2rem;">
      Layout Venue
    </h4>

    <!-- Swiper -->
    <div class="swiper venueSwiper">
      <div class="swiper-wrapper">

        <!-- SLIDE 1 -->
        <div class="swiper-slide d-flex align-items-center justify-content-center position-relative">

          <div class="venue-image-wrapper">
            <img
              src="{{ asset('images/v2/vanue.png') }}"
              alt="Venue Layout"
              class="img-fluid rounded-4"
            />
          </div>

          <!-- LABEL (tetap di bawah kiri) -->
          <div class="position-absolute bottom-0 start-0 m-3" style="z-index:10;">
            <span
              class="px-4 py-2 fw-semibold text-white"
              style="background:#36AFB2; border-radius:10px;"
            >
              VENUE
            </span>
          </div>

        </div>


        <!-- SLIDE 2 -->
        <div class="swiper-slide">

          <div class="venue-image-wrapper">
            <img
              src="{{ asset('images/v2/vanue.png') }}"
              alt="Exhibition Layout"
              class="img-fluid rounded-4"
            />
          </div>

          <div class="position-absolute bottom-0 start-0 m-3" style="z-index:10;">
            <span
              class="px-4 py-2 fw-semibold text-white"
              style="background:#36AFB2; border-radius:10px;"
            >
              EXHIBITION
            </span>
          </div>

        </div>

        <!-- SLIDE 3 -->
        <div class="swiper-slide">

          <div class="venue-image-wrapper">
            <img
              src="{{ asset('images/v2/vanue.png') }}"
              alt="Stage Layout"
              class="img-fluid rounded-4"
            />
          </div>

          <div class="position-absolute bottom-0 start-0 m-3" style="z-index:10;">
            <span
              class="px-4 py-2 fw-semibold text-white"
              style="background:#36AFB2; border-radius:10px;"
            >
              STAGE
            </span>
          </div>

        </div>

      </div>
    </div>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".venueSwiper", {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      centeredSlides: true,
      autoHeight: true, // 🔥 KUNCI UTAMA
      grabCursor: true,
    });
  });
</script>

</body>
</html>
