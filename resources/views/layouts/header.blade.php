<!-- ================= HEADER DALAM WRAPPER PUTIH ================= -->
<div class="content-wrapper mx-auto position-relative" 
     style="background-color: #fff; max-width: 700px; min-height: 100vh; overflow: hidden;">

  <!-- Header -->
  <header class="bg-white shadow-sm sticky-top" style="z-index: 100;">
    <nav class="navbar navbar-light container d-flex justify-content-between align-items-center">
      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
        <img src="{{ asset('images/wellnest-logo.png') }}" alt="Logo" style="max-height: 70px;">
      </a>

      <!-- Burger Icon -->
      <button class="navbar-toggler border-0" type="button" id="sidebarToggle">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>
  </header>

  <!-- Sidebar (✅ overlay di atas konten) -->
  <div id="sidebarMenu" 
      class="position-absolute top-0 start-0 bg-white shadow-lg vh-100 p-4"
      style="
        width: 250px; 
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 300; /* di atas overlay dan konten */
        display: none;
      ">
    
    <!-- Tombol close -->
    <button type="button" 
            class="btn-close position-absolute top-0 end-0 m-3" 
            id="sidebarClose" 
            aria-label="Close"></button>

    <!-- Menu List -->
    <ul class="navbar-nav mt-5 text-start">
      <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('home') }}">Home</a></li>
      <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('about') }}">About</a></li>
      <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('event') }}">Events</a></li>
      <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('contact') }}">Contact</a></li>
      <li class="nav-item mt-3">
        <a class="btn text-white fw-semibold px-3 py-2 w-100" 
          href="{{ route('exhibitor.login') }}" 
          style="background-color: #1AA7A1; border-radius: 10px;">
          Exhibitor
        </a>
      </li>
    </ul>
  </div>

  <!-- Overlay (✅ di bawah sidebar tapi di atas konten) -->
  <div id="sidebarOverlay" 
      class="position-absolute top-0 start-0 w-100 h-100"
      style="
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(2px);
        z-index: 200; 
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
      ">
  </div>

  <!-- Konten Halaman -->
  <main class="container py-5">
    <h2>Contoh Konten Halaman</h2>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officiis, nihil!</p>
  </main>

</div>


<!-- ================= SCRIPT ================= -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("sidebarMenu");
    const overlay = document.getElementById("sidebarOverlay");
    const toggle = document.getElementById("sidebarToggle");
    const close = document.getElementById("sidebarClose");

    // Buka sidebar
    toggle.addEventListener("click", () => {
      sidebar.style.display = "block";
      overlay.style.display = "block";
      setTimeout(() => {
        sidebar.style.transform = "translateX(0)";
        overlay.style.opacity = "1";
      }, 10);
    });

    // Tutup sidebar
    const closeSidebar = () => {
      sidebar.style.transform = "translateX(-100%)";
      overlay.style.opacity = "0";
      setTimeout(() => {
        sidebar.style.display = "none";
        overlay.style.display = "none";
      }, 300);
    };

    close.addEventListener("click", closeSidebar);
    overlay.addEventListener("click", closeSidebar);
  });
</script>
