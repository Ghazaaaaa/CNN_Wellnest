<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <title>Event Rundown</title>

  <style>
    .hide-scrollbar {
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .hide-scrollbar::-webkit-scrollbar {
      display: none;
    }

    /* Time column styling */
    .time-col {
      min-width: 80px;
    }

@media (max-width: 576px) {
    .time-col {
    text-align: right !important;     
    padding-right: 12px !important;   
    padding-left: 0 !important;       
    min-width: 90px;                
    font-size: 0.85rem;
    white-space: nowrap;
  }
  }
  
  .row.mb-4 {
    display: flex;
    flex-wrap: nowrap;
  }
  
  .col-9.col-sm-9 {
    flex: 1 1 auto;
    min-width: 0;
    padding-left: 0;
  }

  .card-body p {
    word-wrap: break-word;
    white-space: normal;
    margin-bottom: 0;
  }

    .scroll-indicator {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
      transition: opacity 0.3s ease;
      cursor: pointer;
    }

    .scroll-indicator-top {
      top: 0;
      background: linear-gradient(to bottom, rgba(255,255,255,0.95), transparent);
      padding: 10px 0 30px 0;
    }

    .scroll-indicator-bottom {
      bottom: 0;
      background: linear-gradient(to top, rgba(255,255,255,0.95), transparent);
      padding: 30px 0 10px 0;
    }

    .scroll-arrow {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #7f8b95;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(54, 175, 178, 0.3);
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .scroll-arrow:hover {
      background: #2a8a8d;
      transform: scale(1.1);
    }

    .scroll-arrow:active {
      transform: scale(0.95);
    }

    .scroll-arrow svg {
      width: 20px;
      height: 20px;
      fill: white;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(5px); }
    }

    .scroll-indicator-bottom .scroll-arrow {
      animation: bounce 2s infinite;
    }

    @keyframes bounceUp {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-5px); }
    }

    .scroll-indicator-top .scroll-arrow {
      animation: bounceUp 2s infinite;
    }
  </style>
</head>

<body style="overflow-x: hidden;">

<div class="container mt-4">

  <!-- Title -->
  <h4 class="mb-4 fw-bold" style="color:#36AFB2; font-size:2rem;">
    Event Rundown
  </h4>

  <!-- Tabs -->
  <ul
    class="nav nav-pills justify-content-center mb-4"
    role="tablist"
    style="
      --bs-nav-pills-link-active-bg:#FB953A;
      --bs-nav-pills-link-active-color:#fff;
      --bs-nav-link-color:#FB953A;
      --bs-nav-link-hover-color:#FB953A;
    "
  >
    <li class="nav-item">
      <button
        class="nav-link active px-4"
        data-bs-toggle="pill"
        data-bs-target="#day1"
        type="button"
      >
        LG Main Atrium
      </button>
    </li>
    <li class="nav-item">
      <button
        class="nav-link px-4"
        data-bs-toggle="pill"
        data-bs-target="#day2"
        type="button"
      >
        Ground Floor
      </button>
    </li>
  </ul>

  <!-- TAB CONTENT -->
  <div class="tab-content">

    <!-- DAY 1 -->
    <div class="tab-pane fade show active" id="day1">
      <div style="position: relative;">
        
        <!-- Top Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-top" id="scrollTopDay1" style="opacity: 0;">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>
            </svg>
          </div>
        </div>

        <!-- SCROLL AREA -->
        <div
          class="hide-scrollbar scroll-content"
          id="scrollDay1"
          style="
            height: 55vh;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 8px;
            -webkit-overflow-scrolling: touch;
          "
        >
          <div class="container-fluid px-0">

            <!-- Label -->
            <div class="d-flex justify-content-center align-items-center mb-4">
            <img
                src="{{ asset('images/schedule/day-1.png') }}"
                alt="Day 1"
                style="height: 150px; width: auto;"
            />
            </div>

            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                11.00 – 11.45
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Talkshow 1 - Gizi Anak untuk Masa Depan BGN & Tasya Kamila
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                      Talkshow 1: Generasi Sehat, Masa Depan Hebat Kemenkes Prog Cek Kesehatan Gratis + Brand representative* + Artist/Influencer*
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                11.45-12.00
              </div>
              <div class="col-9 col-sm-9">
                <span
                  class="badge rounded-pill px-4 py-2 fw-semibold"
                  style="background:#e0f5f6; color:#36AFB2;"
                >
                  Istirahat / Games
                </span>
              </div>
            </div>

            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                12.00 – 12.45
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Talkshow 2 - Tampil Maksimal di Tahun Baru Benings (dr Okky + artisnya)*BPOM*
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                      Talkshow 2 - Resep Diet Anti Gagal Brand representative + Artist/Influencer
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                12.45 - 13.00
              </div>
              <div class="col-9 col-sm-9">
                <span
                  class="badge rounded-pill px-4 py-2 fw-semibold"
                  style="background:#e0f5f6; color:#36AFB2;"
                >
                  Istirahat / Games
                </span>
              </div>
            </div>

            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                13.00 - 13.45
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Talkshow 3 - Finansial Sehat, Karir Melesat Financial Planner + Pegadaian / Asuransi *
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                      Talkshow 3 - Badan Anti Tumbang di Tahun Baru Mizone + Brian Bildt - Prima Fit Life Coach + dr Adrian Setiaji
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                13.45 - 14.00
              </div>
              <div class="col-9 col-sm-9">
                <span
                  class="badge rounded-pill px-4 py-2 fw-semibold"
                  style="background:#e0f5f6; color:#36AFB2;"
                >
                  Istirahat / Games
                </span>
              </div>
            </div>

            <!-- BOOTH -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                14.00 – 16.30
              </div>
              <div class="col-9 col-sm-9">
                <span
                  class="badge rounded-pill px-4 py-2 fw-semibold text-white"
                  style="background:#36AFB2;"
                >
                  Booth Activation
                </span>
              </div>
            </div>


            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                16.30 - 18.00
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Talkshow 4 - Mental Health: Staying Sane Facing 2026 Dr. zulvia oktanida Sp.Kj
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                     Persiapan Konser/Games
                    </p>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Bottom Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-bottom" id="scrollBottomDay1">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
            </svg>
          </div>
        </div>

      </div>
    </div>

    <!-- DAY 2 -->
    <div class="tab-pane fade" id="day2">
      <div style="position: relative;">
        
        <!-- Top Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-top" id="scrollTopDay2" style="opacity: 0;">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>
            </svg>
          </div>
        </div>

        <!-- SCROLL AREA -->
        <div
          class="hide-scrollbar scroll-content"
          id="scrollDay2"
          style="
            height: 55vh;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 8px;
            -webkit-overflow-scrolling: touch;
          "
        >
          <div class="container-fluid px-0">

            <!-- Label -->
            <div class="d-flex justify-content-center align-items-center mb-4">
            <img
                src="{{ asset('images/schedule/day-2.png') }}"
                alt="Day 1"
                style="height: 150px; width: auto;"
            />
            </div>

            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                09.00 - 10.00
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Challenge / Games untuk pengunjung
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                      Challenge Hyrox #3 Single - 50
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                10.00 - 11.00
              </div>
              <div class="col-9 col-sm-9">
                <span
                  class="badge rounded-pill px-4 py-2 fw-semibold"
                  style="background:#e0f5f6; color:#36AFB2;"
                >
                  Istirahat / Games
                </span>
              </div>
            </div>

            <!-- ITEM -->
           <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                11.00 - 14.00
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Challenge Hyrox #1 Double Mix - 50
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                      Challenge / Games untuk pengunjung
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                14.00 - 15.00
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Challenge / Games untuk pengunjung
                    </p>
                  </div>
                </div>
              </div>
            </div>

              <!-- ITEM -->
             <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                15.00 - 15.30
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Istirahat
                    </p>

                    <div class="border-top border-white border-2 my-3"></div>

                    <small class="fw-bold">Hari ke 2</small>
                    <p class="small mb-0">
                      Set up untuk registrasi konser
                    </p>
                  </div>
                </div>
              </div>
            </div>


             <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
               15.30 - 18.30
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white" style="background:#36AFB2;">
                  <div class="card-body py-2">
                    <small class="fw-bold">Hari ke 1</small>
                    <p class="small mb-0">
                      Challenge Hyrox #2 Double Man - 50
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-bottom" id="scrollBottomDay2">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
            </svg>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

<script>
  function updateScrollIndicators(scrollEl, topIndicator, bottomIndicator) {
    const scrollTop = scrollEl.scrollTop;
    const scrollHeight = scrollEl.scrollHeight;
    const clientHeight = scrollEl.clientHeight;
    const scrollBottom = scrollHeight - scrollTop - clientHeight;

    // Show top indicator if not at top
    if (scrollTop > 10) {
      topIndicator.style.opacity = '1';
    } else {
      topIndicator.style.opacity = '0';
    }

    // Show bottom indicator if not at bottom
    if (scrollBottom > 10) {
      bottomIndicator.style.opacity = '1';
    } else {
      bottomIndicator.style.opacity = '0';
    }
  }

  function smoothScrollTo(element, target, duration) {
    const start = element.scrollTop;
    const change = target - start;
    const startTime = performance.now();

    function animateScroll(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      
      // Easing function (easeInOutQuad)
      const easeProgress = progress < 0.5
        ? 2 * progress * progress
        : 1 - Math.pow(-2 * progress + 2, 2) / 2;
      
      element.scrollTop = start + change * easeProgress;

      if (progress < 1) {
        requestAnimationFrame(animateScroll);
      }
    }

    requestAnimationFrame(animateScroll);
  }

  // Day 1
  const scrollDay1 = document.getElementById('scrollDay1');
  const scrollTopDay1 = document.getElementById('scrollTopDay1');
  const scrollBottomDay1 = document.getElementById('scrollBottomDay1');

  scrollDay1.addEventListener('scroll', () => {
    updateScrollIndicators(scrollDay1, scrollTopDay1, scrollBottomDay1);
  });

  // Click handlers for Day 1
  scrollTopDay1.addEventListener('click', () => {
    smoothScrollTo(scrollDay1, 0, 500);
  });

  scrollBottomDay1.addEventListener('click', () => {
    smoothScrollTo(scrollDay1, scrollDay1.scrollHeight, 500);
  });

  // Initial check for Day 1
  setTimeout(() => {
    updateScrollIndicators(scrollDay1, scrollTopDay1, scrollBottomDay1);
  }, 100);

  // Day 2
  const scrollDay2 = document.getElementById('scrollDay2');
  const scrollTopDay2 = document.getElementById('scrollTopDay2');
  const scrollBottomDay2 = document.getElementById('scrollBottomDay2');

  scrollDay2.addEventListener('scroll', () => {
    updateScrollIndicators(scrollDay2, scrollTopDay2, scrollBottomDay2);
  });

  // Click handlers for Day 2
  scrollTopDay2.addEventListener('click', () => {
    smoothScrollTo(scrollDay2, 0, 500);
  });

  scrollBottomDay2.addEventListener('click', () => {
    smoothScrollTo(scrollDay2, scrollDay2.scrollHeight, 500);
  });

  // Check indicators when switching tabs
  document.querySelectorAll('[data-bs-toggle="pill"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', (e) => {
      if (e.target.getAttribute('data-bs-target') === '#day1') {
        setTimeout(() => {
          updateScrollIndicators(scrollDay1, scrollTopDay1, scrollBottomDay1);
        }, 100);
      } else if (e.target.getAttribute('data-bs-target') === '#day2') {
        setTimeout(() => {
          updateScrollIndicators(scrollDay2, scrollTopDay2, scrollBottomDay2);
        }, 100);
      }
    });
  });
</script>

</body>
</html>