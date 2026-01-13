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
    /* ===== VENUE SWIPER ===== */
    .venueSwiper {
      height: 420px;
    }

    /* SLIDE CENTER */
    .venueSwiper .swiper-slide {
      display: flex;
      justify-content: center;
      align-items: flex-start; /* ✅ KE ATAS */
    }

    /* WRAPPER IMAGE */
    .venue-image-wrapper {
      width: 95%;
      height: 95%;
      display: flex;
      justify-content: center;
      align-items: flex-start; /* ✅ KE ATAS */
    }

    /* IMAGE */
    .venue-image {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    /* MOBILE */
    @media (max-width: 576px) {
      .venueSwiper {
        height: 260px;
      }

      .venue-image-wrapper {
        width: 100%;
        height: 100%;
      }

      .venue-image {
        max-width: 90%;   /* ⬅️ INI KUNCINYA */
        max-height: 90%;
      }
    }


  </style>
</head>

<body style="overflow-x: hidden;">

<div class="upcoming-event-section venue-section">

  <h4 class="fw-bold pt-4 pb-3   ps-4" style="color:#36AFB2; font-size:2rem;">
    Venue
  </h4>

  <!-- Swiper -->
  <div class="swiper venueSwiper">

    <div class="swiper-wrapper">

      <div class="swiper-slide">
        <div class="venue-image-wrapper">
          <img
            src="{{ asset('images/v2/vanue.png') }}"
            alt="Venue Layout"
            class="venue-image"
          />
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
    // new Swiper(".venueSwiper", {
    //   slidesPerView: 1,
    //   spaceBetween: 20,
    //   loop: true,
    //   centeredSlides: true,
    //   grabCursor: true,

    //   /* 🔥 AUTOPLAY */
    //   autoplay: {
    //     delay: 3000,              // 3 detik per slide
    //     disableOnInteraction: false, // tetap jalan walau di-drag
    //   },

      speed: 800, // transisi halus (ms)
     });
  });
</script>

</body>
</html>
