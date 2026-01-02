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

     <!-- ================= Activity Section ================= -->
    <section class="pt-4 pb-4">
      <div class="container">

        <h4 class="fw-bold mb-3" style="color:#36AFB2;">Activity</h4>

        <!-- SCROLL -->
        <div class="activity-scroll d-flex flex-nowrap gap-3 pb-3" id="activityScroll">

          @foreach ([
            [
              'title' => 'WELLNESS MAIN STAGE',
              'image' => 'activity1.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Panggung utama dengan fokus pada kesehatan, gaya hidup, dan edukasi publik. Menghadirkan rangkaian sesi inspiratif dan interaktif untuk seluruh pengunjung.',
                'sections' => [
                  [
                    'heading' => 'Aktivitas mencakup:',
                    'bullets' => [
                      'Talkshow kesehatan & lifestyle',
                      'Tips make-up & beauty wellness',
                      'Color analysis session',
                      'Talkshow finansial keluarga',
                    ],
                  ],
                ],
              ],
            ],
            [
              'title' => 'HYROX WITH LIFE COACH',
              'image' => 'activity2.png',
              'is_free' => false,
              'cta_label' => 'Buy Ticket',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'HYROX with Life Coach adalah area aktivitas highenergy yang menghadirkan pengalaman functional fitness modern dengan pendampingan instruktur profesional dari Life Coach South Quarter. Program ini dirancang fun, inklusif, dan beginner-friendly, sekaligus menjadi magnet engagement dan content engine yang kuat melalui aktivitas fisik terkurasi dan community challenge.',
                'sections' => [
                  [
                    'heading' => 'Why It Matters for Brands:',
                    'bullets' => [
                      'Menjangkau urban active consumers (20–40)',
                      'High-visibility, high-engagement on-ground exposure',
                      'Social-first activation yang mendorong UGC, Reels, dan TikTok',
                    ],
                  ],
                  [
                    'heading' => 'Brand Integration Opportunity:',
                    'bullets' => [
                      'Sports nutrition & supplements brands',
                      'Wearable & fitness tech',
                      'Hydration, recovery, active lifestyle brands',
                    ],
                  ],
                ],
              ],
            ],
            [
              'title' => 'COLOR ANALYSIS BOOTH',
              'image' => 'activity3.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Color Analysis Booth menghadirkan pengalaman personalisasi yang menghubungkan estetika, kepercayaan diri, dan lifestyle wellness. Melalui analisis warna yang aplikatif, pengunjung mendapatkan insight tentang palet warna yang paling sesuai dengan karakter dan tampilan mereka—menciptakan momen “self-discovery” yang kuat dan relevan secara emosional.',
                'sections' => [
                  [
                    'heading' => 'Why It Matters for Brands:',
                    'bullets' => [
                      'Menjangkau female & lifestyle-driven audience dengan high brand affinity',
                      'Pengalaman high-touch & personal, meningkatkan perceived brand value',
                      'Natural entry point untuk beauty, fashion, dan personal care brands',
                    ],
                  ],
                  [
                    'heading' => 'Brand Integration Opportunity:',
                    'bullets' => [
                      'Beauty & cosmetics',
                      'Skincare & personal care',
                      'Fashion & lifestyle brands',
                    ],
                  ],
                ],
              ],
            ],
            [
              'title' => 'WELLNESS MASSAGE',
              'image' => 'activity4.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Wellness Massage adalah zona relaksasi dengan sesi singkat namun impactful, dirancang untuk membantu pengunjung meredakan stres dan memulihkan energi di tengah aktivitas festival. Pengalaman ini memperkuat positioning Wellnest Festival sebagai ruang yang tidak hanya aktif, tetapi juga mindful dan restorative.',
                'sections' => [
                  [
                    'heading' => 'Why It Matters for Brands:',
                    'bullets' => [
                      'Menyasar audiens yang health-conscious & wellness-oriented',
                      'Meningkatkan dwell time dan kualitas interaksi brand',
                      'Relevan untuk brand yang ingin diasosiasikan dengan recovery & self-care',
                    ],
                  ],
                  [
                    'heading' => 'Brand Integration Opportunity:',
                    'bullets' => [
                      'Wellness & recovery products',
                      'Herbal, aromatherapy, relaxation brands',
                      'Health & lifestyle services',
                    ],
                  ],
                ],
              ],
            ],
            [
              'title' => 'PHOTO BOOTH',
              'image' => 'activity5.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Photo Booth menjadi titik konten paling viral dalam Wellnest Festival—menghadirkan visual branded yang aesthetic, fun, dan siap dibagikan. Dengan output instan untuk media sosial, zona ini berfungsi sebagai amplification engine yang memperluas jangkauan brand secara organik.',
                'sections' => [
                  [
                    'heading' => 'Why It Matters for Brands:',
                    'bullets' => [
                      'Mendorong UGC secara masif di IG & TikTok',
                      'High visibility dengan effort rendah bagi pengunjung',
                      'Ideal untuk brand yang mengejar reach, impressions, dan social buzz',
                    ],
                  ],
                  [
                    'heading' => 'Brand Integration Opportunity:',
                    'bullets' => [
                      'FMCG & lifestyle brands',
                      'Beauty, fashion, wellness products',
                      'Campaign-driven or launch-focused brands',
                    ],
                  ],
                ],
              ],
            ],
            [
              'title' => 'FREE MEDICAL CHECK UP',
              'image' => 'activity6.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Free Medical Check Up menghadirkan layanan pemeriksaan kesehatan dasar dan konsultasi singkat sebagai bentuk edukasi kesehatan preventif bagi pengunjung. Aktivasi ini memperkuat positioning Wellnest Festival sebagai platform wellness yang kredibel, berdampak, dan berorientasi pada kesehatan jangka panjang.',
                'sections' => [
                  [
                    'heading' => 'Why It Matters for Brands:',
                    'bullets' => [
                      'Menjangkau audiens health-conscious & familyoriented',
                      'Membangun trust, credibility, dan social impact perception',
                      'Relevan untuk brand yang ingin diasosiasikan dengan edukasi dan kepedulian kesehatan',
                    ],
                  ],
                  [
                    'heading' => 'Brand Integration Opportunity:',
                    'bullets' => [
                      'Healthcare & pharmaceutical brands',
                      'Health insurance & medical services',
                      'Wellness diagnostics & preventive care brands',
                    ],
                  ],
                ],
              ],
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
                {{ $item['content']['intro'] }}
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

              @if(($item['is_free'] ?? true) === true)
                <button type="button"
                  class="btn text-white fw-semibold py-2 mt-3 mx-auto d-block"
                  style="background:#5A55EA; border-radius:12px; width:75%;"
                  data-bs-toggle="modal"
                  data-bs-target="#activityModal{{ $index }}">
                  Free
                </button>
              @else
                <a href="{{ $item['cta_url'] ?? '#' }}"
                  class="btn text-white fw-semibold py-2 mt-3 mx-auto d-block"
                  style="background:#5A55EA; border-radius:12px; width:75%;">
                  Buy Ticket
                </a>
              @endif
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

                  {{-- paragraf pembuka --}}
                  <p class="mb-3" style="line-height:1.8; text-align:justify;">
                    {{ $item['content']['intro'] }}
                  </p>

                  {{-- section + bullets --}}
                  @foreach($item['content']['sections'] as $sec)
                    <p class="fw-semibold mb-2" style="color:#36AFB2;">
                      {{ $sec['heading'] }}
                    </p>

                    <ul class="ps-3 mb-3" style="line-height:1.8;">
                      @foreach($sec['bullets'] as $b)
                        <li class="mb-1">{{ $b }}</li>
                      @endforeach
                    </ul>
                  @endforeach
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

.modal-body ul {
  margin-bottom: 12px;
}

.modal-body li {
  font-size: 14px;
}

.modal-body p {
  font-size: 14px;
}

.modal-body ul {
  list-style-type: disc !important;
  padding-left: 20px !important;
}

.modal-body li {
  display: list-item !important;
}


</style>

