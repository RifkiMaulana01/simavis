<?php
// 1. Mulai sesi jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Catatan: Pengecekan otomatis role admin di halaman informasi publik 
// telah dilepas/dikondisikan agar pengunjung atau pelanggan biasa 
// dapat membaca informasi web dengan leluasa tanpa terpental otomatis ke dashboard staf.

// 3. Hubungkan ke file koneksi database
if (file_exists('koneksi.php')) {
    include_once 'koneksi.php';
} else {
    include_once '../koneksi.php';
}

// 4. Ambil data paket foto dari database
$query_paket = mysqli_query($conn, "SELECT * FROM paket_foto ORDER BY id ASC");
$data_paket = [];
if ($query_paket && mysqli_num_rows($query_paket) > 0) {
    while ($row = mysqli_fetch_assoc($query_paket)) {
        $data_paket[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>SIMAVIS - Vibes Studio Jatibarang</title>
  <link rel="icon" type="image/jpeg" href="asset/logo.jpeg">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style> 
    body { font-family: 'Inter', sans-serif; }
    .font-handwriting { font-family: 'Caveat', cursive; }

    @keyframes marquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(calc(-50% - 12px)); }
    }
    .animate-marquee {
      display: flex;
      width: max-content;
      animation: marquee 25s linear infinite;
    }
    .animate-marquee:hover {
      animation-play-state: paused;
    }
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }

    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body class="bg-[#FDFBF7] dark:bg-[#1A1614] text-[#3E2723] dark:text-[#F5EBE6] antialiased transition-colors duration-300">

  <!-- ================= SPLASH SCREEN ================= -->
  <div id="splashScreen" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-gradient-to-b from-[#F9F6F0] via-[#F2ECE6] to-[#E8DFD8] text-[#3E2723] overflow-hidden transition-all duration-700 ease-in-out">
    <div class="absolute w-[450px] h-[450px] bg-white/60 rounded-full blur-[120px] pointer-events-none animate-pulse"></div>
    <style>
      @keyframes splashDrop {
        0% { transform: translateY(-100vh) scale(.85); opacity: 0; }
        65% { transform: translateY(12px) scale(1.04); opacity: 1; }
        82% { transform: translateY(-5px) scale(.99); }
        100% { transform: translateY(0) scale(1); opacity: 1; }
      }
      @keyframes splashShimmer {
        0% { transform: translate(-100%, 100%) rotate(45deg); }
        100% { transform: translate(100%, -100%) rotate(45deg); }
      }
      @keyframes splashFadeIn { to { opacity: 1; transform: translateY(0); } }
      .splash-logo { animation: splashDrop 1.1s cubic-bezier(.28,.84,.42,1) both; }
      .splash-shimmer { position: relative; overflow: hidden; }
      .splash-shimmer::after {
        content: ''; position: absolute; inset: -50%;
        background: linear-gradient(45deg, transparent 35%, rgba(255,255,255,.5) 50%, transparent 65%);
        animation: splashShimmer 2.2s infinite ease-in-out; pointer-events: none;
      }
      .splash-content { opacity: 0; transform: translateY(10px); animation: splashFadeIn .8s ease-out .65s forwards; }
      .splash-hide { opacity: 0; transform: scale(1.04); filter: blur(8px); pointer-events: none; }
    </style>
    <div class="relative z-10 flex flex-col items-center gap-5 max-w-sm px-6 text-center">
      <div class="relative flex items-center justify-center">
        <div class="absolute w-36 h-36 bg-[#8D6E63]/10 rounded-full blur-xl animate-ping"></div>
        <div class="relative z-10 p-3 rounded-[28px] bg-white shadow-[0_20px_50px_rgba(62,39,35,0.15)] splash-logo splash-shimmer">
          <img src="asset/logo.jpeg" alt="Logo SIMAVIS" class="w-28 h-28 rounded-2xl object-cover">
        </div>
      </div>
      <div class="splash-content flex flex-col items-center gap-1">
        <h1 class="text-3xl font-black tracking-wider">SIMAVIS</h1>
        <p class="text-[#6D4C41] text-xs font-bold uppercase tracking-[0.3em]">Vibes Studio Jatibarang</p>
      </div>
      <div class="splash-content w-60 h-2 bg-[#3E2723]/10 rounded-full overflow-hidden mt-2 border border-[#3E2723]/10 shadow-inner p-0.5" style="animation-delay: .9s">
        <div id="loadingBar" class="h-full bg-gradient-to-r from-[#8D6E63] via-[#6D4C41] to-[#3E2723] rounded-full w-0 transition-all duration-700 ease-out"></div>
      </div>
      <span id="loadingText" class="splash-content text-[11px] text-[#6D4C41] font-semibold tracking-wide" style="animation-delay: 1s">Menyiapkan sistem studio profesional...</span>
    </div>
    <div class="absolute bottom-8 text-[10px] text-[#8D6E63]/70 font-medium tracking-wider">&copy; 2026 SIMAVIS Studio. All rights reserved.</div>
  </div>
  <!-- ================= END SPLASH SCREEN ================= -->


  <!-- ================= 0. TOP ANNOUNCEMENT BAR ================= -->
  <div class="w-full bg-[#3E2723] dark:bg-[#2A1B18] text-[#EFEBE9] text-[10px] sm:text-[11px] py-1.5 px-4 text-center font-medium tracking-wide flex justify-center items-center gap-2 transition-colors">
    <i class="fa-solid fa-camera-retro text-[#D7CCC8]"></i>
    <span>VIBES STUDIO JATIBARANG · ABADIKAN MOMEN TERBAIK ANDA BERSAMA KAMI</span>
  </div>

  <!-- ================= 1. NAVBAR ================= -->
  <header class="sticky top-0 z-50 w-full h-[60px] sm:h-[70px] px-4 lg:px-12 bg-white/90 dark:bg-[#231E1B]/90 backdrop-blur-md border-b border-[#D7CCC8]/40 dark:border-[#4E342E]/40 flex justify-between items-center shadow-xs transition-colors">
    <a href="web_informasi.php" class="flex items-center gap-2 sm:gap-2.5 shrink-0">
      <img src="asset/logo.jpeg" alt="Logo SIMAVIS" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg object-cover border border-[#3E2723]/20 shadow-xs" />
      <span class="text-[#3E2723] dark:text-white text-base sm:text-lg font-extrabold tracking-tight">SIMAVIS</span>
    </a>

    <!-- Navigasi dengan Indikator Warna Cokelat Aktif Otomatis sesuai Section -->
    <nav class="hidden md:flex items-center gap-2 bg-[#F5EBE6] dark:bg-[#2A1B18] p-1.5 rounded-full border border-[#D7CCC8]/60 dark:border-[#4E342E] text-xs font-semibold transition-colors">
      <a href="#beranda" id="nav-beranda" class="nav-link px-4 py-1.5 text-[#5D4037] dark:text-gray-300 rounded-full transition-all flex items-center gap-1.5">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
      <a href="#paket" id="nav-paket" class="nav-link px-4 py-1.5 text-[#5D4037] dark:text-gray-300 rounded-full transition-all flex items-center gap-1.5">
        <i class="fa-solid fa-box-open"></i>
        <span>Paket</span>
      </a>
      <a href="#galeri" id="nav-galeri" class="nav-link px-4 py-1.5 text-[#5D4037] dark:text-gray-300 rounded-full transition-all flex items-center gap-1.5">
        <i class="fa-solid fa-images"></i>
        <span>Galeri</span>
      </a>
      <a href="#tur3d" id="nav-tur3d" class="nav-link px-4 py-1.5 text-[#5D4037] dark:text-gray-300 rounded-full transition-all flex items-center gap-1.5">
        <i class="fa-solid fa-cube"></i>
        <span>Tur 3D</span>
      </a>
      <a href="#lokasi" id="nav-lokasi" class="nav-link px-4 py-1.5 text-[#5D4037] dark:text-gray-300 rounded-full transition-all flex items-center gap-1.5">
        <i class="fa-solid fa-map-location-dot"></i>
        <span>Lokasi</span>
      </a>
      <a href="#kontak" id="nav-kontak" class="nav-link px-4 py-1.5 text-[#5D4037] dark:text-gray-300 rounded-full transition-all flex items-center gap-1.5">
        <i class="fa-solid fa-phone"></i>
        <span>Kontak</span>
      </a>
    </nav>

    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
      <button onclick="toggleDarkMode()" id="themeToggleBtn" class="w-9 h-9 rounded-full bg-[#F5EBE6] dark:bg-[#2A1B18] border border-[#D7CCC8]/60 dark:border-[#4E342E] text-[#3E2723] dark:text-amber-400 flex items-center justify-center text-xs transition-transform active:scale-95" title="Ganti Mode Tampilan">
        <i id="themeIcon" class="fa-solid fa-moon"></i>
      </button>

      <?php if (isset($_SESSION['id_pelanggan'])) { ?>
        <a href="akun.php" class="text-[#3E2723] dark:text-gray-200 text-xs font-semibold hover:text-[#5D4037]">Riwayat Saya</a>
        <a href="logout.php" class="text-red-600 dark:text-red-400 text-xs font-semibold">Keluar</a>
      <?php } else { ?>
        <a href="login.php" class="text-[#3E2723] dark:text-gray-200 text-xs font-semibold hover:text-[#5D4037] mr-1">Masuk</a>
        <a href="login.php" class="h-8 sm:h-10 px-3.5 sm:px-5 bg-[#6D4C41] hover:bg-[#5D4037] transition-colors text-white text-[11px] sm:text-xs font-bold rounded-full flex items-center gap-1.5 shadow-md">
          <span>Booking</span>
          <i class="fa-solid fa-chevron-right text-[9px]"></i>
        </a>
      <?php } ?>
    </div>
  </header>

  <main class="w-full">

    <!-- ================= 2. HERO BANNER ================= -->
    <section id="beranda" class="w-full bg-[#F5EBE6] dark:bg-[#231E1B]/50 border-b border-[#D7CCC8]/40 dark:border-[#4E342E] relative overflow-hidden py-8 sm:py-12 lg:py-16 px-4 lg:px-12 transition-colors">
      <div class="max-w-[1140px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
        <div class="lg:col-span-5 flex flex-col gap-3 sm:gap-4 text-center lg:text-left reveal">
          <span class="text-[#5D4037] dark:text-[#D7CCC8] text-[10px] sm:text-xs font-bold tracking-widest uppercase bg-white/90 dark:bg-[#2A1B18] backdrop-blur-md px-3 py-1 rounded-full w-fit mx-auto lg:mx-0 border border-[#3E2723]/20 shadow-xs">
            Vibes Studio Jatibarang
          </span>
          <h1 class="text-3xl sm:text-4xl lg:text-5xl text-[#3E2723] dark:text-white font-handwriting leading-tight">
            Explore your imagination
          </h1>
          <p class="text-[#6D4C41] dark:text-gray-300 text-xs lg:text-sm leading-relaxed max-w-[420px] mx-auto lg:mx-0">
            Abadikan momen indah bersama keluarga, pasangan, dan teman terbaik Anda di studio foto modern bersuasana hangat.
          </p>
          <div class="flex items-center justify-center lg:justify-start gap-2.5 sm:gap-3 pt-1">
            <a href="login.php" class="h-9 sm:h-10 px-4 sm:px-6 bg-[#3E2723] hover:bg-[#5D4037] text-white text-xs font-bold rounded-xl flex items-center gap-2 shadow-md transition-all">
              <span>Pilih Sesi Foto</span>
              <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
            <a href="#galeri" class="h-9 sm:h-10 px-4 sm:px-5 bg-white dark:bg-[#2A1B18] text-[#3E2723] dark:text-white hover:bg-gray-50 dark:hover:bg-[#3E2723] border border-[#D7CCC8] dark:border-[#4E342E] text-xs font-semibold rounded-xl flex items-center transition-all">
              Lihat Galeri
            </a>
          </div>
        </div>

        <div class="lg:col-span-7 relative flex justify-center items-center py-2 sm:py-6 reveal">
          <div class="grid grid-cols-3 gap-2 sm:gap-3 w-full max-w-[560px]">
            <div class="bg-white dark:bg-[#2A1B18] p-1.5 sm:p-2 pb-3 sm:pb-5 rounded-lg shadow-md border border-[#D7CCC8]/60 dark:border-[#4E342E] transform -rotate-3 hover:rotate-0 transition-transform duration-300">
              <img src="asset/contoh6.jpeg" alt="Couple" class="w-full h-[120px] sm:h-[160px] lg:h-[200px] object-cover rounded-md">
              <span class="text-[9px] sm:text-[10px] text-center block mt-1.5 font-handwriting text-[#6D4C41] dark:text-gray-300 sm:text-base">Couple Session</span>
            </div>
            <div class="bg-white dark:bg-[#2A1B18] p-1.5 sm:p-2 pb-3 sm:pb-5 rounded-lg shadow-xl border border-[#3E2723]/30 transform rotate-2 scale-105 z-10 hover:scale-110 transition-transform duration-300">
              <img src="asset/contoh4.jpeg" alt="Bestie" class="w-full h-[130px] sm:h-[170px] lg:h-[210px] object-cover rounded-md">
              <span class="text-[9px] sm:text-[10px] text-center block mt-1.5 font-handwriting text-[#5D4037] dark:text-[#D7CCC8] font-bold sm:text-lg">Self Photo</span>
            </div>
            <div class="bg-white dark:bg-[#2A1B18] p-1.5 sm:p-2 pb-3 sm:pb-5 rounded-lg shadow-md border border-[#D7CCC8]/60 dark:border-[#4E342E] transform -rotate-2 hover:rotate-0 transition-transform duration-300">
              <img src="asset/contoh1.jpeg" alt="Gang" class="w-full h-[120px] sm:h-[160px] lg:h-[200px] object-cover rounded-md">
              <span class="text-[9px] sm:text-[10px] text-center block mt-1.5 font-handwriting text-[#6D4C41] dark:text-gray-300 sm:text-base">Gang Vibes</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 3. FEATURES SECTION ================= -->
    <section id="studio" class="px-4 lg:px-12 py-6 sm:py-8 bg-white dark:bg-[#231E1B] border-b border-[#D7CCC8]/40 dark:border-[#4E342E] transition-colors">
      <div class="max-w-[1140px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-6 reveal">
        <div class="flex items-start gap-3 p-3.5 sm:p-4 bg-[#FDFBF7] dark:bg-[#1A1614] rounded-xl border border-[#D7CCC8]/60 dark:border-[#4E342E]">
          <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center shrink-0">
            <i class="fa-solid fa-face-smile text-[#5D4037] dark:text-[#D7CCC8] text-base sm:text-lg"></i>
          </div>
          <div class="flex flex-col gap-0.5">
            <h4 class="text-[#3E2723] dark:text-white text-xs font-bold">Hasil yang Terasa Personal</h4>
            <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] leading-relaxed">Arahan pose dan editing natural, sesuai karakter Anda.</p>
          </div>
        </div>

        <div class="flex items-start gap-3 p-3.5 sm:p-4 bg-[#FDFBF7] dark:bg-[#1A1614] rounded-xl border border-[#D7CCC8]/60 dark:border-[#4E342E]">
          <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center shrink-0">
            <i class="fa-solid fa-calendar-check text-[#5D4037] dark:text-[#D7CCC8] text-base sm:text-lg"></i>
          </div>
          <div class="flex flex-col gap-0.5">
            <h4 class="text-[#3E2723] dark:text-white text-xs font-bold">Booking Praktis & Cepat</h4>
            <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] leading-relaxed">Pilih paket dan cek sesi yang tersedia secara langsung.</p>
          </div>
        </div>

        <div class="flex items-start gap-3 p-3.5 sm:p-4 bg-[#FDFBF7] dark:bg-[#1A1614] rounded-xl border border-[#D7CCC8]/60 dark:border-[#4E342E]">
          <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center shrink-0">
            <i class="fa-solid fa-cloud-arrow-down text-[#5D4037] dark:text-[#D7CCC8] text-base sm:text-lg"></i>
          </div>
          <div class="flex flex-col gap-0.5">
            <h4 class="text-[#3E2723] dark:text-white text-xs font-bold">Akses Album Digital</h4>
            <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] leading-relaxed">Pilih, unduh, dan simpan hasil foto di akun Anda.</p>
          </div>
        </div>
      </div>
    </section>

<!-- ================= 4. PRICING / PAKET & TEMA SECTION ================= -->
    <section id="paket" class="px-4 lg:px-12 py-10 sm:py-14 bg-[#FDFBF7] dark:bg-[#1A1614] transition-colors">
      <div class="max-w-[1000px] mx-auto flex flex-col gap-8 reveal">
        
        <!-- Header Price List ala Pamflet -->
        <div class="text-center flex flex-col items-center gap-3">
          <h2 class="text-3xl sm:text-4xl font-serif font-bold text-[#3E2723] dark:text-white tracking-wide">Price List & Tema Studio</h2>
          <p class="text-xs sm:text-sm text-[#6D4C41] dark:text-gray-300 max-w-lg">Pilih studio atau paket foto favoritmu. Setiap studio memiliki berbagai variasi tema estetik lengkap dengan rincian harga dan kapasitasnya.</p>
          <div class="inline-block px-6 py-2 bg-[#5D4037] text-white rounded-full text-xs sm:text-sm font-bold tracking-widest uppercase shadow-md mt-1">
            VIBES STUDIO PACKAGES
          </div>
        </div>

        <!-- Kartu Daftar Paket Utama & Sub Tema Terhubung Master Tema -->
        <div class="flex flex-col gap-6">
          <?php foreach ($data_paket as $pkt) { 
              $nama_studio = $pkt['nama_paket'] ?? 'Paket Studio';
              $deskripsi_studio = $pkt['deskripsi'] ?? '';
              $sub_tema_list = array_filter(array_map('trim', explode(',', $pkt['sub_tema'] ?? '')));
          ?>
            <div class="bg-white dark:bg-[#231E1B] rounded-2xl p-5 sm:p-7 border border-[#D7CCC8]/80 dark:border-[#4E342E] shadow-sm relative overflow-hidden transition-all">
              
              <div class="flex flex-col gap-5">
                <!-- Info Utama Studio / Paket -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-[#D7CCC8]/40 dark:border-[#4E342E] pb-4">
                  <div>
                    <h3 class="text-xl sm:text-2xl font-bold text-[#3E2723] dark:text-white tracking-tight"><?= htmlspecialchars($nama_studio); ?></h3>
                    <p class="text-[#6D4C41] dark:text-gray-300 text-xs sm:text-sm mt-1"><?= htmlspecialchars($deskripsi_studio); ?></p>
                  </div>
                  <a href="login.php?paket=<?= urlencode($nama_studio); ?>" class="px-5 py-2.5 bg-[#3E2723] hover:bg-[#5D4037] text-white text-xs font-bold rounded-xl flex items-center gap-2 transition-colors shadow-xs shrink-0">
                    <span>Pilih Studio Ini</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                  </a>
                </div>

                <!-- Bagian Grid Pilihan Tema / Background yang Tersedia di Studio Ini -->
                <div class="flex flex-col gap-3">
                  <span class="text-xs font-bold text-[#5D4037] dark:text-[#D7CCC8] uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-palette"></i> Pilihan Tema & Background di Studio Ini:
                  </span>

                  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    <?php 
                    if (empty($sub_tema_list)) {
                        echo '<span class="text-xs text-gray-400 italic col-span-2">Belum ada sub-tema khusus (Menggunakan Standard Studio Theme).</span>';
                    } else {
                        foreach ($sub_tema_list as $st) {
                            // Ambil detail foto, harga, durasi, dan kapasitas dari tabel master_tema secara dinamis
                            $q_t_detail = mysqli_query($conn, "SELECT * FROM master_tema WHERE nama_tema = '" . mysqli_real_escape_string($conn, $st) . "' LIMIT 1");
                            $t_det = mysqli_fetch_assoc($q_t_detail);
                            $t_harga = $t_det['harga'] ?? ($pkt['harga'] ?? 50000);
                            $t_kapasitas = $t_det['kapasitas'] ?? '1-2 Orang';
                            $t_waktu = $t_det['waktu'] ?? '15 Menit';
                            $t_foto = !empty($t_det['foto']) ? 'asset/' . $t_det['foto'] : '';
                    ?>
                    <div class="bg-[#FDFBF7] dark:bg-[#1A1614] rounded-xl p-2.5 border border-[#D7CCC8]/60 dark:border-[#4E342E] flex flex-col justify-between gap-2 shadow-2xs">
                      <?php if (!empty($t_foto)) { ?>
                        <div class="w-full h-20 sm:h-24 rounded-lg overflow-hidden bg-[#EFEBE9] dark:bg-[#332724] border border-[#D7CCC8]/30">
                          <img src="<?= htmlspecialchars($t_foto); ?>" alt="<?= htmlspecialchars($st); ?>" class="w-full h-full object-cover">
                        </div>
                      <?php } else { ?>
                        <div class="w-full h-20 sm:h-24 rounded-lg bg-[#EFEBE9]/60 dark:bg-[#332724]/60 flex flex-col items-center justify-center text-[#8D6E63] text-[10px] gap-1 border border-dashed border-[#D7CCC8]">
                          <i class="fa-solid fa-image text-sm"></i>
                          <span>Tanpa Foto</span>
                        </div>
                      <?php } ?>

                      <div class="flex flex-col gap-0.5">
                        <span class="text-xs font-bold text-[#3E2723] dark:text-white truncate"><?= htmlspecialchars($st); ?></span>
                        <span class="text-[11px] font-semibold text-[#5D4037] dark:text-[#D7CCC8]">Rp <?= number_format($t_harga, 0, ',', '.'); ?></span>
                      </div>

                      <div class="flex items-center justify-between text-[9px] text-[#6D4C41] dark:text-gray-400 pt-1.5 border-t border-[#D7CCC8]/30 dark:border-[#4E342E]">
                        <span><i class="fa-regular fa-clock mr-0.5"></i><?= htmlspecialchars($t_waktu); ?></span>
                        <span><i class="fa-solid fa-users mr-0.5"></i><?= htmlspecialchars($t_kapasitas); ?></span>
                      </div>
                    </div>
                    <?php 
                        }
                    }
                    ?>
                  </div>
                </div>

              </div>

            </div>
          <?php } ?>
        </div>

        <!-- Kotak Add On & Informasi Tambahan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-2">
          
          <!-- Add On Box -->
          <div class="bg-[#5D4037] text-[#FDFBF7] p-5 sm:p-6 rounded-2xl shadow-md flex flex-col justify-between">
            <h4 class="text-base font-bold uppercase tracking-wider mb-3 border-b border-white/20 pb-2 flex items-center gap-2">
              <i class="fa-solid fa-circle-plus text-amber-300"></i> Add On (Tambahan Sesi)
            </h4>
            <ul class="space-y-2 text-xs">
              <li class="flex justify-between items-center py-1 border-b border-white/10">
                <span>Extra time (5 menit)</span>
                <span class="font-bold bg-white/10 px-2.5 py-0.5 rounded">Rp 15.000</span>
              </li>
              <li class="flex justify-between items-center py-1 border-b border-white/10">
                <span>Extra person / orang</span>
                <span class="font-bold bg-white/10 px-2.5 py-0.5 rounded">Rp 15.000</span>
              </li>
              <li class="flex justify-between items-center py-1 border-b border-white/10">
                <span>Cetak foto 4R</span>
                <span class="font-bold bg-white/10 px-2.5 py-0.5 rounded">Rp 5.000</span>
              </li>
              <li class="flex justify-between items-center py-1">
                <span>Keychain (Gantungan kunci)</span>
                <span class="font-bold bg-white/10 px-2.5 py-0.5 rounded">Rp 10.000</span>
              </li>
            </ul>
          </div>

          <!-- Concept & Info Box -->
          <div class="bg-white dark:bg-[#231E1B] p-5 sm:p-6 rounded-2xl border border-[#D7CCC8]/80 dark:border-[#4E342E] shadow-sm flex flex-col justify-between">
            <h4 class="text-base font-bold uppercase tracking-wider mb-3 border-b border-[#D7CCC8]/40 dark:border-[#4E342E] pb-2 text-[#3E2723] dark:text-white flex items-center gap-2">
              <i class="fa-solid fa-palette text-[#5D4037]"></i> Fasilitas & Ketentuan
            </h4>
            <div class="space-y-3 text-xs text-[#3E2723] dark:text-gray-300">
              <div class="flex items-start gap-2">
                <span class="font-bold bg-[#F5EBE6] dark:bg-[#3E2723] px-2 py-0.5 rounded text-[#5D4037] dark:text-white shrink-0">Digital</span>
                <p>Seluruh file foto sesi dikirimkan penuh melalui Google Drive tanpa terkecuali.</p>
              </div>
              <div class="flex items-start gap-2">
                <span class="font-bold bg-[#F5EBE6] dark:bg-[#3E2723] px-2 py-0.5 rounded text-[#5D4037] dark:text-white shrink-0">Studio</span>
                <p>Vibes Studio Foto Jatibarang · Jl. Banjarsari, Bulak, Jatibarang Indramayu.</p>
              </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[#D7CCC8]/40 dark:border-[#4E342E] text-[11px] text-[#6D4C41] dark:text-gray-400 text-center">
              📍 Instagram: <strong>@vibesstudio.im</strong>
            </div>
          </div>

        </div>

      </div>
    </section>
    
    <!-- ================= 5. GALERI SECTION ================= -->
    <section id="galeri" class="px-4 lg:px-12 py-8 sm:py-12 bg-white dark:bg-[#231E1B] overflow-hidden transition-colors">
      <div class="max-w-[1140px] mx-auto flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-row justify-between items-end gap-4 reveal">
          <div class="flex flex-col gap-1">
            <span class="text-[#5D4037] dark:text-[#D7CCC8] text-[10px] sm:text-[11px] font-bold tracking-wider uppercase">PORTOFOLIO KAMI</span>
            <h2 class="text-[#3E2723] dark:text-white text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">Cerita nyata. Ekspresi yang jujur.</h2>
          </div>
          <span class="text-[#6D4C41] dark:text-gray-400 text-[11px] sm:text-xs font-medium">
            <i class="fa-solid fa-arrows-left-right text-[#5D4037] dark:text-[#D7CCC8] mr-1"></i> Auto-scroll
          </span>
        </div>

        <div class="relative w-full overflow-x-auto no-scrollbar group reveal">
          <div id="autoScrollTrack" class="flex gap-4 sm:gap-6 w-max py-2 animate-marquee">
            <?php 
            $galeri_items = [
                ['img' => 'asset/contoh6.jpeg', 'tag' => 'Couple', 'title' => 'Couple VibesPackage', 'desc' => 'Vibes Studio Jatibarang'],
                ['img' => 'asset/contoh4.jpeg', 'tag' => 'Bestie', 'title' => 'Bestie VibesPackage', 'desc' => 'Vibes Studio Jatibarang'],
                ['img' => 'asset/contoh1.jpeg', 'tag' => 'Gang', 'title' => 'Gang VibesPackage', 'desc' => 'Vibes Studio Jatibarang'],
                ['img' => 'asset/contoh3.jpeg', 'tag' => 'Studio', 'title' => 'Basic & Homey Concept', 'desc' => 'Vibes Studio Jatibarang'],
                ['img' => 'asset/contoh2.jpeg', 'tag' => 'Portrait', 'title' => 'Self Photo Session', 'desc' => 'Vibes Studio Jatibarang'],
                ['img' => 'asset/contoh5.jpeg', 'tag' => 'Family', 'title' => 'Warmth & Joy', 'desc' => 'Vibes Studio Jatibarang']
            ];

            foreach($galeri_items as $item) { 
            ?>
              <div class="w-[240px] sm:w-[280px] lg:w-[340px] bg-white dark:bg-[#1A1614] rounded-2xl overflow-hidden border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col shrink-0 group/card cursor-pointer">
                <div class="relative overflow-hidden h-[180px] sm:h-[220px] lg:h-[250px]">
                  <img class="w-full h-full object-cover group-hover/card:scale-110 transition-transform duration-500 ease-out" src="<?= $item['img']; ?>" alt="<?= $item['title']; ?>" />
                  <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 bg-black/50 backdrop-blur-md text-[#EFEBE9] text-[9px] sm:text-[10px] font-semibold rounded-lg">
                    <?= $item['tag']; ?>
                  </span>
                </div>
                <div class="p-3.5 sm:p-4 flex flex-col gap-0.5 bg-white dark:bg-[#1A1614] transition-colors">
                  <h4 class="text-[#3E2723] dark:text-white text-xs sm:text-sm font-bold group-hover/card:text-[#5D4037] transition-colors"><?= $item['title']; ?></h4>
                  <span class="text-[#6D4C41] dark:text-gray-400 text-[10px] sm:text-[11px]"><?= $item['desc']; ?></span>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 5B. TUR 3D STUDIO ================= -->
    <section id="tur3d" class="px-4 lg:px-12 py-8 sm:py-12 bg-[#FDFBF7] dark:bg-[#1A1614] transition-colors">
      <div class="max-w-[1140px] mx-auto flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-col gap-1 reveal">
          <span class="text-[#5D4037] dark:text-[#D7CCC8] text-[10px] sm:text-[11px] font-bold tracking-wider uppercase">TUR VIRTUAL</span>
          <h2 class="text-[#3E2723] dark:text-white text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">Lihat studio kami dari segala sisi.</h2>
          <p class="text-[#6D4C41] dark:text-gray-300 text-xs leading-relaxed max-w-[600px]">Geser ke kiri atau kanan untuk memutar pandangan, atau pilih sudut lihat di bawah.</p>
        </div>
        <div class="relative w-full rounded-2xl overflow-hidden border border-[#D7CCC8]/60 dark:border-[#4E342E] bg-[#E9E4DC] dark:bg-[#2A1B18] shadow-sm reveal">
          <div id="studio3dBox" class="w-full h-[320px] sm:h-[440px] lg:h-[520px]">
            <canvas id="studio3dCanvas" class="w-full h-full block cursor-grab" style="touch-action:pan-y"></canvas>
          </div>
          <div id="studio3dLoading" class="absolute inset-0 flex items-center justify-center text-xs text-[#6D4C41] dark:text-gray-300 pointer-events-none">Memuat studio 3D...</div>
          <div class="absolute bottom-3 inset-x-0 flex justify-center gap-2">
            <button type="button" data-az3d="-62" class="s3d-btn px-4 py-2 rounded-full text-xs font-semibold border border-[#D7CCC8] dark:border-[#4E342E] bg-white dark:bg-[#231E1B] text-[#3E2723] dark:text-white">Kiri</button>
            <button type="button" data-az3d="0" class="s3d-btn px-4 py-2 rounded-full text-xs font-semibold border border-[#D7CCC8] dark:border-[#4E342E] bg-[#3E2723] text-white">Depan</button>
            <button type="button" data-az3d="62" class="s3d-btn px-4 py-2 rounded-full text-xs font-semibold border border-[#D7CCC8] dark:border-[#4E342E] bg-white dark:bg-[#231E1B] text-[#3E2723] dark:text-white">Kanan</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 6. 3 LANGKAH BOOKING ================= -->
    <section class="px-4 lg:px-12 py-8 sm:py-12 bg-[#FDFBF7] dark:bg-[#1A1614] transition-colors">
      <div class="max-w-[1140px] mx-auto flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-col gap-1 reveal">
          <span class="text-[#5D4037] dark:text-[#D7CCC8] text-[10px] sm:text-[11px] font-bold tracking-wider uppercase">CARA PEMESANAN</span>
          <h2 class="text-[#3E2723] dark:text-white text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">Booking cepat dalam 3 langkah mudah.</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 reveal">
          <div class="p-4 sm:p-5 bg-white dark:bg-[#231E1B] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm flex flex-col gap-2.5 sm:gap-3 transition-colors">
            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] font-extrabold text-sm sm:text-base">01</div>
            <h4 class="text-[#3E2723] dark:text-white text-xs sm:text-sm font-bold">Masuk ke Akun Anda</h4>
            <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] sm:text-xs leading-relaxed">Login untuk mengamankan slot sesi foto dan melacak status pemesanan Anda.</p>
          </div>

          <div class="p-4 sm:p-5 bg-white dark:bg-[#231E1B] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm flex flex-col gap-2.5 sm:gap-3 transition-colors">
            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] font-extrabold text-sm sm:text-base">02</div>
            <h4 class="text-[#3E2723] dark:text-white text-xs sm:text-sm font-bold">Pilih Paket & Jam Sesi</h4>
            <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] sm:text-xs leading-relaxed">Tentukan pilihan Vibes Package serta konsep background yang kamu inginkan.</p>
          </div>

          <div class="p-4 sm:p-5 bg-white dark:bg-[#231E1B] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm flex flex-col gap-2.5 sm:gap-3 transition-colors">
            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] font-extrabold text-sm sm:text-base">03</div>
            <h4 class="text-[#3E2723] dark:text-white text-xs sm:text-sm font-bold">Konfirmasi & Nikmati Sesi</h4>
            <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] sm:text-xs leading-relaxed">Lakukan konfirmasi pembayaran dan datang langsung ke studio kami!</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 7. BANNER CTA ================= -->
    <section id="booking" class="px-4 lg:px-12 py-4 sm:py-6 reveal">
      <div class="max-w-[1140px] mx-auto p-5 sm:p-8 bg-[#3E2723] border border-[#5D4037] rounded-2xl flex flex-col sm:flex-row justify-between items-center gap-4 sm:gap-6 shadow-md text-white text-center sm:text-left">
        <div class="flex flex-col gap-1 sm:gap-1.5">
          <span class="text-[9px] sm:text-[10px] font-bold tracking-widest text-[#D7CCC8] uppercase">SAVE YOUR MEMORIES HERE</span>
          <h2 class="text-xl sm:text-2xl font-bold leading-tight">Momen berikutnya dimulai di sini.</h2>
          <p class="text-[11px] sm:text-xs text-[#EFEBE9]/80">Amankan slot sesi self photo favorit Anda sekarang di Vibes Studio Jatibarang.</p>
        </div>
        <a href="login.php" class="h-9 sm:h-10 px-5 sm:px-6 bg-[#F5EBE6] hover:bg-white transition-colors text-[#3E2723] font-bold text-xs rounded-xl flex items-center justify-center gap-2 shrink-0 shadow-sm w-full sm:w-auto">
          <span>Booking Sekarang</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </section>

    <!-- ================= 8. SECTION LOKASI GOOGLE MAPS ================= -->
    <section id="lokasi" class="px-4 lg:px-12 py-8 sm:py-12 bg-white dark:bg-[#231E1B] border-t border-b border-[#D7CCC8]/40 dark:border-[#4E342E] transition-colors">
      <div class="max-w-[1140px] mx-auto flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-col gap-1 reveal">
          <span class="text-[#5D4037] dark:text-[#D7CCC8] text-[10px] sm:text-[11px] font-bold tracking-wider uppercase">KUNJUNGI STUDIO KAMI</span>
          <h2 class="text-[#3E2723] dark:text-white text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">Lokasi & Petunjuk Arah</h2>
          <p class="text-[#6D4C41] dark:text-gray-300 text-xs leading-relaxed max-w-[600px]">Jl. Banjarsari, Bulak, Jatibarang Indramayu. Samping jalan strategis, mudah diakses kendaraan roda 2 maupun 4.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-center reveal">
          <div class="lg:col-span-5 p-4 sm:p-6 bg-[#FDFBF7] dark:bg-[#1A1614] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] flex flex-col gap-4 sm:gap-5 shadow-sm transition-colors">
            <div class="flex items-start gap-3">
              <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] shrink-0 text-base sm:text-lg">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div class="flex flex-col gap-0.5 sm:gap-1">
                <h4 class="text-[#3E2723] dark:text-white text-xs sm:text-sm font-bold">Vibes Studio Jatibarang</h4>
                <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] sm:text-xs leading-relaxed">Jl. Banjarsari, Bulak, Jatibarang Indramayu</p>
              </div>
            </div>

            <div class="flex items-start gap-3">
              <div class="w-9 h-9 sm:w-10 sm:h-10 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-xl flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] shrink-0 text-base sm:text-lg">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div class="flex flex-col gap-0.5 sm:gap-1">
                <h4 class="text-[#3E2723] dark:text-white text-xs sm:text-sm font-bold">Jam Operasional Studio</h4>
                <p class="text-[#6D4C41] dark:text-gray-300 text-[11px] sm:text-xs leading-relaxed">Setiap Hari: 09.00 – 20.00 WIB<br/><span class="text-[#5D4037] dark:text-[#D7CCC8] font-semibold">Buka setiap hari termasuk akhir pekan!</span></p>
              </div>
            </div>

            <a href="https://maps.app.goo.gl/99af2a98df422090" target="_blank" class="mt-1 h-9 sm:h-10 bg-[#3E2723] hover:bg-[#5D4037] text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-sm transition-colors">
              <i class="fa-solid fa-map-location-dot"></i>
              <span>Buka Petunjuk Arah (Google Maps)</span>
            </a>
          </div>

          <div class="lg:col-span-7 w-full h-[260px] sm:h-[320px] lg:h-[360px] rounded-2xl overflow-hidden border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm bg-white dark:bg-[#1A1614] p-1.5 transition-colors">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.209608612605!2d108.31032197475332!3d-6.475624393516204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6ec7007b9fe7a1%3A0x99af2a98df422090!2sVIBES%20STUDIO!5e1!3m2!1sid!2sid!4v1794287022355!5m2!1sid!2sid" 
              width="100%" 
              height="100%" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="strict-origin-when-cross-origin"
              class="rounded-xl">
            </iframe>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 9. KATA MEREKA / TESTIMONIAL ================= -->
    <section id="kontak" class="px-4 lg:px-12 py-8 sm:py-12 bg-[#FDFBF7] dark:bg-[#1A1614] transition-colors">
      <div class="max-w-[1140px] mx-auto flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-col gap-1 reveal">
          <span class="text-[#5D4037] dark:text-[#D7CCC8] text-[10px] sm:text-[11px] font-bold tracking-wider uppercase">ULASAN PELANGGAN</span>
          <h2 class="text-[#3E2723] dark:text-white text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">Pengalaman berkesan, dari awal hingga akhir.</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 reveal">
          <div class="p-4 sm:p-5 bg-white dark:bg-[#231E1B] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm flex flex-col gap-3 justify-between transition-colors">
            <div class="flex flex-col gap-1.5 sm:gap-2">
              <div class="text-[#8D6E63] text-xs">★★★★★</div>
              <p class="text-[#3E2723] dark:text-gray-200 text-xs leading-relaxed">“Seru banget self photo di Vibes Studio! Hasilnya langsung dapet semua via G-Drive plus dapat cetakan 4R.”</p>
            </div>
            <div class="flex items-center gap-2.5 pt-2.5 sm:pt-3 border-t border-[#D7CCC8]/40 dark:border-[#4E342E]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-full flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] text-[10px] font-bold shrink-0">NA</div>
              <div class="flex flex-col">
                <span class="text-[#3E2723] dark:text-white text-xs font-bold">Nadia & Arif</span>
                <span class="text-[#6D4C41] dark:text-gray-400 text-[10px]">Couple VibesPackage</span>
              </div>
            </div>
          </div>

          <div class="p-4 sm:p-5 bg-white dark:bg-[#231E1B] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm flex flex-col gap-3 justify-between transition-colors">
            <div class="flex flex-col gap-1.5 sm:gap-2">
              <div class="text-[#8D6E63] text-xs">★★★★★</div>
              <p class="text-[#3E2723] dark:text-gray-200 text-xs leading-relaxed">“Bestie package worth it banget! Background birunya homey dan estetik banget buat foto bareng sahabat.”</p>
            </div>
            <div class="flex items-center gap-2.5 pt-2.5 sm:pt-3 border-t border-[#D7CCC8]/40 dark:border-[#4E342E]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-full flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] text-[10px] font-bold shrink-0">DS</div>
              <div class="flex flex-col">
                <span class="text-[#3E2723] dark:text-white text-xs font-bold">Dewi Santoso</span>
                <span class="text-[#6D4C41] dark:text-gray-400 text-[10px]">Bestie VibesPackage</span>
              </div>
            </div>
          </div>

          <div class="p-4 sm:p-5 bg-white dark:bg-[#231E1B] rounded-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] shadow-sm flex flex-col gap-3 justify-between transition-colors">
            <div class="flex flex-col gap-1.5 sm:gap-2">
              <div class="text-[#8D6E63] text-xs">★★★★★</div>
              <p class="text-[#3E2723] dark:text-gray-200 text-xs leading-relaxed">“Datang bareng geng sekolah, muat banyak dan harganya terjangkau banget. Recommended!”</p>
            </div>
            <div class="flex items-center gap-2.5 pt-2.5 sm:pt-3 border-t border-[#D7CCC8]/40 dark:border-[#4E342E]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 bg-[#F5EBE6] dark:bg-[#3E2723]/30 rounded-full flex items-center justify-center text-[#5D4037] dark:text-[#D7CCC8] text-[10px] font-bold shrink-0">RP</div>
              <div class="flex flex-col">
                <span class="text-[#3E2723] dark:text-white text-xs font-bold">Rizky Pratama</span>
                <span class="text-[#6D4C41] dark:text-gray-400 text-[10px]">Gang VibesPackage</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ================= 10. FOOTER ================= -->
  <footer class="px-4 lg:px-12 pt-8 sm:pt-10 pb-6 bg-white dark:bg-[#231E1B] border-t border-[#D7CCC8]/40 dark:border-[#4E342E] transition-colors">
    <div class="max-w-[1140px] mx-auto flex flex-col gap-6 sm:gap-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-6 sm:gap-8">
        <div class="md:col-span-4 flex flex-col gap-2.5 sm:gap-3">
          <div class="flex items-center gap-2">
            <img src="asset/logo.jpeg" alt="Logo SIMAVIS" class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg object-cover" onerror="this.src='https://placehold.co/32x32'" />
            <span class="text-[#3E2723] dark:text-white text-base sm:text-lg font-extrabold tracking-tight">SIMAVIS</span>
          </div>
          <p class="text-[#6D4C41] dark:text-gray-300 text-xs leading-relaxed">Sistem Manajemen Informasi Studio Foto untuk Vibes Studio Jatibarang. Dari pemesanan paket foto, jadwal sesi, hingga akses hasil foto digital.</p>
        </div>

        <div class="md:col-span-2 flex flex-col gap-2 text-xs">
          <span class="text-[#3E2723] dark:text-white font-bold">Navigasi</span>
          <a href="#beranda" class="text-[#6D4C41] dark:text-gray-300 hover:text-[#5D4037] transition-colors">Beranda</a>
          <a href="#paket" class="text-[#6D4C41] dark:text-gray-300 hover:text-[#5D4037] transition-colors">Paket & Harga</a>
          <a href="#galeri" class="text-[#6D4C41] dark:text-gray-300 hover:text-[#5D4037] transition-colors">Portofolio</a>
          <a href="#lokasi" class="text-[#6D4C41] dark:text-gray-300 hover:text-[#5D4037] transition-colors">Lokasi</a>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2.5 text-xs">
          <span class="text-[#3E2723] dark:text-white font-bold">Hubungi Kami</span>
          <div class="flex flex-col gap-2 text-[#6D4C41] dark:text-gray-300">
            <a href="https://instagram.com/vibesstudio.im" target="_blank" class="flex items-center gap-2.5 hover:text-[#5D4037] transition-colors">
              <i class="fa-brands fa-instagram text-sm text-[#5D4037] dark:text-[#D7CCC8] w-4 text-center"></i>
              <span>@vibesstudio.im</span>
            </a>
            <a href="https://wa.me/6282111174879" target="_blank" class="flex items-center gap-2.5 hover:text-[#5D4037] transition-colors">
              <i class="fa-brands fa-whatsapp text-sm text-[#5D4037] dark:text-[#D7CCC8] w-4 text-center"></i>
              <span>+62 821-1117-4879</span>
            </a>
            <a href="https://tiktok.com/@vibesstudio.im" target="_blank" class="flex items-center gap-2.5 hover:text-[#5D4037] transition-colors">
              <i class="fa-brands fa-tiktok text-sm text-[#5D4037] dark:text-[#D7CCC8] w-4 text-center"></i>
              <span>vibesstudio.im</span>
            </a>
          </div>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2 text-xs">
          <span class="text-[#3E2723] dark:text-white font-bold">Jam Operasional</span>
          <p class="text-[#6D4C41] dark:text-gray-300 leading-relaxed">
            <i class="fa-solid fa-clock text-[#5D4037] dark:text-[#D7CCC8] mr-1"></i> Setiap Hari: 09.00 – 20.00 WIB<br/>
            <i class="fa-solid fa-location-dot text-[#5D4037] dark:text-[#D7CCC8] mr-1 mt-1"></i> Jatibarang, Indramayu
          </p>
        </div>
      </div>

      <div class="pt-4 border-t border-[#D7CCC8]/40 dark:border-[#4E342E] flex flex-col sm:flex-row justify-between items-center gap-2 text-[10px] sm:text-[11px] text-[#6D4C41] dark:text-gray-400 text-center sm:text-left">
        <span>© 2026 SIMAVIS. Setiap momen punya cerita.</span>
      </div>
    </div>
  </footer>

  <!-- ================= FLOATING CHATBOT WIDGET ================= -->
  <div class="fixed bottom-5 right-5 z-50">
    <button onclick="toggleChatbot()" id="chatBtn" class="w-14 h-14 bg-[#3E2723] hover:bg-[#5D4037] border border-[#5D4037] text-[#EFEBE9] rounded-full shadow-2xl flex items-center justify-center text-xl transition-transform hover:scale-105 active:scale-95">
      <i class="fa-solid fa-comment-dots"></i>
    </button>

    <div id="chatWindow" class="hidden absolute bottom-16 right-0 w-[320px] sm:w-[360px] bg-white dark:bg-[#231E1B] rounded-2xl shadow-2xl border border-[#D7CCC8]/60 dark:border-[#4E342E] flex flex-col overflow-hidden transition-all duration-300">
      
      <div class="bg-[#3E2723] dark:bg-[#1A1614] text-white p-3.5 flex justify-between items-center border-b border-[#5D4037]/50">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-full bg-[#8D6E63] text-white flex items-center justify-center font-bold text-xs">AI</div>
          <div class="flex flex-col">
            <span class="text-xs font-bold">SIMAVIS Assistant</span>
            <span class="text-[10px] text-emerald-400 flex items-center gap-1">● Online</span>
          </div>
        </div>
        <button onclick="toggleChatbot()" class="text-white/80 hover:text-white text-sm px-2">✕</button>
      </div>

      <div id="chatBody" class="p-3.5 h-[280px] overflow-y-auto flex flex-col gap-2.5 bg-[#FDFBF7] dark:bg-[#1A1614] text-xs transition-colors">
        <div class="flex items-start gap-2">
          <div class="w-6 h-6 rounded-full bg-[#3E2723] text-white flex items-center justify-center text-[10px] shrink-0 font-bold">AI</div>
          <div class="p-2.5 bg-white dark:bg-[#231E1B] rounded-xl rounded-tl-none border border-[#D7CCC8]/60 dark:border-[#4E342E] text-[#3E2723] dark:text-white shadow-2xs max-w-[80%] leading-relaxed">
            Halo! Saya asisten virtual Vibes Studio Jatibarang. Ada yang bisa dibantu seputar paket Self Photo (Couple, Bestie, Gang) atau Add On?
          </div>
        </div>
      </div>

      <div class="p-2 bg-white dark:bg-[#231E1B] border-t border-[#D7CCC8]/40 dark:border-[#4E342E] flex gap-1.5 overflow-x-auto no-scrollbar text-[10px] transition-colors">
        <button onclick="kirimPesanCepat('Berapa harga paket self photo?')" class="px-2.5 py-1 bg-[#F5EBE6] dark:bg-[#3E2723]/40 text-[#5D4037] dark:text-[#D7CCC8] font-semibold rounded-full hover:bg-[#3E2723] hover:text-white transition-colors shrink-0">💰 Harga Paket</button>
        <button onclick="kirimPesanCepat('Apa saja pilihan background?')" class="px-2.5 py-1 bg-[#F5EBE6] dark:bg-[#3E2723]/40 text-[#5D4037] dark:text-[#D7CCC8] font-semibold rounded-full hover:bg-[#3E2723] hover:text-white transition-colors shrink-0">🎨 Background</button>
        <button onclick="kirimPesanCepat('Dimana lokasi studio?')" class="px-2.5 py-1 bg-[#F5EBE6] dark:bg-[#3E2723]/40 text-[#5D4037] dark:text-[#D7CCC8] font-semibold rounded-full hover:bg-[#3E2723] hover:text-white transition-colors shrink-0">📍 Lokasi</button>
        <button onclick="kirimPesanCepat('Bagaimana cara booking?')" class="px-2.5 py-1 bg-[#F5EBE6] dark:bg-[#3E2723]/40 text-[#5D4037] dark:text-[#D7CCC8] font-semibold rounded-full hover:bg-[#3E2723] hover:text-white transition-colors shrink-0">📅 Cara Booking</button>
      </div>

      <div class="p-2.5 bg-white dark:bg-[#231E1B] border-t border-[#D7CCC8]/40 dark:border-[#4E342E] flex gap-2 transition-colors">
        <input type="text" id="chatInput" onkeypress="handleKey(event)" placeholder="Ketik pertanyaan Anda..." class="w-full px-3 py-2 bg-[#FDFBF7] dark:bg-[#1A1614] border border-[#D7CCC8]/60 dark:border-[#4E342E] rounded-xl text-xs text-[#3E2723] dark:text-white focus:outline-none focus:border-[#5D4037]" />
        <button onclick="kirimPesanUser()" class="px-3 bg-[#3E2723] hover:bg-[#5D4037] text-white rounded-xl text-xs flex items-center justify-center transition-colors">
          <i class="fa-solid fa-paper-plane"></i>
        </button>
      </div>

    </div>
  </div>

  <!-- TUR 3D STUDIO -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script>
  (function () {
    const box = document.getElementById('studio3dBox'), cv = document.getElementById('studio3dCanvas');
    if (!box || !cv || typeof THREE === 'undefined') return;
    let started = false, visible = false;
    new IntersectionObserver(es => { visible = es[0].isIntersecting; if (visible && !started) { started = true; init(); } }, { threshold: 0.05 }).observe(box);

    function init() {
      const R = new THREE.WebGLRenderer({ canvas: cv, antialias: true, alpha: true });
      R.setPixelRatio(Math.min(devicePixelRatio, 2)); R.outputEncoding = THREE.sRGBEncoding;
      const S = new THREE.Scene(), cam = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
      S.add(new THREE.HemisphereLight(0xffffff, 0xcfc4b4, 0.95));
      const dl = new THREE.DirectionalLight(0xfff4e6, 0.55); dl.position.set(3, 9, 12); S.add(dl);
      const wallM = new THREE.MeshStandardMaterial({ color: 0xf3efe8, roughness: 0.95 });
      const plane = (w, h, m, x, y, z, ry, rx) => { const p = new THREE.Mesh(new THREE.PlaneGeometry(w, h), m); p.position.set(x, y, z); p.rotation.y = ry || 0; p.rotation.x = rx || 0; S.add(p); return p; };
      plane(18, 12, wallM, -1.5, 5.2, 0);
      plane(14, 12, wallM, 4.25, 5.2, 7, -Math.PI / 2);
      plane(14, 12, wallM, -10.5, 5.2, 7, Math.PI / 2);
      plane(18, 14, new THREE.MeshStandardMaterial({ color: 0xb99a76, roughness: 0.8 }), -3, -0.8, 7, 0, -Math.PI / 2);
      plane(18, 14, new THREE.MeshStandardMaterial({ color: 0xfbf9f5 }), -3, 10.9, 7, 0, Math.PI / 2);

      const loader = new THREE.TextureLoader();
      const tex = (src) => { const t = loader.load(src, () => { const l = document.getElementById('studio3dLoading'); if (l) l.remove(); }); t.encoding = THREE.sRGBEncoding; t.anisotropy = 8; return t; };

      plane(5.2, 5.2, new THREE.MeshBasicMaterial({ color: 0, transparent: true, opacity: 0.12 }), 0.45, 4.7, 0.005);
      plane(4.9, 4.9, new THREE.MeshStandardMaterial({ map: tex('asset/vibes_kolase.jpg'), roughness: 0.7 }), 0.35, 4.8, 0.02);

      const tc = document.createElement('canvas'); tc.width = 1600; tc.height = 300;
      const g = tc.getContext('2d'); g.fillStyle = '#4a4745'; g.font = '900 250px Impact,"Arial Narrow",sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.fillText('VIBES STUDIO', 800, 160);
      const tt = new THREE.CanvasTexture(tc); tt.anisotropy = 8;
      for (let i = 0; i < 7; i++) plane(4.4, 0.825, new THREE.MeshStandardMaterial({ map: tt, transparent: true, alphaTest: 0.4, color: i == 6 ? 0x6a6663 : 0x3a3836, roughness: 0.5 }), 0.52, 1.63, 0.03 + i * 0.012);

      const mg = new THREE.Group(); mg.position.set(4.2, 5.4, -0.9); mg.rotation.y = -Math.PI / 2; S.add(mg);
      const disc = new THREE.Mesh(new THREE.CircleGeometry(1.08, 64), new THREE.MeshStandardMaterial({ map: tex('asset/vibes_cermin.jpg'), roughness: 0.12, metalness: 0.15 })); disc.position.z = 0.18; mg.add(disc);
      const ring = new THREE.Mesh(new THREE.TorusGeometry(1.14, 0.14, 20, 80), new THREE.MeshStandardMaterial({ color: 0xd8441a, roughness: 0.45 })); ring.position.z = 0.1; mg.add(ring);
      const bk = new THREE.Mesh(new THREE.CylinderGeometry(1.2, 1.2, 0.25, 64), new THREE.MeshStandardMaterial({ color: 0xc83d15, roughness: 0.6 })); bk.rotation.x = Math.PI / 2; mg.add(bk);

      const ag = new THREE.Group(); ag.position.set(3.55, -0.8, 1.1); ag.rotation.y = -Math.PI / 2 + 0.06; ag.rotation.x = -0.05; S.add(ag);
      const arch = (w, h) => { const s = new THREE.Shape(), r = w / 2; s.moveTo(-r, 0); s.lineTo(-r, h - r); s.absarc(0, h - r, r, Math.PI, 0, true); s.lineTo(r, 0); s.lineTo(-r, 0); return s; };
      ag.add(new THREE.Mesh(new THREE.ShapeGeometry(arch(1.9, 3.4)), new THREE.MeshBasicMaterial({ color: 0xffffff })));
      const gl = new THREE.Mesh(new THREE.ShapeGeometry(arch(1.6, 3.2)), new THREE.MeshStandardMaterial({ color: 0xdfe3e2, roughness: 0.08, metalness: 0.6 })); gl.position.set(0, 0.12, 0.01); ag.add(gl);
      const lc = document.createElement('canvas'); lc.width = 512; lc.height = 256; const l = lc.getContext('2d');
      l.fillStyle = 'rgba(255,255,255,.55)'; l.font = 'italic 700 120px Georgia,serif'; l.textAlign = 'center'; l.fillText('Vibes', 256, 110); l.fillText('Studio', 256, 230);
      const lg = new THREE.Mesh(new THREE.PlaneGeometry(1.2, 0.6), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(lc), transparent: true })); lg.position.set(0, 2.4, 0.02); ag.add(lg);
      const glow = new THREE.PointLight(0xffffff, 0.5, 6); glow.position.set(0, 1.6, 0.6); ag.add(glow);

      const T = new THREE.Vector3(0.6, 4.2, 0), clamp = (v, a, b) => Math.max(a, Math.min(b, v));
      let az = 0, azT = 0, dist = 17, baseDist = 17;
      const btns = [...document.querySelectorAll('.s3d-btn')];
      const setOn = (b) => btns.forEach(x => { const on = x === b; x.classList.toggle('bg-[#3E2723]', on); x.classList.toggle('text-white', on); });
      btns.forEach(b => b.addEventListener('click', () => { azT = parseFloat(b.dataset.az3d) * Math.PI / 180; setOn(b); }));
      let drag = false, lx = 0;
      cv.addEventListener('pointerdown', e => { drag = true; lx = e.clientX; cv.setPointerCapture(e.pointerId); });
      cv.addEventListener('pointermove', e => { if (!drag) return; az = azT = clamp(az - (e.clientX - lx) * 0.006, -1.25, 1.25); lx = e.clientX; setOn(null); });
      ['pointerup', 'pointercancel'].forEach(t => cv.addEventListener(t, () => { drag = false; }));

      function resize() { const w = box.clientWidth, h = box.clientHeight; R.setSize(w, h, false); cam.aspect = w / h; baseDist = w / h < 1 ? 22 : (w / h < 1.5 ? 19 : 16); cam.updateProjectionMatrix(); }
      addEventListener('resize', resize); resize(); dist = baseDist;
      (function loop() {
        requestAnimationFrame(loop); if (!visible) return;
        az += (azT - az) * 0.08; dist += (baseDist - dist) * 0.1;
        cam.position.set(T.x + dist * Math.sin(az) * 0.998, T.y + dist * 0.06, T.z + dist * Math.cos(az) * 0.998); cam.lookAt(T);
        R.render(S, cam);
      })();
    }
  })();
  </script>

  <!-- JAVASCRIPT -->
  <script>
    const databasePaket = <?php echo json_encode($data_paket); ?>;

    document.addEventListener("DOMContentLoaded", function() {
      // Splash screen
      const splashScreen = document.getElementById('splashScreen');
      const loadingBar = document.getElementById('loadingBar');
      const loadingText = document.getElementById('loadingText');

      if (splashScreen && loadingBar && loadingText) {
        requestAnimationFrame(() => { loadingBar.style.width = '75%'; });
        setTimeout(() => {
          loadingText.textContent = 'Memuat galeri foto & database pesanan...';
          loadingBar.style.width = '100%';
        }, 650);
        setTimeout(() => {
          loadingText.textContent = 'Studio siap digunakan!';
        }, 1250);
        setTimeout(() => {
          splashScreen.classList.add('splash-hide');
          setTimeout(() => splashScreen.remove(), 700);
        }, 1900);
      }

      if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
        document.getElementById('themeIcon').className = 'fa-solid fa-sun';
      }

      const track = document.getElementById('autoScrollTrack');
      if(track) {
        track.innerHTML += track.innerHTML;
      }

      // Observer untuk Navbar Active State (Warna Cokelat Aktif sesuai Section)
      const sections = document.querySelectorAll("section[id]");
      const navLinks = document.querySelectorAll(".nav-link");

      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const id = entry.target.getAttribute("id");
            navLinks.forEach((link) => {
              link.classList.remove("bg-[#3E2723]", "text-white", "shadow-xs");
              link.classList.add("text-[#5D4037]", "dark:text-gray-300");
              if (link.getAttribute("href") === `#${id}`) {
                link.classList.remove("text-[#5D4037]", "dark:text-gray-300");
                link.classList.add("bg-[#3E2723]", "text-white", "shadow-xs");
              }
            });
          }
        });
      }, { threshold: 0.3 });

      sections.forEach((section) => observer.observe(section));

      const reveals = document.querySelectorAll(".reveal");
      function revealOnScroll() {
        for (let i = 0; i < reveals.length; i++) {
          let windowHeight = window.innerHeight;
          let elementTop = reveals[i].getBoundingClientRect().top;
          let elementVisible = 100;
          if (elementTop < windowHeight - elementVisible) {
            reveals[i].classList.add("active");
          }
        }
      }
      window.addEventListener("scroll", revealOnScroll);
      revealOnScroll();
    });

    function toggleDarkMode() {
      const html = document.documentElement;
      const icon = document.getElementById('themeIcon');
      if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        localStorage.setItem('theme', 'light');
        icon.className = 'fa-solid fa-moon';
      } else {
        html.classList.add('dark');
        localStorage.setItem('theme', 'dark');
        icon.className = 'fa-solid fa-sun';
      }
    }

    function toggleChatbot() {
      const windowChat = document.getElementById('chatWindow');
      windowChat.classList.toggle('hidden');
    }

    function handleKey(e) {
      if (e.key === 'Enter') { kirimPesanUser(); }
    }

    function kirimPesanCepat(teks) {
      tambahPesanUser(teks);
      responBot(teks);
    }

    function kirimPesanUser() {
      const input = document.getElementById('chatInput');
      const teks = input.value.trim();
      if (teks === "") return;
      tambahPesanUser(teks);
      input.value = "";
      responBot(teks);
    }

    function tambahPesanUser(teks) {
      const body = document.getElementById('chatBody');
      const div = document.createElement('div');
      div.className = 'flex items-start gap-2 justify-end';
      div.innerHTML = `
        <div class="p-2.5 bg-[#3E2723] text-white rounded-xl rounded-tr-none shadow-2xs max-w-[80%] leading-relaxed">
          ${escapeHtml(teks)}
        </div>
      `;
      body.appendChild(div);
      body.scrollTop = body.scrollHeight;
    }

    function responBot(pertanyaan) {
      const body = document.getElementById('chatBody');
      const q = pertanyaan.toLowerCase();

      let jawaban = "Maaf, saya kurang paham. Anda bisa bertanya seputar harga paket self photo, background, atau lokasi studio!";

      if (q.includes('harga') || q.includes('paket') || q.includes('biaya') || q.includes('tarif')) {
        jawaban = "Berikut daftar Self Photo Vibes Package:<br>";
        databasePaket.forEach((p, index) => {
          let hargaFormat = 'Rp ' + Number(p.harga).toLocaleString('id-ID');
          jawaban += `${index + 1}. **${p.nama_paket}** - ${hargaFormat} (${p.kapasitas}, ${p.durasi})<br>`;
        });
        jawaban += "<br>Tersedia juga Add On (Extra time 15k, Extra person 15k, Cetak 4R 5k, Keychain 10k).";
      } else if (q.includes('background') || q.includes('konsep') || q.includes('concept')) {
        jawaban = "Pilihan konsep background:<br>- **Basic**: Polos (putih, abu, coklat, pink).<br>- **Homey**: Background eksklusif berwarna biru.";
      } else if (q.includes('lokasi') || q.includes('tempat') || q.includes('alamat') || q.includes('studio') || q.includes('dimana')) {
        jawaban = "Vibes Studio berlokasi di **Jl. Banjarsari, Bulak, Jatibarang Indramayu**. Anda dapat melihat petunjuk arah pada bagian **Lokasi** di halaman ini.";
      } else if (q.includes('booking') || q.includes('pesan') || q.includes('daftar')) {
        jawaban = "Cara booking sesi foto:<br>1. Klik tombol **Booking** di kanan atas.<br>2. Masukkan data diri.<br>3. Pilih paket Vibes Package yang diinginkan.";
      } else if (q.includes('halo') || q.includes('hai')) {
        jawaban = "Halo! Selamat datang di SIMAVIS Vibes Studio Jatibarang. Silakan pilih paket Self Photo favoritmu!";
      }

      setTimeout(() => {
        const div = document.createElement('div');
        div.className = 'flex items-start gap-2';
        div.innerHTML = `
          <div class="w-6 h-6 rounded-full bg-[#3E2723] text-white flex items-center justify-center text-[10px] shrink-0 font-bold">AI</div>
         <div class="p-2.5 bg-white dark:bg-[#231E1B] rounded-xl rounded-tl-none border border-[#D7CCC8]/60 dark:border-[#4E342E] text-[#3E2723] dark:text-white shadow-2xs max-w-[80%] leading-relaxed">
            ${jawaban}
          </div>
        `;
        body.appendChild(div);
        body.scrollTop = body.scrollHeight;
      }, 400);
    }

    function escapeHtml(text) {
      const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
      return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
  </script>
</body>
</html>