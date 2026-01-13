<!-- ===============  Official Sponsor Section =============== -->
<div class="upcoming-event-section">
  <div class="container">

    <!-- Judul -->
    <h4 class="fw-bold" style="color:#36AFB2; font-size:2rem;">
      Official Sponsor
    </h4>
    <p class="fw-bold mb-4" style="color:#36AFB2; font-size:24px;">
      Partner By
    </p>

    <!-- SPONSOR ROW -->
    <div class="row justify-content-center align-items-center g-3 mb-4">

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/cnn-logo.png') }}" class="sponsor-img" alt="CNN">
        </div>
    </div>

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/transtv-logo.png') }}" class="sponsor-img" alt="Trans TV">
        </div>
    </div>

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/trans7-logo.png') }}" class="sponsor-img" alt="Trans 7">
        </div>
    </div>

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/detik-logo.png') }}" class="sponsor-img" alt="Detik">
        </div>
    </div>

    </div>

  </div>
</div>
<!-- ===============  Official Sponsor Section End =============== -->

<style>
    .sponsor-box {
  display: flex;
  justify-content: center;
  align-items: center;
}

/* DESKTOP */
.sponsor-img {
  max-height: 80px;
  width: auto;
}

/* TABLET */
@media (max-width: 768px) {
  .sponsor-img {
    max-height: 60px;
  }
}

/* HANDPHONE */
@media (max-width: 480px) {
  .sponsor-img {
    max-height: 40px;   /* 🔥 lebih kecil */
  }
}
</style>