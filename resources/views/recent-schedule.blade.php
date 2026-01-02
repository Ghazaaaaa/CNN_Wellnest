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

  <!-- 🔥 HIDE SCROLLBAR (BUT KEEP SCROLL) -->
  <style>
    .hide-scrollbar {
      scrollbar-width: none;        /* Firefox */
      -ms-overflow-style: none;     /* IE & Edge lama */
    }
    .hide-scrollbar::-webkit-scrollbar {
      display: none;                /* Chrome, Safari, Opera */
    }
  </style>
</head>

<body style="overflow-x: hidden;">

<div class="container pt-4">

  <!-- Title -->
  <h4 class="mb-4 fw-bold" style="color:#36AFB2; font-size:2rem;">
    Event RunDown
  </h4>

  <!-- Tabs -->
  <ul
    class="nav nav-pills justify-content-center mb-4"
    role="tablist"
    style="
      --bs-nav-pills-link-active-bg:#36AFB2;
      --bs-nav-pills-link-active-color:#fff;
      --bs-nav-link-color:#36AFB2;
      --bs-nav-link-hover-color:#36AFB2;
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

      <!-- 🔥 SCROLL AREA (VERTICAL, NO INDICATOR) -->
      <div
        class="hide-scrollbar"
        style="
          height: 55vh;
          overflow-y: auto;
          overflow-x: hidden;
          padding-right: 8px;
          -webkit-overflow-scrolling: touch;
        "
      >
        <!-- FIX BOOTSTRAP ROW NEGATIVE MARGIN -->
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
          <div class="row mb-4 ">
            <div class="col-2 text-end text-muted small">
              11.00 – 11.45
            </div>
            <div class="col-9" style="w-100%">
              <div class="card border-0 text-white" style="background:#36AFB2;">
                <div class="card-body py-2">
                  <small class="fw-bold">Hari ke 1</small>
                  <p class="small mb-0">
                    Talkshow 1 – Gizi Anak untuk Masa Depan BGN<br>
                    (RS Brawijaya – dr. Gizi – Tasya Kamila)
                  </p>

                  <div class="border-top border-white border-2 my-3"></div>

                  <small class="fw-bold">Hari ke 2</small>
                  <p class="small mb-0">
                    Kulit Sehat, Anak Hebat – BeeMe<br>
                    (Annisa Azizah – Kemenkes)
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- BREAK -->
          <div class="row mb-4">
            <div class="col-2 text-end text-muted small">
              11.00 - 11.45
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              12.00 – 12.45
            </div>
            <div class="col-9">
              <div class="card border-0 text-white" style="background:#36AFB2;">
                <div class="card-body py-2">
                  <small class="fw-bold">Hari ke 1</small>
                  <p class="small mb-0">
                    Talkshow 2 – Tampil Maksimal di Tahun Baru<br>
                    (Benings – dr. Okky – BPOM)
                  </p>

                  <div class="border-top border-white border-2 my-3"></div>

                  <small class="fw-bold">Hari ke 2</small>
                  <p class="small mb-0">
                    Resep Diet Anti Gagal – Hotto / Flimty<br>
                    (Founder + Saykoji)
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- BREAK -->
          <div class="row mb-4">
            <div class="col-2 text-end text-muted small">
              12.45 - 13.00
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              13.00 - 13.45
            </div>
            <div class="col-9">
              <div class="card border-0 text-white" style="background:#36AFB2;">
                <div class="card-body py-2">
                  <small class="fw-bold">Hari ke 1</small>
                  <p class="small mb-0">
                    Talkshow 3 - Finansial Sehat, Karir Melesat<br>
                    (Prita Ghozie) Pegadaian / Asuransi
                  </p>

                  <div class="border-top border-white border-2 my-3"></div>

                  <small class="fw-bold">Hari ke 2</small>
                  <p class="small mb-0">
                    Talkshow 3 - Embrace Your Beauty, Age Gracefully Aesthetic<br>
                    (dr Ayu) Heny Harun
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- BREAK -->
          <div class="row mb-4">
            <div class="col-2 text-end text-muted small">
              13.45 - 14.00
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              14.00 – 16.30
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              16.30 - 18.00
            </div>
            <div class="col-9">
              <div class="card border-0 text-white" style="background:#36AFB2;">
                <div class="card-body py-2">
                  <small class="fw-bold">Hari ke 1</small>
                  <p class="small mb-0">
                    Talkshow 4 - Smart and Happy Parenting<br>
                    (dr Aisah Dahlan)
                  </p>

                  <div class="border-top border-white border-2 my-3"></div>

                  <small class="fw-bold">Hari ke 2</small>
                  <p class="small mb-0">
                    Talkshow 4 - Badan Anti Tumbang di Tahun Baru<br>
                    Brian Bildt - Prima Fit Life Coach *dr Adrian Setiaji (@DokterMedok)*
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <!-- END SCROLL AREA -->

    </div>

    <!-- DAY 2 -->
    <div class="tab-pane fade" id="day2">
      <!-- 🔥 SCROLL AREA (VERTICAL, NO INDICATOR) -->
      <div
        class="hide-scrollbar"
        style="
          height: 55vh;
          overflow-y: auto;
          overflow-x: hidden;
          padding-right: 8px;
          -webkit-overflow-scrolling: touch;
        "
      >
        <!-- FIX BOOTSTRAP ROW NEGATIVE MARGIN -->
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
            <div class="col-2 text-end text-muted small">
              09.00 - 11.00
            </div>
            <div class="col-9">
              <div class="card border-0 text-white" style="background:#36AFB2;">
                <div class="card-body py-2">
                  <small class="fw-bold">Hari ke 1</small>
                  <p class="small mb-0">
                    Challenge Hyrox #1 Double Mix - 50
                  </p>

                  <div class="border-top border-white border-2 my-3"></div>

                  <small class="fw-bold">Hari ke 2</small>
                  <p class="small mb-0">
                    Challenge Hyrox #4 Single - 50
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- BREAK -->
          <div class="row mb-4">
            <div class="col-2 text-end text-muted small">
              11.00 - 11.30
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              11.30 - 14.00
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              14.00 - 16.00
            </div>
            <div class="col-9">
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

          <!-- BREAK -->
          <div class="row mb-4">
            <div class="col-2 text-end text-muted small">
              16.00 - 16.30
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              16.30 - 19.00
            </div>
            <div class="col-9">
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
            <div class="col-2 text-end text-muted small">
              19.00 - 21.00
            </div>
            <div class="col-9">
              <div class="card border-0 text-white" style="background:#36AFB2;">
                <div class="card-body py-2">
                  <small class="fw-bold">Hari ke 1</small>
                  <p class="small mb-0">
                    Challenge Hyrox #3 Double Woman - 50
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END SCROLL AREA -->
    </div>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
