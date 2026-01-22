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
    <div class="row justify-content-center align-items-center mb-4">

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/sq-logo.png') }}"
        class="sponsor-img sponsor-lg"
        alt="SQ">
        </div>
    </div>

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/primfit-logo.png') }}"
          class="sponsor-img sponsor-md"
          alt="Primfit">
        </div>
    </div>

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/detik-logo.png') }}"
          class="sponsor-img sponsor-lg"
          alt="Detik">

        </div>
    </div>

    <div class="col-3">
        <div class="sponsor-box">
        <img src="{{ asset('images/sponsor/lifecoach-logo.png') }}"
     class="sponsor-img sponsor-lg"
     alt="Life Coach">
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

  /* BASE */
  .sponsor-img {
    width: auto;
    max-width: 100%;
    object-fit: contain;
  }

  /* SIZE VARIANT */
  .sponsor-lg { max-height: 90px; }
  .sponsor-md { max-height: 70px; }
  .sponsor-sm { max-height: 55px; }
  .sponsor-xs { max-height: 40px; }

  /* MOBILE ADJUST */
  @media (max-width: 576px) {
    .sponsor-lg { max-height: 70px; }
    .sponsor-md { max-height: 55px; }
    .sponsor-sm { max-height: 45px; }
    .sponsor-xs { max-height: 35px; }
  }
</style>