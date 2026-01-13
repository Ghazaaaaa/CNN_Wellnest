@extends('layouts.app')

@section('title')
Wellnest Festival 2026
@endsection

@section('content')

<!-- ================= WRAPPER PUTIH ================= -->
  <!-- KONTEN -->
  <main class="container p-0">
    <div class="main-slider-wrapper position-relative" style="overflow: hidden; border-radius: 0;">
      @include('swiper-hero-two-slider')
    </div>

     <!-- ================= Activity Section ================= -->
   <section class="pt-4 activity-section">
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
            [
              'title' => 'Push Up',
              'image' => 'activity7.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Lorem ipsum dolor sit amet consectetur. Eros volutpat vulputate diam blandit aliquam nunc mauris arcu laoreet. Pharetra nulla aliquet eget amet consequat curabitur eu. Turpis nisl tempor nascetur amet urna libero rhoncus.',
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
            [
              'title' => 'GOLF SIMULATOR',
              'image' => 'activity8.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Golf Simulator Booth menghadirkan pengalaman immersive yang menghubungkan olahraga, presisi, dan lifestyle wellness dalam satu aktivitas interaktif. Melalui simulasi golf berbasis teknologi, pengunjung dapat merasakan pengalaman bermain yang fun, terukur, dan relevan—baik untuk pemula maupun enthusiast— menciptakan momen playful engagement yang kompetitif sekaligus reflektif terhadap gaya hidup aktif.',
                'sections' => [
                  [
                    'heading' => 'Why It Matters for Brands:',
                    'bullets' => [
                      'Menjangkau male, professional, dan lifestyle-driven audience dengan brand affinity tinggi',
                      'Pengalaman experiential & skill-based yang meningkatkan engagement dan dwell time',
                      'Asosiasi kuat dengan performance, focus, leisure, dan aspirational lifestyle',
                    ],
                  ],
                  [
                    'heading' => 'Brand Integration Opportunity:',
                    'bullets' => [
                      'Sports & active lifestyle brands',
                      'Automotive, financial services, & premium lifestyle brands',
                      'Beverage, wellness, & men’s grooming brands',
                    ],
                  ],
                ],
              ],
            ],
          ] as $index => $item)

          <!-- CARD -->
          <div class="card border-1 shadow-sm rounded-5 flex-shrink-0 activity-card">

              <!-- IMAGE -->
              <img
                src="{{ asset('images/' . $item['image']) }}"
                class="w-100 rounded-top-only"
                style="height:190px; object-fit:cover;"
              >

              <!-- BODY FLEX -->
              <div class="card-body-flex px-4 pt-3 pb-3">

                <h6 class="fw-bold text-center mb-3" style="color:#36AFB2;">
                  {{ strtoupper($item['title']) }}
                </h6>

                <!-- BUTTON PALING BAWAH -->
                <button
                  type="button"
                  class="btn activity-more-btn mt-auto"
                  data-bs-toggle="modal"
                  data-bs-target="#activityModal{{ $index }}">
                  More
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
                  @if(($item['is_free'] ?? true) === true)
                    <a href="https://event-registration.cnn.co.id"
                      class="btn text-white fw-semibold py-2 mt-3 mx-auto d-block"
                      style="background:#5A55EA; border-radius:12px; width:75%;">
                      Free Registration
                    </a>
                  @else
                    <a href="https://event-registration.cnn.co.id"
                      class="btn text-white fw-semibold py-2 mt-3 mx-auto d-block"
                      style="background:#5A55EA; border-radius:12px; width:75%;">
                      Buy Ticket
                    </a>
                  @endif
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



    <!-- ================= TalkShow Section ================= -->
    <section class="pt-2" style="background-color:#FFFFFF">
      <div class="container">

        <h4 class="fw-bold mb-3" style="color:#36AFB2;">Talkshow</h4>

        <!-- SCROLL -->
        <div class="activity-scroll d-flex flex-nowrap gap-3 pb-3" id="talkshowScroll">

          @foreach ([
            [
              'title' => 'GENERASI SEHAT, MASA DEPAN HEBAT',
              'image' => 'talkshow1.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'BUDI GUNADI SADIKIN, MENTERI KESEHATAN INDONESIA (*TBC)',
                'BRAND REPRESENTATIVE (*TBC)',
                'AKTRIS & INFLUENCER (*TBC)',
              ],
              'speaker_image' => '',
              'content' => [
                'intro' => 'Talkshow yang menekankan pentingnya membangun fondasi kesehatan anak sebagai bagian dari kesehatan menyeluruh dan investasi jangka panjang. Bersama representatif dari Brand dan Influencer, dengan dukungan Program Cek Kesehatan Gratis Kemenkes, sesi ini membahas peran keluarga dalam membentuk kebiasaan hidup sehat sejak dini untuk menumbuhkan generasi yang kuat dan berdaya.',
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
              'title' => 'GIZI ANAK UNTUK MASA DEPAN',
              'image' => 'talkshow2.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'DADAN HINDAYANA, KEPALA BGN (*TBC)',
                'TASYA KAMILA, AKTRIS & PENYANYI (*TBC)',
              ],
              'speaker_image' => 'talkshow2.2.png',
              'content' => [
                'intro' => 'Sesi talkshow yang membahas peran gizi optimal dalam mendukung tumbuh kembang anak dan kesehatan jangka panjang. Bersama BGN, dokter gizi RS Brawijaya, dan Tasya Kamila, audiens diajak memahami kebutuhan nutrisi anak, pola makan seimbang, serta peran orang tua dalam membangun fondasi kesehatan sejak dini.',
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
              'title' => 'TAMPIL MAKSIMAL DI TAHUN BARU',
              'image' => 'talkshow3.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'TARUNA IKRAR, KEPALA BPOM (*TBC)',
                'DR. OKKY, BENINGS GROUP (*TBC)',
              ],
             'speaker_image' => 'talkshow3.2.png',
              'content' => [
                'intro' => 'Sesi talkshow yang membahas perawatan diri dan kepercayaan diri menyambut tahun baru. Bersama dr. Okky dari Benings dan figur publik, serta dukungan BPOM, audiens mendapatkan insight tentang perawatan yang aman, berbasis medis, dan sesuai regulasi untuk menunjang penampilan dan kesehatan kulit.',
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
              'title' => 'FINANSIAL SEHAT, KARIR MELESAT',
              'image' => 'talkshow4.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
               'speakers' => [
                'FINANCIAL PLANNER (*TBC)',
                'PEGADAIAN / ASURANSI (*TBC)',
              ],
             'speaker_image' => '',
              'content' => [
                'intro' => 'Sesi talkshow yang membahas keterkaitan antara kesehatan finansial dan perkembangan karier jangka panjang. Bersama Financial Planner dan perwakilan Pegadaian / Asuransi, audiens diajak memahami strategi pengelolaan keuangan yang aman, terencana, dan adaptif terhadap dinamika karier modern—mulai dari budgeting, manajemen risiko, hingga perencanaan masa depan. Talkshow ini memberikan insight praktis yang relevan bagi profesional dan keluarga urban dalam membangun stabilitas finansial sebagai fondasi produktivitas dan kualitas hidup.',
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
              'title' => 'MENTAL HEALTH: STAYING SANE FACING 2026',
              'image' => 'talkshow5.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'YOUNG MENTAL HEALTH PROFESSIONAL (*TBC)',
              ],
             'speaker_image' => '',
              'content' => [
                'intro' => 'Talkshow yang membahas kesehatan mental keluarga dalam menghadapi tekanan hidup modern menjelang 2026. Bersama professional mental health muda (*tbc), sesi ini mengajak orang tua memahami dinamika emosi anak, membangun komunikasi yang sehat, serta menjaga kewarasan dan keseimbangan mental keluarga di tengah perubahan dan tuntutan zaman.',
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
              'title' => 'RESEP DIET ANTI GAGAL',
              'image' => 'talkshow6.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'BRAND REPRESENTATIVE',
                'DR. DIANA F SUGANDA (*TBC)'
              ],
              'speaker_image' => '',
              'content' => [
                'intro' => 'Talkshow yang membahas strategi diet yang realistis, berkelanjutan, dan tidak menyiksa. Bersama representatif brand dan Dr. Diana Suganda (@dianasuganda) sesi ini mengulas pola makan seimbang, kesalahan umum saat diet, serta pendekatan gaya hidup sehat yang mudah diterapkan dalam keseharian.',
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
            [
              'title' => 'BADAN ANTI TUMBANG DI TAHUN BARU',
              'image' => 'talkshow7.2.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
               'speakers' => [
                'MIZONE BRAND REPRESENTATIVE',
                'BRIAN BILDT – FOUNDER & PRESIDENT OF PRIMA FIT GROUP',
                'DR. ADRIAN SETIAJI (@DOKTERMEDOK) (*TBC)'
              ],
              'speaker_image' => 'talkshow7.png',
              'content' => [
                'intro' => 'Sesi talkshow yang membahas cara menjaga kebugaran tubuh agar tetap kuat dan produktif di tahun baru. Bersama Brian Bildt (Prima Fit Life Coach) , dr. Adrian Setiaji (@DokterMedok), dan representatif dari Mizone, audiens mendapatkan panduan praktis tentang latihan fisik, pencegahan cedera, dan kebiasaan sehat sebagai resolusi berkelanjutan.',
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
          <div class="card border-1 shadow-sm flex-shrink-0 talkshow-card rounded-5" style="background-color:#36AFB2">

             <img
              src="{{ asset('images/' . $item['image']) }}"
              class="w-100 talkshow-img"
              style="height:200px; object-fit:cover;"
            >

            <div class="px-4 pb-4 card-body-flex pt-3 ">
              <h6 class="fw-bold mt-2 text-center title-limit" style="color:#FFFFFF;">
                {{ strtoupper($item['title']) }}
              </h6>

              <!-- DESKRIPSI -->
              <p class="small mt-3 mb-1 activity-desc"
                style="color:#FFFFFF; text-align: justify;">
                {{ $item['content']['intro'] }}
              </p>

              <!-- SELENGKAPNYA (KANAN) -->
              <div class="d-flex justify-content-end">
                <button
                  type="button"
                  class="btn p-0 activity-more"
                  style="color:#FFFFFF !important; font-size:12px; font-weight:600;"
                  data-bs-toggle="modal"
                  data-bs-target="#talkshowModal{{ $index }}">
                  More
                </button>
              </div>
            </div>
          </div>

          <!-- MODAL -->
          <div class="modal fade" id="talkshowModal{{ $index }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                style="max-width:420px; width:calc(100% - 48px);">

              <div class="modal-content talkshow-modal position-relative">

                <!-- TOMBOL TUTUP (POJOK KANAN ATAS) -->
                <button
                  type="button"
                  class="btn-close talkshow-close"
                  data-bs-dismiss="modal"
                  aria-label="Close">
                </button>

                <!-- HEADER -->
                <div class="modal-header border-0 pb-2">
                  <div>
                    <h5 class="fw-bold" style="color:#36AFB2;">BY:</h5>

                    @foreach($item['speakers'] as $speaker)
                      <h6 class="mb-2 talkshow-speaker" style="color:#36AFB2;">
                        {{ strtoupper($speaker) }}
                      </h6>
                    @endforeach
                  </div>
                </div>

                <!-- BODY -->
                <div class="modal-body pt-2">

                  {{-- FOTO SPEAKER --}}
                  @if(!empty($item['speaker_image']))
                    <div class="talkshow-image-wrap mb-3 text-center">
                      <img
                        src="{{ asset('images/' . $item['speaker_image']) }}"
                        alt="Speaker"
                        style="
                          width: 100%;
                          max-width: 500px;
                          border-radius: 20px;
                          object-fit: cover;
                        ">
                    </div>
                  @endif

                  <p class="talkshow-desc fw-bold" style="text-align: justify;">
                    {{ $item['content']['intro'] }}
                  </p>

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
    <!-- ================= End TalkShow Section ================= -->

  </main>

  @include('recent-schedule')
  @include('speaker-area')
  @include('venue-area')
  @include('sponsors')

@endsection


<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {

  document.querySelectorAll(".activity-scroll").forEach(slider => {

    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    let velocity = 0;
    let rafId = null;

    const momentum = () => {
      slider.scrollLeft += velocity;
      velocity *= 0.92;

      if (Math.abs(velocity) > 0.5) {
        rafId = requestAnimationFrame(momentum);
      }
    };

    slider.addEventListener("mousedown", (e) => {
      isDown = true;
      slider.classList.add("dragging");
      startX = e.pageX;
      scrollLeft = slider.scrollLeft;
      velocity = 0;
      cancelAnimationFrame(rafId);
    });

    slider.addEventListener("mousemove", (e) => {
      if (!isDown) return;
      e.preventDefault();

      const dx = e.pageX - startX;
      slider.scrollLeft = scrollLeft - dx;
      velocity = -dx * 0.25;
    });

    const stopDrag = () => {
      if (!isDown) return;
      isDown = false;
      slider.classList.remove("dragging");
      rafId = requestAnimationFrame(momentum);
    };

    slider.addEventListener("mouseup", stopDrag);
    slider.addEventListener("mouseleave", stopDrag);
  });

});
</script>


<style>
.activity-scroll {
  overflow-x: auto;
  overflow-y: hidden;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
  cursor: grab;
}

.activity-scroll.dragging {
  cursor: grabbing;
  scroll-snap-type: none; /* 🔥 MATIKAN SNAP SAAT DRAG */
}

.activity-scroll::-webkit-scrollbar {
  display: none;
}
.activity-scroll::-webkit-scrollbar{display:none;}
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
#activityScroll {
  cursor: grab;              /* tampil tangan saat hover */
}

#activityScroll:active {
  cursor: grabbing;          /* saat drag/klik tahan */
}


.card-body-flex {
  display: flex;
  flex-direction: column;
  height: 100%;
}

.title-limit {
  max-width: 220px;   /* atur sesuai kebutuhan */
  margin: 0 auto;     /* supaya tetap center */
}

.talkshow-close {
  position: absolute;
  top: 14px;
  right: 14px;
  z-index: 10;
}

.rounded-top-only {
  border-top-left-radius: 1.5rem;   /* sesuaikan dengan rounded card */
  border-top-right-radius: 1.5rem;
  border-bottom-left-radius: 0;
  border-bottom-right-radius: 0;
}

.activity-section {
  position: relative;
  padding: 40px 0 5px;
  /* background-image: url("/images/LOGO-WELLNEST-BIG.png"); */
  background-repeat: no-repeat;
  background-position: center;
  background-size: 450px auto; /* ⬅️ INI YANG MENGECILKAN */
}

/* overlay agar teks & card tetap kebaca */
.activity-section::before {
  content: "";
  /* position: absolute; */
  inset: 0;
  background: rgba(255, 255, 255, 0.7); putih transparan
  z-index: 1;
}

.activity-card {
  width: 300px;
  height: 350px;
  display: flex;
  flex-direction: column;
  background-color: #FFFFFF;
}
.talkshow-card {
  width: 300px;
  height: 320px;
  display: flex;
  flex-direction: column;
  background-color: #36AFB2;
  border-radius: 40px;   /* 🔥 ROUNDED CARD */
}

.talkshow-img {
  border-top-left-radius: 32.5px;
  border-top-right-radius: 32.5px;
}

/* BODY FLEX */
.card-body-flex {
  flex: 1;                 /* 🔥 KUNCI */
  display: flex;
  flex-direction: column;
}

/* BUTTON MORE */
.activity-more-btn {
  width: 100%;
  background-color: #ffffff !important; /* HIJAU */
  color: #2c8f92 !important;            /* TEKS PUTIH */
  font-weight: 600;
  font-size: 14px;
  padding: 12px 0;
  border-radius: 12px;
  border: none;
}

/* hover */
.activity-more-btn:hover {
  background-color: #2c8f92 !important;
  color: #FFFFFF !important;
}

/* Rounded hanya atas */
.rounded-top-only {
  border-top-left-radius: 1.5rem;
  border-top-right-radius: 1.5rem;
  border-bottom-left-radius: 0;
  border-bottom-right-radius: 0;
}
</style>

