@extends('layouts.app')

@section('title')
Indonesia International Halal Festival
@endsection

@section('content')

<!-- ================= WRAPPER PUTIH ================= -->
  <!-- HEADER -->
  <header id="mainHeader" class="bg-white shadow-sm position-sticky top-0" style="z-index: 100;">
    <nav class="navbar navbar-light d-flex justify-content-between align-items-center px-3">
      <a class="navbar-brand d-flex" href="{{ route('home') }}">
        <img src="{{ asset('images/wellnest-logo.png') }}" alt="Logo" style="max-height: 70px;">
      </a>
      <button class="navbar-toggler border-0" type="button" id="menuToggle">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>

   <!-- ✅ MENU DROPDOWN MUNCUL DI BAWAH HEADER -->
    <div id="dropdownMenu" 
        class="bg-white shadow-sm w-100 text-start position-fixed mt-3"
        style="
        display: none;
        transition: all 0.3s ease;
        overflow: hidden;
        top: 70px; /* tinggi header */
        left: 50%;
        transform: translateX(-50%);
        max-width: 700px; /* sesuai lebar wrapper */
        z-index: 999; /* pastikan muncul di atas */
        ">
    <ul class="navbar-nav px-4 py-3">
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('home') }}">HOME</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('about') }}">ABOUT</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('event') }}">EVENTS</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('contact') }}">CONTACT</a></li>
        <li class="nav-item mt-3">
        <!-- <a class="btn text-white fw-semibold px-3 py-2 w-100" 
            href="{{ route('exhibitor.login') }}" 
            style="background-color: #1AA7A1; border-radius: 10px;">
            Exhibitor
        </a> -->
        </li>
    </ul>
    </div>

  </header>

  <!-- KONTEN -->
  <main class="container p-0">
    <div class="main-slider-wrapper position-relative" style="overflow: hidden; border-radius: 0;">
      @include('swiper-hero-two-slider')
    </div>

    <!-- ================= Upcoming Event Section ================= -->
    <section class="pt-4">
      <div class="container">

        <h4 class="fw-bold mb-3" style="color:#36AFB2;">
          Upcoming Event
        </h4>

        <div class="row g-3">

          @php
            $events = [
              ['title'=>'Brand Exhibition & Interactive Showcase','image'=>'event-1.png'],
              ['title'=>'Content & Community Arena','image'=>'event-2.png'],
              ['title'=>'Music & Performance Stage','image'=>'event-3.png'],
              ['title'=>'Wellness Experience','image'=>'event-4.png'],
              ['title'=>'Insight & Talks','image'=>'event-5.png'],
              ['title'=>'Nutrition & Culinary','image'=>'event-6.png'],
            ];
          @endphp

          {{-- GRID 2 KOLOM --}}
          @foreach ($events as $event)
            <div class="col-6">
              <div class="position-relative rounded-4 overflow-hidden upcoming-card"
                  style="
                    height:150px;
                    cursor:pointer;
                    transition:transform .35s ease;
                  ">

                <!-- IMAGE -->
                <img
                  src="{{ asset('images/' . $event['image']) }}"
                  alt="{{ $event['title'] }}"
                  class="w-100 h-100 upcoming-img"
                  style="
                    object-fit:cover;
                    transition:transform .5s ease;
                  ">

                <!-- OVERLAY -->
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex
                            align-items-center justify-content-center text-center px-2 upcoming-overlay"
                    style="
                      background:rgba(0,0,0,0.45);
                      transition:background .35s ease;
                    ">

                  <span class="text-white fw-semibold small upcoming-text"
                        style="
                          transition:all .35s ease;
                        ">
                    {{ $event['title'] }}
                  </span>

                </div>
              </div>
            </div>
          @endforeach

          {{-- CARD TERAKHIR (TENGAH, TIDAK FULL WIDTH) --}}
          <div class="col-12 d-flex justify-content-center">
            <div class="col-6">
              <div class="position-relative rounded-4 overflow-hidden upcoming-card"
                  style="
                    height:150px;
                    cursor:pointer;
                    transition:transform .35s ease;
                  ">

                <img
                  src="{{ asset('images/event-7.png') }}"
                  class="w-100 h-100 upcoming-img"
                  style="
                    object-fit:cover;
                    transition:transform .5s ease;
                  ">

                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex
                            align-items-center justify-content-center text-center px-2 upcoming-overlay"
                    style="
                      background:rgba(0,0,0,0.45);
                      transition:background .35s ease;
                    ">

                  <span class="text-white fw-semibold small upcoming-text"
                        style="transition:all .35s ease;">
                    Family & Creative Zone
                  </span>

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- ================= End Upcoming Event Section ================= -->


     <!-- ================= Activity Section ================= -->
    <section class="pt-4 pb-4">
      <div class="container">

        <h4 class="fw-bold mb-3" style="color:#36AFB2;">Activity</h4>

        <!-- SCROLL -->
        <div class="activity-scroll d-flex flex-nowrap gap-3 pb-3" id="activityScroll">

          @foreach ([
            [
              'title'=>'Wellness Main Stage',
              'image'=>'activity1.png',
              'desc'=>'Panggung utama dengan fokus pada kesehatan, gaya hidup, dan edukasi publik. Menghadirkan talkshow, diskusi, dan sesi inspiratif bersama pakar.'
            ],
            [
              'title'=>'Healthy Talkshow',
              'image'=>'activity2.png',
              'desc'=>'Talkshow interaktif seputar nutrisi, kesehatan mental, parenting sehat, dan gaya hidup aktif bersama dokter dan praktisi.'
            ],
            [
              'title'=>'Fitness Challenge',
              'image'=>'activity3.png',
              'desc'=>'Tantangan kebugaran seru untuk menguji kekuatan dan stamina, cocok untuk pemula hingga atlet profesional.'
            ],
            [
              'title'=>'Family Activity',
              'image'=>'activity4.png',
              'desc'=>'Aktivitas menyenangkan dan edukatif untuk keluarga dan anak-anak dengan berbagai permainan interaktif.'
            ],
            [
              'title'=>'Lifestyle Experience',
              'image'=>'activity5.png',
              'desc'=>'Pengalaman gaya hidup sehat melalui pameran, konsultasi, dan demo produk wellness pilihan.'
            ],
          ] as $index => $item)

          <!-- CARD -->
          <div class="card border-1 shadow-sm rounded-5 flex-shrink-0 activity-card">

            <div class="p-3">
              <img
                src="{{ asset('images/' . $item['image']) }}"
                class="img-fluid rounded-4 w-100"
                style="height:180px; object-fit:cover;">
            </div>

            <div class="px-4 pb-4">
              <h6 class="fw-bold mt-2 text-center" style="color:#36AFB2;">
                {{ strtoupper($item['title']) }}
              </h6>

              <!-- DESKRIPSI -->
              <p class="small mt-3 mb-1 activity-desc"
                style="color:#36AFB2; text-align: justify;">
                {{ $item['desc'] }}
              </p>

              <!-- SELENGKAPNYA (KANAN) -->
              <div class="d-flex justify-content-end">
                <button
                  type="button"
                  class="btn p-0 activity-more"
                  style="color:#A0A0A0 !important; font-size:12px; font-weight:600;"
                  data-bs-toggle="modal"
                  data-bs-target="#activityModal{{ $index }}">
                  More
                </button>
              </div>

              <button class="btn text-white fw-semibold py-2 mt-3 mx-auto d-block"
                style="background:#5A55EA; border-radius:12px; width:75%;">
                Free
              </button>
            </div>
          </div>

          <!-- MODAL -->
          <div class="modal fade" id="activityModal{{ $index }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
              style="
                max-width: 420px;
                width: calc(100% - 48px);
                margin-left: auto;
                margin-right: auto;
              ">
              <div class="modal-content rounded-4">

                <div class="modal-header border-0">
                  <h5 class="fw-bold" style="color:#36AFB2;">
                    {{ $item['title'] }}
                  </h5>
                  <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                  <img
                    src="{{ asset('images/' . $item['image']) }}"
                    class="img-fluid rounded-4 mb-3">
                  <p style="line-height:1.8;">
                    {{ $item['desc'] }}
                  </p>
                </div>

                <div class="modal-footer border-0">
                  <button class="btn text-white px-4"
                    style="background:#5A55EA; border-radius:10px;"
                    data-bs-dismiss="modal">
                    Tutup
                  </button>
                </div>

              </div>
            </div>
          </div>

          @endforeach
        </div>

        <!-- DOTS -->
        <div class="activity-dots d-flex justify-content-center gap-2 mt-3"
             id="activityDots"></div>

      </div>
    </section>
    <!-- ================= End Activity Section ================= -->

  </main>

  @include('recent-schedule')
  @include('speaker-area')
  @include('venue-area')
  @include('sponsors')

@endsection


<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {

  /* ================= MENU TOGGLE ================= */
  const menuToggle = document.getElementById("menuToggle");
  const dropdownMenu = document.getElementById("dropdownMenu");
  let menuOpen = false;

  if (menuToggle && dropdownMenu) {
    menuToggle.addEventListener("click", () => {
      menuOpen = !menuOpen;

      if (menuOpen) {
        dropdownMenu.style.display = "block";
        dropdownMenu.style.maxHeight = dropdownMenu.scrollHeight + "px";
      } else {
        dropdownMenu.style.maxHeight = "0";
        setTimeout(() => {
          dropdownMenu.style.display = "none";
        }, 300);
      }
    });

    dropdownMenu.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => {
        menuOpen = false;
        dropdownMenu.style.maxHeight = "0";
        setTimeout(() => dropdownMenu.style.display = "none", 300);
      });
    });
  }

  /* ================= ACTIVITY DOTS ================= */
  const scroller = document.getElementById("activityScroll");
  const dotsWrap = document.getElementById("activityDots");
  const cards = document.querySelectorAll(".activity-card");

  if (scroller && dotsWrap && cards.length) {

    dotsWrap.innerHTML = "";

    cards.forEach((_, i) => {
      const dot = document.createElement("span");
      dot.className = "dot" + (i === 0 ? " active" : "");
      dot.addEventListener("click", () => {
        cards[i].scrollIntoView({ behavior: "smooth", inline: "start" });
      });
      dotsWrap.appendChild(dot);
    });

    const dots = dotsWrap.querySelectorAll(".dot");

    scroller.addEventListener("scroll", () => {
      let index = 0;
      let min = Infinity;

      cards.forEach((card, i) => {
        const dist = Math.abs(card.offsetLeft - scroller.scrollLeft);
        if (dist < min) {
          min = dist;
          index = i;
        }
      });

      dots.forEach(d => d.classList.remove("active"));
      if (dots[index]) dots[index].classList.add("active");
    });
  }

  /* ================= SELENGKAPNYA CHECK ================= */
  document.querySelectorAll(".activity-desc").forEach(desc => {
    const moreBtn = desc.nextElementSibling;
    if (desc.scrollHeight > desc.clientHeight) {
      moreBtn.style.display = "inline";
    }
  });

});
</script>

<style>
.activity-scroll{
  overflow-x:auto;
  overflow-y:hidden;
  scroll-snap-type:x mandatory;
  -webkit-overflow-scrolling:touch;
  scrollbar-width:none;
}
.activity-scroll::-webkit-scrollbar{display:none;}

.activity-card{
  width:300px;
  scroll-snap-align:start;
}

/* CLAMP */
.activity-desc{
  display:-webkit-box;
  -webkit-line-clamp:3;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.activity-more{display:none;}

/* DOTS */
.activity-dots .dot{
  width:8px;
  height:8px;
  border-radius:50%;
  background:#cfcfcf;
  cursor:pointer;
}
.activity-dots .dot.active{
  background:#000;
}

/* MODAL BLUR */
.modal-backdrop {
  background-color: rgba(0,0,0,0.15) !important;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
}
.modal-backdrop.show {
  opacity: 1 !important;
}

/* HOVER EFFECT */
.upcoming-card:hover {
  transform: scale(1.03);
}

.upcoming-card:hover .upcoming-img {
  transform: scale(1.1);
}

.upcoming-card:hover .upcoming-overlay {
  background: rgba(0,0,0,0.6);
}

.upcoming-card:hover .upcoming-text {
  transform: translateY(-4px);
}

</style>

