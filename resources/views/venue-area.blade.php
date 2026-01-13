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
    height: 420px;
    }

    .venueSwiper .swiper-slide {
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .venue-image-wrapper {
      width: 100%;          /* ⬅️ ambil lebar penuh */
      max-width: 100%;      /* ⬅️ hapus batas 70% */
      max-height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .venue-image-wrapper img {
      width: 90%;           /* ⬅️ kontrol lebar gambar (80–100%) */
      max-height: 100%;
      object-fit: contain;
    }
  </style>
</head>

<body style="overflow-x: hidden;">

<div class="upcoming-event-section venue-section">

  <h4 class="fw-bold pt-4 ps-4" style="color:#36AFB2; font-size:2rem;">
    Venue
  </h4>

  <!-- Swiper -->
  <div class="swiper venueSwiper">

    <div class="swiper-wrapper">

      <div class="swiper-slide">
        <img
          src="{{ asset('images/v2/vanue.png') }}"
          alt="Venue Layout"
          class="venue-image"
        />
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

<<<<<<< HEAD
    //   speed: 800, // transisi halus (ms)
    // });
=======
      speed: 800, // transisi halus (ms)
     });
>>>>>>> 7d81047b4ab0e492df1dd65bfabca9e2acdda1b1
  });
</script>

</body>
</html>
