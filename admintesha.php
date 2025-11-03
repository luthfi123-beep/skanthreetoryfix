<?php
session_start();
include "php/koneksi.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admintesha") {
    header("Location: login.php");
    exit;
}

$jurusan = $_SESSION["jurusan"] ?? "Teknik Komputer dan Jaringan"; 

// Data peminjaman aktif (kalau masih mau dipakai)
$peminjaman = $conn->query("SELECT * FROM peminjaman WHERE jurusan='$jurusan' ORDER BY tanggal_pinjam DESC");

// Data riwayat peminjaman
$riwayat = $conn->query("
    SELECT 
        r.nama_siswa AS nama_peminjam,
        r.kelas,
        a.nama AS nama_alat,
        r.tanggal_pinjam,
        r.tanggal_kembali
    FROM riwayat_peminjaman r
    JOIN alat_lab a ON r.alat_id = a.id
    WHERE r.jurusan = '$jurusan'
    ORDER BY r.tanggal_kembali DESC
");
?>





<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Threetory - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    } 
    .search-input {
      transition: all 0.3s ease;
    }
    .search-input:focus {
      box-shadow: 0 0 0 3px rgba(34,197,94,0.3);
    }
    

@font-face {
  font-family: 'interphases regular';
  src: url('font/tt_interphases_pro/TT Interphases Pro Trial Medium.ttf') format('truetype');
  font-weight: normal;
  font-style: normal;
}

.hidden {
  display: none;
}

/* Untuk seluruh halaman */
html, body {
  overflow: auto;
  scrollbar-width: none; /* Firefox */
  -ms-overflow-style: none; /* Internet Explorer dan Edge lama */
}

html::-webkit-scrollbar, 
body::-webkit-scrollbar {
  display: none; /* Chrome, Safari, Opera */
}

.gradient-text {
  background: linear-gradient(90deg, #FF6464, #FFBF59, #47C9FF);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: bold;
}

.input {
  color: #fff;
  text-align: center;
  font-size: 0.7rem;
  background-color: transparent;
  width: 100%;
  box-sizing: border-box;
  padding-inline: 0.5em;
  padding-block: 0.7em;
  border: none;
  border-bottom: var(--border-height) solid var(--border-before-color);
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.input-border {
  position: absolute;
  background: var(--border-after-color);
  width: 0%;
  height: 2px;
  bottom: 0;
  left: 0;
  transition: width 0.3s cubic-bezier(0.6, -0.28, 0.735, 0.045);
}

.input:focus {
  outline: none;
}

.input:focus + .input-border {
  width: 100%;
}

.form-control {
  position: relative;
  --width-of-input: 300px;
}

.input-alt {
  font-size: 0.9rem;
  padding-inline: 1em;
  padding-block: 0.8em;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.input-border-alt {
  height: 3px;
  background: linear-gradient(90deg, #FF6464 0%, #FFBF59 50%, #47C9FF 100%);
  transition: width 0.4s cubic-bezier(0.42, 0, 0.58, 1.00);
}

.input-alt:focus + .input-border-alt {
  width: 100%;
}

/* === Bottom Navbar Settings === */
.bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  margin-bottom: 20px;
  background: transparent; /* tanpa latar */
  display: flex;
  justify-content: right;
  align-items: right;
  padding: 10px 50px;
  z-index: 50;
  pointer-events: none; /* supaya tidak ganggu elemen lain */
}

.bottom-nav .example-2 {
  display: flex;
  gap: 20px;
  justify-content: center;
  align-items: center;
  pointer-events: all; /* aktifkan klik di dalamnya */
}

/* === Icon Style === */
.example-2 .icon-content {
  position: relative;
}

.example-2 .icon-content .tooltip {
  position: absolute;
  bottom: 70px;
  left: 50%;
  transform: translateX(-50%);
  color: #fff;
  padding: 6px 10px;
  border-radius: 5px;
  opacity: 0;
  visibility: hidden;
  font-size: 13px;
  transition: all 0.3s ease;
  background: rgba(0, 0, 0, 0.7);
}
.example-2 .icon-content:hover .tooltip {
  opacity: 1;
  visibility: visible;
  bottom: 85px;
}

.example-2 .icon-content a {
  position: relative;
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 55px;
  height: 55px;
  border-radius: 50%;
  color: #4d4d4d;
  background-color: #fff;
  transition: all 0.3s ease-in-out;
  box-shadow: 0 0 10px rgba(0,0,0,0.15);
}
.example-2 .icon-content a:hover {
  box-shadow: 3px 2px 25px 0px rgba(0,0,0,0.2);
  color: white;
}
.example-2 .icon-content a svg {
  width: 28px;
  height: 28px;
}
.example-2 .icon-content a .filled {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 0;
  background-color: #000;
  transition: all 0.3s ease-in-out;
  border-radius: 50%;
}
.example-2 .icon-content a:hover .filled {
  height: 100%;
}

.example-2 .icon-content a:hover svg {
  color: white;
  fill: white;
  stroke: white;
  transition: all 0.3s ease-in-out;
  z-index: 2;
  position: relative;
}

/* Warna tiap ikon */
.example-2 .icon-content a[data-social="spotify"] .filled,
.example-2 .icon-content a[data-social="spotify"] ~ .tooltip {
  background-color: #08605F;
}
.example-2 .icon-content a[data-social="pinterest"] .filled,
.example-2 .icon-content a[data-social="pinterest"] ~ .tooltip {
  background-color: #e11d48;
}
.example-2 .icon-content a[data-social="dribbble"] .filled,
.example-2 .icon-content a[data-social="dribbble"] ~ .tooltip {
  background-color: #2563eb;
}
.example-2 .icon-content a[data-social="telegram"] .filled,
.example-2 .icon-content a[data-social="telegram"] ~ .tooltip {
  background-color: #904E55;
}

.hamburger {
  cursor: pointer;
}

.hamburger input {
  display: none;
}

.hamburger svg {
  height: 2.5em;
  transition: transform 600ms cubic-bezier(0.4, 0, 0.2, 1);
}

.line {
  fill: none;
  stroke: white;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-width: 3;
  transition: stroke-dasharray 600ms cubic-bezier(0.4, 0, 0.2, 1),
              stroke-dashoffset 600ms cubic-bezier(0.4, 0, 0.2, 1);
}

.line-top-bottom {
  stroke-dasharray: 12 63;
}

.hamburger input:checked + svg {
  transform: rotate(-45deg);
}

.hamburger input:checked + svg .line-top-bottom {
  stroke-dasharray: 20 300;
  stroke-dashoffset: -32.42;
}



/* ==== STYLE DROPDOWN DENGAN ANIMASI ==== */
.dropdown-menu {
  opacity: 0;
  transform: translateY(-10px);
  pointer-events: none;
  transition: all 0.3s ease;
}

.dropdown-menu.show {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}

.dropdown-item {
  display: block;
  width: 100%;
  text-align: right;
  padding: 8px 12px;
  font-size: 14px;
  border-radius: 4px;
  transition: 0.3s;
}

.dropdown-item:hover {
  background-color: #3c3b3c;
}


.card-peminjaman {
  background: rgba(30, 30, 30, 0.7);
  backdrop-filter: blur(8px);
  border-radius: 1rem;
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
  color: #f1f1f1;
  overflow: hidden;
  width: 16rem;
  height: 18rem;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-header {
  height: 7rem;
  background-color: #2d2d2d;
  display: flex;
  align-items: center;
  justify-content: center;
}
.card-header img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.card-body {
  padding: 1rem;
  text-align: left;
}
.card-body h3 {
  font-weight: 600;
  font-size: 1rem;
  color: #fff;
}
.card-body p {
  font-size: 0.85rem;
  color: #ccc;
  margin-top: 0.25rem;
}
.card-body .tanggal {
  font-size: 0.8rem;
  color: #92DCE5;
  margin-top: 0.5rem;
}

th.sort-active {
  color: #92DCE5; /* biru muda */
}

th[data-sort] {
  cursor: pointer;
  position: relative;
  white-space: nowrap;
}

th[data-sort].sort-asc::after {
  content: "▲";
  margin-left: 5px;
}

th[data-sort].sort-desc::after {
  content: "▼";
  margin-left: 5px;
}

.upload-container {
  position: fixed;
  bottom: 3%;
  left: 30px;
  display: flex;
  flex-direction: column-reverse; /* supaya dropdown ke atas */
  align-items: flex-start;
  z-index: 1000;
}

.upload-dropdown {
  display: flex;
  flex-direction: column;
  border-radius: 5px;
  text-align: right;
  padding: 5px;
  background-color: #2a2f3b;
  position: relative;
  bottom: -10px;
  opacity: 0;
  transition: 0.3s ease;
  pointer-events: none;
  transform: translateY(20px);
}

/* saat hover tombol, dropdown muncul ke atas */
.upload-container.active .upload-dropdown {
  opacity: 1;
  bottom: 45px;
  pointer-events: all;
  transform: translateY(0);
}

/* item di dropdown */
.upload-dropdown .option {
  color: white;
  padding: 7px 15px;
  border-radius: 5px;
  background-color: #2a2f3b;
  transition: 0.3s;
  cursor: pointer;
  font-size: 14px;
}

.upload-dropdown .option:hover {
  background-color: #3a4059;
}

.continue-application {
  --color: #fff;
  --background: transparent;
  --background-hover: #3A4059;
  --background-left: transparent;
  --folder: #F3E9CB;
  --folder-inner: #BEB393;
  --paper: #FFFFFF;
  --paper-lines: #BBC1E1;
  --paper-behind: #E1E6F9;
  --pencil-cap: #fff;
  --pencil-top: #275EFE;
  --pencil-middle: #fff;
  --pencil-bottom: #5C86FF;
  --shadow: rgba(13, 15, 25, .2);
  border: none;
  outline: none;
  cursor: pointer;
  position: fixed; /* ubah dari relative ke fixed */
  bottom: 3%; /* jarak dari bawah layar */
  left: 30px; /* jarak dari kiri layar */
  z-index: 50; /* supaya melayang di atas elemen lain */
  border-radius: 5px;
  padding: 10px 50px;
  font-size: 14px;
  font-weight: 500;
  line-height: 19px;
  -webkit-appearance: none;
  -webkit-tap-highlight-color: transparent;
  padding: 17px 29px 17px 69px;
  transition: background 0.3s;
  color: var(--color);
  background: var(--bg, var(--background));
}

.upload-container.active .continue-application {
  --bg: #3A4059; /* warna seperti hover */
  --fx: -40px;
  --fr: -60deg;
  --fd: .15s;
  --fds: 0s;
  --pbx: 3px;
  --pby: -3px;
  --pbd: .15s;
  --pex: -24px;
}

.continue-application > div {
  top: 0;
  left: 0;
  bottom: 0;
  width: 53px;
  position: absolute;
  overflow: hidden;
  border-radius: 5px 0 0 5px;
  background: var(--background-left);
}

.continue-application > div .folder {
  width: 23px;
  height: 27px;
  position: absolute;
  left: 15px;
  top: 13px;
}

.continue-application > div .folder .top {
  left: 0;
  top: 0;
  z-index: 2;
  position: absolute;
  transform: translateX(var(--fx, 0));
  transition: transform 0.4s ease var(--fd, 0.3s);
}

.continue-application > div .folder .top svg {
  width: 24px;
  height: 27px;
  display: block;
  fill: var(--folder);
  transform-origin: 0 50%;
  transition: transform 0.3s ease var(--fds, 0.45s);
  transform: perspective(120px) rotateY(var(--fr, 0deg));
}

.continue-application > div .folder:before, .continue-application > div .folder:after,
.continue-application > div .folder .paper {
  content: "";
  position: absolute;
  left: var(--l, 0);
  top: var(--t, 0);
  width: var(--w, 100%);
  height: var(--h, 100%);
  border-radius: 1px;
  background: var(--b, var(--folder-inner));
}

.continue-application > div .folder:before {
  box-shadow: 0 1.5px 3px var(--shadow), 0 2.5px 5px var(--shadow), 0 3.5px 7px var(--shadow);
  transform: translateX(var(--fx, 0));
  transition: transform 0.4s ease var(--fd, 0.3s);
}

.continue-application > div .folder:after,
.continue-application > div .folder .paper {
  --l: 1px;
  --t: 1px;
  --w: 21px;
  --h: 25px;
  --b: var(--paper-behind);
}

.continue-application > div .folder:after {
  transform: translate(var(--pbx, 0), var(--pby, 0));
  transition: transform 0.4s ease var(--pbd, 0s);
}

.continue-application > div .folder .paper {
  z-index: 1;
  --b: var(--paper);
}

.continue-application > div .folder .paper:before, .continue-application > div .folder .paper:after {
  content: "";
  width: var(--wp, 14px);
  height: 2px;
  border-radius: 1px;
  transform: scaleY(0.5);
  left: 3px;
  top: var(--tp, 3px);
  position: absolute;
  background: var(--paper-lines);
  box-shadow: 0 12px 0 0 var(--paper-lines), 0 24px 0 0 var(--paper-lines);
}

.continue-application > div .folder .paper:after {
  --tp: 6px;
  --wp: 10px;
}

.continue-application > div .pencil {
  height: 2px;
  width: 3px;
  border-radius: 1px 1px 0 0;
  top: 8px;
  left: 105%;
  position: absolute;
  z-index: 3;
  transform-origin: 50% 19px;
  background: var(--pencil-cap);
  transform: translateX(var(--pex, 0)) rotate(35deg);
  transition: transform 0.4s ease var(--pbd, 0s);
}

.continue-application > div .pencil:before, .continue-application > div .pencil:after {
  content: "";
  position: absolute;
  display: block;
  background: var(--b, linear-gradient(var(--pencil-top) 55%, var(--pencil-middle) 55.1%, var(--pencil-middle) 60%, var(--pencil-bottom) 60.1%));
  width: var(--w, 5px);
  height: var(--h, 20px);
  border-radius: var(--br, 2px 2px 0 0);
  top: var(--t, 2px);
  left: var(--l, -1px);
}

.continue-application > div .pencil:before {
  -webkit-clip-path: polygon(0 5%, 5px 5%, 5px 17px, 50% 20px, 0 17px);
  clip-path: polygon(0 5%, 5px 5%, 5px 17px, 50% 20px, 0 17px);
}

.continue-application > div .pencil:after {
  --b: none;
  --w: 3px;
  --h: 6px;
  --br: 0 2px 1px 0;
  --t: 3px;
  --l: 3px;
  border-top: 1px solid var(--pencil-top);
  border-right: 1px solid var(--pencil-top);
}

  .continue-application:before, .continue-application:after {
    content: "";
    position: absolute;
    width: 10px;
    height: 2px;
    border-radius: 1px;
    background: var(--color);
    transform-origin: 9px 1px;
    transform: translateX(var(--cx, 0)) scale(0.5) rotate(var(--r, -45deg));
    top: 26px;
    right: 16px;
    transition: transform 0.3s;
  }

.continue-application:after {
  --r: 45deg;
}

.continue-application:hover {
  --cx: 2px;
  --bg: var(--background-hover);
  --fx: -40px;
  --fr: -60deg;
  --fd: .15s;
  --fds: 0s;
  --pbx: 3px;
  --pby: -3px;
  --pbd: .15s;
  --pex: -24px;
}




</style>
</head>
<body class="bg-[#1e1e1e] text-white" style="
  background-image: url('https://contoh.com/gambar.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
">

<!-- 🌟 Navbar Transparan -->
<nav class="fixed top-0 left-0 w-full bg-[#1e1e1e]/70 backdrop-blur-md text-white px-8 py-4 flex justify-between items-center shadow-md z-50">
  <!-- Judul kiri -->
  <div class="text-2xl font-semibold text-[#92DCE5] tracking-wide">
    ThreƐtory
  </div>

  <!-- Menu kanan -->
  <ul class="flex space-x-8 text-sm font-medium">
    <li>
      <a href="#" id="nav-utama" class="hover:text-[#92DCE5] transition duration-300">Halaman Utama</a>
    </li>
    <li>
      <a href="#" id="nav-daftarAlat" class="hover:text-[#92DCE5] transition duration-300">Daftar Alat</a>
    </li>
    <li>
      <a href="#" id="nav-peminjaman" class="hover:text-[#92DCE5] transition duration-300">Daftar Peminjaman</a>
    </li>
    <li>
      <a href="#" id="nav-riwayat" class="hover:text-[#92DCE5] transition duration-300">Riwayat Peminjaman</a>
    </li>
  </ul>
</nav>

  <!-- Navbar -->
<!-- Bottom Navbar -->
<nav class="bottom-nav">
  <ul class="example-2">
    <li class="icon-content">
      <span class="tooltip">Tambah</span>
      <a data-social="spotify" href="#" id="btnTambah">
        <div class="filled"></div>
      <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
        <rect x="3" y="3" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" fill="none"/>
        <path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>

      </a>
    </li>

    <li class="icon-content">
      <span class="tooltip">Logout</span>
      <a data-social="telegram" href="logout.php">
        <div class="filled"></div>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
        </svg>
      </a>
    </li>
  </ul>
</nav>

<section id="halaman-utama">
  <!-- Hero Section -->
 <section class="max-w-7xl mx-auto px-6 py-12 flex flex-col items-center justify-center text-center gap-10">
  <div class="flex-1 space-y-6 max-w-3xl">
    <h2 class="text-4xl pt-16  font-extrabold leading-tight" style="font-family: 'Interphases Regular', sans-serif;">
      <span class="gradient-text text-7xl">ThreƐtory</span> <br>(Skanthree's Inventory)</br>
    </h2>

    <p class="text-1xl pt-1" style="color: #92DCE5;">
      Temukan, catat, dan kelola semua alat laboratorium dalam satu sistem yang modern, efisien, dan mudah digunakan.
    </p>

    <!-- Search Bar -->
    <div class="form-control" id="search">
    <input class="input input-alt" placeholder="Apa yang Kamu Cari?" required="" type="text">
    <span class="input-border input-border-alt"></span>
    </div>

    <!-- <div class="flex flex-wrap justify-center gap-3">
      <span class="bg-gray-200 px-3 py-1 rounded-full text-sm text-gray-600">Router</span>
      <span class="bg-gray-200 px-3 py-1 rounded-full text-sm text-gray-600">Kabel LAN</span>
      <span class="bg-gray-200 px-3 py-1 rounded-full text-sm text-gray-600">Multimeter</span>
    </div> -->
   </div>
  </section>


  <!-- Grid Alat -->
    <section class="max-w-8xl px-6 py-12">
      <main class="max-w-7xl mx-auto">
        <div class="flex flex-wrap items-center justify-between mb-8">
          <h2 class="text-xl font-medium" style="color: #ffffff;">Daftar Alat</h2>

        <!-- Kategori dari database -->
          <div class="flex flex-wrap gap-6 font-medium text-sm" style="color: #ffffff;" id="kategoriButtons">
            <?php
            include "php/koneksi.php";

            echo '<button data-kategori="Semua" class="hover:text-[#92DCE5] focus:text-[#92DCE5] transition active">Semua</button>';

            $kategoriQuery = mysqli_query($conn, "SELECT DISTINCT kategori FROM alat_lab ORDER BY kategori ASC");
            while ($kat = mysqli_fetch_assoc($kategoriQuery)) {
              $kategori = htmlspecialchars($kat['kategori']);
              echo '<button data-kategori="'.$kategori.'" class="hover:text-[#92DCE5] focus:text-[#92DCE5] transition">'.$kategori.'</button>';
            }
            ?>
          </div>

        </div>
        <div id="alatGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
          <!-- Item cards di-render dari JS -->
        </div>
    </main>

    <!-- Modal Tambah/Edit -->
  </section>
</section>

<div id="modal" class="fixed inset-0 hidden bg-black bg-opacity-40 flex items-center justify-center z-30">
  <div class="bg-[#1e1e1e] rounded-xl overflow-hidden hover:shadow-xl transition p-6 shadow-md">
    <h2 id="modalTitle" class="text-xl font-semibold mb-4 text-[#92DCE5]">Tambah Alat</h2>
    <form id="alatForm" enctype="multipart/form-data">
      <input type="hidden" name="id" id="id">
      <input type="hidden" name="jurusan" id="jurusan" value="<?php echo $_SESSION['jurusan']; ?>">


      <label class="font-semibold text-lg text-white-800">Nama Alat</label>
      <input id="nama" name="nama" class="border rounded-lg bg-[#1e1e1e] w-full mb-3 p-2 focus:ring-2 focus:ring[#92DCE5] outline-none">

      <label class="text-sm text-white-800">Kategori</label>
      <input id="kategori" name="kategori" class="border rounded-lg bg-[#1e1e1e] w-full mb-3 p-2 focus:ring-2 focus:ring[#92DCE5] outline-none">

      <label class="block text-sm text-white-800 font-medium">Kode</label>
      <input id="kode" name="kode" class="border rounded-lg bg-[#1e1e1e] w-full mb-3 p-2 focus:ring-2 focus:ring[#92DCE5] outline-none">

      <label class="block text-sm text-white-800 font-medium">Jumlah</label>
      <input id="jumlah" name="jumlah" type="number" class="border rounded-lg bg-[#1e1e1e] w-full mb-3 p-2 focus:ring-2 focus:ring[#92DCE5] outline-none">

      <label class="block text-sm text-white-800 font-medium">Kondisi</label>
      <select id="kondisi" name="kondisi" class="border rounded-lg bg-[#1e1e1e] w-full mb-3 p-2 focus:ring-2 focus:ring[#92DCE5] outline-none">
        <option>Baik</option>
        <option>Perlu Perbaikan</option>
        <option>Rusak</option>
      </select>

      <label label class="block text-sm font-medium">Gambar Alat</label>
      <input id="gambar" name="gambar" type="file" accept="image/*" class="border rounded-lg w-full mb-5 p-2 focus:ring-2 focus:ring[#92DCE5] outline-none">

      <div class="flex justify-end gap-3">
        <button type="button" onclick="tutupModal()" class="bg-[#1e1e1e] px-4 py-2 rounded-lg  hover:text-[#92DCE5]">Batal</button>
        <button type="submit" class="bg-[#92DCE5] text-[#1e1e1e] px-4 py-2 rounded-lg hover:bg-[#1e1e1e] hover:text-[#92DCE5]">Simpan</button>
      </div>
    </form>
  </div>
</div>

  
<!--daftar Alat-->
<section id="halaman-daftarAlat" class="hidden">
  <section class="max-w-8xl mx-auto px-6 py-12 flex flex-col items-center justify-center text-center gap-10">
    <div class="flex-1 space-y-6 max-w-3xl">
      <h2 class="text-5xl pt-16 font-extrabold leading-tight" style="font-family: 'Interphases Regular', sans-serif;">
        Daftar Alat <span class="gradient-text ">Lengkap</span> <br>Laboratorium</br>
      </h2>

      <p class="text-1xl" style="color: #92DCE5;">
        Jelajahi berbagai alat laboratorium lengkap dengan detail dan kondisinya, semuanya tersusun rapi dalam satu tampilan yang informatif dan interaktif.
      </p>

      <!-- Search Bar -->
      <div class="form-control" id="searchAlat">
        <input class="input input-alt" placeholder="Cari nama alat..." type="text" id="searchInputAlat">
        <span class="input-border input-border-alt"></span>
      </div>
    </div>

    <!-- ==================== TABEL DATA ALAT ==================== -->
    <div class="overflow-x-auto w-full mt-8 px-16">
      <table class="min-w-full mx-auto border border-gray-700 text-white rounded-lg overflow-hidden">
        <thead class="bg-[#1e1e1e]/80 backdrop-blur-md">
          <tr>
            <th class="px-4 py-2 border border-gray-600 cursor-default">No</th>
            <th class="px-4 py-2 border border-gray-600 cursor-pointer hover:text-[#92DCE5]" data-sort="nama">Nama Alat <span class="sort-icon"></span></th>
            <th class="px-4 py-2 border border-gray-600 cursor-pointer hover:text-[#92DCE5]" data-sort="kategori">Kategori <span class="sort-icon"></span></th>
            <th class="px-4 py-2 border border-gray-600 cursor-pointer hover:text-[#92DCE5]" data-sort="kode">Kode <span class="sort-icon"></span></th>
            <th class="px-4 py-2 border border-gray-600 cursor-pointer hover:text-[#92DCE5]" data-sort="jumlah">Jumlah <span class="sort-icon"></span></th>
            <th class="px-4 py-2 border border-gray-600 cursor-pointer hover:text-[#92DCE5]" data-sort="kondisi">Kondisi <span class="sort-icon"></span></th>
          </tr>
        </thead>
        <tbody id="tabelAlat" class="bg-[#121212]/60 backdrop-blur-sm">
          <tr><td colspan="6" class="text-center py-4 text-gray-400">Memuat data...</td></tr>
        </tbody>
      </table>
      <!-- ================== FOOTER TOMBOL ================== -->
<div class="upload-container">
  <button class="continue-application">
    <div>
      <div class="pencil"></div>
      <div class="folder">
        <div class="top">
          <svg viewBox="0 0 24 27">
            <path
              d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 
              C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 
              L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 
              L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 
              C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 
              C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z">
            </path>
          </svg>
        </div>
        <div class="paper"></div>
      </div>
    </div>
    Upload Files
  </button>


<form id="excelForm" action="excel/upload_excel.php" method="POST" enctype="multipart/form-data" style="display:none;">
  <input type="file" id="uploadExcel" name="file" accept=".xls,.xlsx" />
</form>

<div id="uploadStatus" style="margin-top:10px; margin-left:40px; font-weight:bold;"></div>

    <div class="upload-dropdown">
      <div class="option" id="uploadExcelBtn">Upload Excel</div>
      <div class="option" id="downloadTemplateBtn">Download Template</div>
      <div class="option" id="extractDataBtn">Extract Data</div>
    </div>
</div>


  </section>
</section>


<section id="halaman-peminjaman" class="hidden">
  <section class="max-w-7xl mx-auto px-6 py-12 flex flex-col items-center justify-center text-center gap-10">
    <div class="flex-1 space-y-6 max-w-3xl">
      <h2 class="text-5xl pt-16 font-extrabold leading-tight" style="font-family: 'Interphases Regular', sans-serif;">
        Daftar <span class="gradient-text ">Peminjaman</span> Alat Laboratorium
      </h2>

      <p class="text-1xl" style="color: #92DCE5;">
        Ajukan dan pantau peminjaman alat laboratorium dengan mudah, cepat, dan transparan melalui sistem yang dirancang agar lebih praktis dan efisien.
      </p>

      <!-- Search Bar -->
      <div class="form-control" id="search">
        <input class="input input-alt" placeholder="Apa yang Kamu Cari?" required="" type="text">
        <span class="input-border input-border-alt"></span>
      </div>
    </div>
  </section>

  <section class="max-w-8xl px-6 py-12">
    <main class="max-w-7xl mx-auto">
      <div class="flex flex-wrap items-center justify-between mb-8">
        <h2 class="text-xl font-medium" style="color: #ffffff;">Daftar Peminjaman</h2>

        <!-- ✅ Dropdown Filter -->

          <!-- Dropdown Alat -->
    <div class="flex flex-wrap gap-6 font-medium text-sm text-white relative" id="filterButtons">

    <!-- Tombol Kelas -->
    <div class="relative">
      <button id="btnKelas" class="hover:text-[#92DCE5] focus:text-[#92DCE5] transition">
        Kelas
      </button>
      <div id="dropdownKelas" class="dropdown-menu absolute right-0 mt-2 w-40 bg-[#2b2a2b] rounded-md shadow-lg z-10 text-right">
        <button data-filter="Semua" data-type="kelas" class="dropdown-item text-gray-300">Semua Kelas</button>
        <?php
        include "php/koneksi.php";
        $kelasQuery = mysqli_query($conn, "SELECT DISTINCT kelas FROM peminjaman ORDER BY kelas ASC");
        while ($row = mysqli_fetch_assoc($kelasQuery)) {
          $kelas = htmlspecialchars($row['kelas']);
          echo '<button data-filter="'.$kelas.'" data-type="kelas" class="dropdown-item text-gray-300">'.$kelas.'</button>';
        }
        ?>
      </div>
    </div>

    <!-- Tombol Alat -->
    <div class="relative">
      <button id="btnAlat" class="hover:text-[#92DCE5] focus:text-[#92DCE5] transition">
        Alat
      </button>
      <div id="dropdownAlat" class="dropdown-menu absolute right-0 mt-2 w-40 bg-[#2b2a2b] rounded-md shadow-lg z-10 text-right">
        <button data-filter="Semua" data-type="alat" class="dropdown-item text-gray-300">Semua Alat</button>
        <?php
        $alatQuery = mysqli_query($conn, "
            SELECT DISTINCT a.nama AS nama_alat
            FROM peminjaman p
            JOIN alat_lab a ON p.alat_id = a.id
            ORDER BY a.nama ASC
        ");
        while ($row = mysqli_fetch_assoc($alatQuery)) {
          $alat = htmlspecialchars($row['nama_alat']);
          echo '<button data-filter="'.$alat.'" data-type="alat" class="dropdown-item text-gray-300">'.$alat.'</button>';
        }
        ?>
      </div>
    </div>
    </div>
      </div>

      <div id="peminjamanContainer" class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6"></div>
    </main>
  </section>
</section>

<!-- ==================== HALAMAN RIWAYAT PEMINJAMAN ==================== -->
<section id="halaman-riwayat" class="hidden">
  <section class="max-w-8xl mx-auto px-6 py-12 flex flex-col items-center justify-center text-center gap-10">
    <div class="flex-1 space-y-6 max-w-3xl">
      <h2 class="text-5xl pt-16 font-extrabold leading-tight" style="font-family: 'Interphases Regular', sans-serif;">
        Riwayat <span class="gradient-text">Peminjaman</span> Alat Laboratorium
      </h2>

      <p class="text-1xl" style="color: #92DCE5;">
        Lacak seluruh aktivitas peminjaman dan pengembalian alat dengan akurat, tersimpan otomatis dalam riwayat yang terorganisir dan mudah diakses kapan saja.
      </p>

      <!-- Search Bar -->
      <div class="form-control" id="searchRiwayat">
        <input class="input input-alt" placeholder="Cari nama alat, peminjam, atau kelas..." type="text" id="searchInputRiwayat">
        <span class="input-border input-border-alt"></span>
      </div>
    </div>


    <div class="overflow-x-auto w-full mt-8 px-16">
      <table class="min-w-full mx-auto border border-gray-700 text-white rounded-lg overflow-hidden">
          <thead class="bg-[#1e1e1e]/80 backdrop-blur-md">
            <tr>
              <th class="px-4 py-2 border border-gray-600">No</th>
              <th class="px-4 py-2 border border-gray-600">Nama Peminjam</th>
              <th class="px-4 py-2 border border-gray-600">Kelas</th>
              <th class="px-4 py-2 border border-gray-600">Nama Alat</th>
              <th class="px-4 py-2 border border-gray-600">Tanggal Pinjam</th>
              <th class="px-4 py-2 border border-gray-600">Tanggal Kembali</th>
              <th class="px-4 py-2 border border-gray-600">Status</th>
            </tr>
          </thead>
          <tbody id="tabelRiwayat" class="bg-[#121212]/60 backdrop-blur-sm">
          <?php
          if ($riwayat && $riwayat->num_rows > 0) {
              $no = 1;
              while ($row = $riwayat->fetch_assoc()) {
                  echo "
                  <tr class='text-center border-b border-gray-700 hover:bg-[#2a2a2a] transition'>
                    <td class='px-4 py-2'>{$no}</td>
                    <td class='px-4 py-2'>{$row['nama_peminjam']}</td>
                    <td class='px-4 py-2'>{$row['kelas']}</td>
                    <td class='px-4 py-2'>{$row['nama_alat']}</td>
                    <td class='px-4 py-2'>{$row['tanggal_pinjam']}</td>
                    <td class='px-4 py-2'>{$row['tanggal_kembali']}</td>
                    <td class='px-4 py-2 text-green-400 font-medium'>Dikembalikan</td>
                  </tr>";
                  $no++;
              }
          } else {
              echo "<tr><td colspan='7' class='text-center py-4 text-gray-400'>Belum ada riwayat peminjaman.</td></tr>";
          }
          ?>
        </table>
      </div>
  </section>
</section>



<script>

let dataAlat = [];
let editMode = false;
let dataPeminjaman = [];

document.addEventListener("DOMContentLoaded", () => {
  document.getElementById("btnTambah").onclick = () => bukaModal();
  document.getElementById("alatForm").onsubmit = simpanData;
  document.getElementById("search").onkeyup = cariData;

  document.querySelector("#search input").addEventListener("keyup", cariData);

  // 🔧 Tambahkan event listener ke semua tombol kategori
  document.querySelectorAll("#kategoriButtons button").forEach(btn => {
    btn.addEventListener("click", (e) => {
      const kategori = e.target.dataset.kategori;
      loadAlat(kategori);

      // Tambah efek aktif
      document.querySelectorAll("#kategoriButtons button").forEach(b => b.classList.remove("text-[#92DCE5]"));
      e.target.classList.add("text-[#92DCE5]");
    });
  });

  // Muat awal
  loadAlat();
  loadPeminjaman();
});

// ==================== LOAD & TAMPIL DATA ALAT HALAMAN UTAMA====================
async function loadAlat(kategori = "Semua") {
  const res = await fetch(`php/get_items.php?kategori=${encodeURIComponent(kategori)}`);
  const data = await res.json();
  dataAlat = data;

  // Tampilkan data dalam bentuk card (halaman utama)
  tampilkanData(data);

  // Jika ada tabel daftar alat di halaman saat ini, tampilkan juga di situ
  const tabel = document.getElementById("tabelAlat");
  if (tabel) {
    tampilkanTabelAlat(data);
  }
}


function tampilkanData(data) {
  const container = document.getElementById("alatGrid");
  container.innerHTML = "";

  if (data.length === 0) {
    container.innerHTML = `<p class='col-span-full text-gray-500 text-center'>Tidak ada alat pada kategori ini.</p>`;
    return;
  }

  data.forEach(item => {
    container.innerHTML += `
      <div class="relative drop-shadow-xl w-64 h-80 overflow-hidden rounded-xl bg-[#1e1e1e]/70 backdrop-blur-md group">
        <div class="w-full h-40">
          <img src="${item.gambar ? item.gambar : 'https://i.pinimg.com/736x/0f/f7/62/0ff7627a4ebef19d8a96b4e6a39e1ec7.jpg'}"
              alt="${item.nama}"
              class="w-full h-full object-cover">
        </div>

        <div class="p-4 text-left text-white bg-[#1e1e1e]/70 backdrop-blur-md flex flex-col justify-between h-[calc(100%-10rem)] relative">
          <div class="flex justify-between items-center mb-2 relative">
            <h3 class="font-semibold text-base">${item.nama.replace(/\b\w/g, c => c.toUpperCase())}</h3>

            <div class="relative">
              <label class="hamburger cursor-pointer">
                <input type="checkbox">
                <svg viewBox="0 0 32 32" class="w-6 h-6">
                  <path class="line line-top-bottom" 
                    d="M27 10 13 10C10.8 10 9 8.2 9 6 9 3.5 10.8 2 13 2 
                      15.2 2 17 3.8 17 6L17 26C17 28.2 18.8 30 21 30 
                      23.2 30 25 28.2 25 26 25 23.8 23.2 22 21 22L7 22">
                  </path>
                  <path class="line" d="M7 16 27 16"></path>
                </svg>
              </label>

              <!-- Dropdown -->
              <div class="dropdown-menu absolute right-0 mt-2 w-28 bg-[#2b2a2b] rounded-md shadow-lg z-10">
                <button onclick="editData(${item.id})" class="dropdown-item text-blue-400">Edit</button>
                <button onclick="hapusData(${item.id})" class="dropdown-item text-red-400">Hapus</button>
              </div>
            </div>
          </div>

          <div>
            <p class="text-xs text-gray-300">Kategori: ${item.kategori}</p>
            <p class="text-xs mt-1 text-gray-400">Kondisi: 
              <span class="text-[#92DCE5] font-medium">${item.kondisi}</span>
            </p>
            <p class="text-xs text-gray-400 mt-1">Jumlah: ${item.jumlah}</p>
          </div>
        </div>
      </div>
    `;
  });
}

// ==================== TAMPILKAN DATA DALAM BENTUK TABEL DI HALAMAN DAFTAR ALAT ====================
function tampilkanTabelAlat(data) {
  const tabelBody = document.getElementById("tabelAlat");
  if (!tabelBody) return; // jika elemen tabel belum dimuat
  tabelBody.innerHTML = "";

  if (data.length === 0) {
    tabelBody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-gray-400">Tidak ada data alat.</td></tr>`;
    return;
  }

  data.forEach((item, index) => {
    tabelBody.innerHTML += `
      <tr class="border-b border-gray-700 hover:bg-[#2a2a2a] transition">
        <td class="px-4 py-2">${index + 1}</td>
        <td class="px-4 py-2">${item.nama}</td>
        <td class="px-4 py-2">${item.kategori}</td>
        <td class="px-4 py-2">${item.kode}</td>
        <td class="px-4 py-2">${item.jumlah}</td>
        <td class="px-4 py-2">${item.kondisi}</td>
      </tr>
    `;
  });
}

// ==================== FITUR SORTING DENGAN STATUS AKTIF ====================
let sortState = { column: null, ascending: true };

document.addEventListener("click", (e) => {
  const th = e.target.closest("th[data-sort]");
  if (!th) return;

  const column = th.getAttribute("data-sort");
  if (!dataAlat || dataAlat.length === 0) return;

  // Toggle arah sorting
  if (sortState.column === column) {
    sortState.ascending = !sortState.ascending;
  } else {
    sortState.column = column;
    sortState.ascending = true;
  }

  // Sort data
  const sorted = [...dataAlat].sort((a, b) => {
    let valA = a[column];
    let valB = b[column];

    if (typeof valA === "string") valA = valA.toLowerCase();
    if (typeof valB === "string") valB = valB.toLowerCase();

    if (valA < valB) return sortState.ascending ? -1 : 1;
    if (valA > valB) return sortState.ascending ? 1 : -1;
    return 0;
  });

  // Tampilkan ulang tabel
  tampilkanTabelAlat(sorted);

  document.querySelectorAll("th[data-sort]").forEach(el => {
    el.classList.remove("sort-asc", "sort-desc");
  });

  th.classList.add(sortState.ascending ? "sort-asc" : "sort-desc");

});

// ==================== FITUR SEARCH DI HALAMAN DAFTAR ALAT ====================
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("searchInputAlat");

  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const keyword = e.target.value.toLowerCase();

      // Filter data berdasarkan nama, kategori, kode, kondisi
      const filtered = dataAlat.filter(item =>
        item.nama.toLowerCase().includes(keyword) ||
        item.kategori.toLowerCase().includes(keyword) ||
        item.kode.toLowerCase().includes(keyword) ||
        item.kondisi.toLowerCase().includes(keyword)
      );

      tampilkanTabelAlat(filtered);
    });
  }
});


// ==================== DROPDOWN HAMBURGER EDIT/HAPUS ====================
document.addEventListener("click", (e) => {
  const isHamburger = e.target.closest(".hamburger");
  const dropdowns = document.querySelectorAll(".dropdown-menu");
  const hamburgerInputs = document.querySelectorAll(".hamburger input");

  // Tutup semua dropdown alat
  dropdowns.forEach(menu => menu.classList.remove("show"));
  hamburgerInputs.forEach(input => (input.checked = false));

  // Kalau klik di hamburger
  if (isHamburger) {
    e.stopPropagation();
    const dropdown = isHamburger.parentElement.querySelector(".dropdown-menu");
    const input = isHamburger.querySelector("input");
    dropdown.classList.toggle("show");
    input.checked = !input.checked;
  }
});

// ==================== MODAL CRUD ====================
function bukaModal(item = null) {
  document.getElementById("modal").classList.remove("hidden");
  if (item) {
    editMode = true;
    document.getElementById("modalTitle").innerText = "Edit Alat";
    for (const key in item) {
      if (document.getElementById(key)) document.getElementById(key).value = item[key];
    }
  } else {
    editMode = false;
    document.getElementById("modalTitle").innerText = "Tambah Alat";
    document.getElementById("alatForm").reset();
    document.getElementById("id").value = "";
  }
}

function tutupModal() {
  document.getElementById("modal").classList.add("hidden");
}

async function simpanData(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const url = editMode ? "php/update_item.php" : "php/add_item.php";
  const res = await fetch(url, { method: "POST", body: formData });
  const hasil = await res.json();
  if (hasil.status === "success") {
    tutupModal();
    loadAlat();
  } else {
    alert("Gagal menyimpan: " + hasil.message);
  }
}

function editData(id) {
  const item = dataAlat.find(a => a.id == id);
  bukaModal(item);
}

async function hapusData(id) {
  if (!confirm("Yakin ingin menghapus alat ini?")) return;
  const formData = new FormData();
  formData.append("id", id);
  const res = await fetch("php/delete_item.php", { method: "POST", body: formData });
  const hasil = await res.json();
  if (hasil.status === "success") loadAlat();
  else alert("Gagal menghapus: " + hasil.message);
}

function cariData(e) {
  const term = e.target.value.toLowerCase();
  const hasil = dataAlat.filter(i =>
    i.nama.toLowerCase().includes(term) ||
    i.kode.toLowerCase().includes(term) ||
    i.kategori.toLowerCase().includes(term)
  );
  tampilkanData(hasil);
}

// ==================== NAVIGASI ANTAR HALAMAN ====================
document.addEventListener("DOMContentLoaded", () => {
  const navUtama = document.getElementById("nav-utama");
  const navDaftarAlat = document.getElementById("nav-daftarAlat");
  const navPeminjaman = document.getElementById("nav-peminjaman");
  const navRiwayat = document.getElementById("nav-riwayat");

  const halamanUtama = document.getElementById("halaman-utama");
  const halamanDaftarAlat = document.getElementById("halaman-daftarAlat");
  const halamanPeminjaman = document.getElementById("halaman-peminjaman");
  const halamanRiwayat = document.getElementById("halaman-riwayat");

  function showPage(page) {
    [halamanUtama, halamanDaftarAlat, halamanPeminjaman, halamanRiwayat].forEach(h => h.classList.add("hidden"));
    page.classList.remove("hidden");
  }

  navUtama.onclick = () => showPage(halamanUtama);
  navDaftarAlat.onclick = () => showPage(halamanDaftarAlat);
  navPeminjaman.onclick = () => showPage(halamanPeminjaman);
  navRiwayat.onclick = () => {
    showPage(halamanRiwayat);
    loadRiwayat();
  };
});



// ==================== DROPDOWN FILTER (KELAS & ALAT) ====================
document.addEventListener("DOMContentLoaded", () => {
  const btnKelas = document.getElementById("btnKelas");
  const btnAlat = document.getElementById("btnAlat");
  const dropdownKelas = document.getElementById("dropdownKelas");
  const dropdownAlat = document.getElementById("dropdownAlat");

  if (btnKelas && btnAlat && dropdownKelas && dropdownAlat) {
    btnKelas.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdownKelas.classList.toggle("show");
      dropdownAlat.classList.remove("show");
    });

    btnAlat.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdownAlat.classList.toggle("show");
      dropdownKelas.classList.remove("show");
    });

    document.addEventListener("click", (e) => {
      if (!e.target.closest("#filterButtons")) {
        dropdownKelas.classList.remove("show");
        dropdownAlat.classList.remove("show");
      }
    });
  }
});

// ==================== FILTER DATA PEMINJAMAN ====================
let filterKelas = "";
let filterAlat = ""; // 🔹 Simpan semua data agar bisa di-filter dan dicari

document.querySelectorAll(".dropdown-item").forEach(btn => {
  btn.addEventListener("click", (e) => {
    const type = e.target.dataset.type;
    const value = e.target.dataset.filter;
    if (type === "kelas") filterKelas = value === "Semua" ? "" : value;
    if (type === "alat") filterAlat = value === "Semua" ? "" : value;
    loadPeminjaman();
  });
});

async function loadPeminjaman() {
  const res = await fetch("php/get_peminjaman.php");
  const data = await res.json();
  dataPeminjaman = data; // 🔹 Simpan ke variabel global

  const filtered = data.filter(item => {
    const matchKelas = !filterKelas || item.kelas === filterKelas;
    const matchAlat = !filterAlat || item.nama_alat === filterAlat;
    return matchKelas && matchAlat;
  });

  renderPeminjaman(filtered);
}

// ==================== RENDER DATA PEMINJAMAN ====================
function renderPeminjaman(data) {
  const container = document.getElementById("peminjamanContainer");
  container.innerHTML = "";

  if (!data || data.length === 0) {
    container.innerHTML = `<p class="text-gray-400">Tidak ada data sesuai filter.</p>`;
    return;
  }

  data.forEach(item => {
    container.innerHTML += `
      <div class="relative drop-shadow-xl w-64 h-80 overflow-hidden rounded-xl bg-[#1e1e1e]/70 backdrop-blur-md group">
        <div class="w-full h-40">
          <img src="${item.gambar ? item.gambar : 'https://i.pinimg.com/736x/0f/f7/62/0ff7627a4ebef19d8a96b4e6a39e1ec7.jpg'}"
              alt="${item.nama_alat}"
              class="w-full h-full object-cover">
        </div>
        <div class="p-4 text-left text-white bg-[#1e1e1e]/70 backdrop-blur-md flex flex-col justify-between h-[calc(100%-10rem)]">
          <div>
            <h3 class="font-semibold text-lg mb-1">${item.nama_alat}</h3>
            <p class="text-sm text-gray-300 mb-1">${item.nama_siswa}</p>
            <p class="text-sm text-gray-400 mb-1">${item.kelas}</p>
          </div>
          <div class="mt-3 text-xs text-gray-400 border-t border-gray-600 pt-2">
            <p>⏰ ${item.tanggal_pinjam}</p>
            <p class="text-[#92DCE5] font-medium">${item.status}</p>
          </div>
        </div>
      </div>`;
  });
}

// ==================== SEARCH di HALAMAN PEMINJAMAN ====================
document.addEventListener("DOMContentLoaded", () => {
  const searchInputPeminjaman = document.querySelector("#halaman-peminjaman #search input");

  if (searchInputPeminjaman) {
    searchInputPeminjaman.addEventListener("input", (e) => {
      const keyword = e.target.value.toLowerCase();
      const hasil = filterDataPeminjaman(keyword); // 🔹 gunakan fungsi pencarian
      renderPeminjaman(hasil);
    });
  }

  loadPeminjaman(); // 🔹 Muat data saat halaman siap
});

// ==================== FUNGSI FILTER DATA BERDASARKAN SEARCH ====================
function filterDataPeminjaman(keyword) {
  return dataPeminjaman.filter(item =>
    item.nama_alat.toLowerCase().includes(keyword) ||
    item.nama_siswa.toLowerCase().includes(keyword) ||
    item.kelas.toLowerCase().includes(keyword) ||
    item.status.toLowerCase().includes(keyword)
  );
}

// ==================== LOAD RIWAYAT PEMINJAMAN ====================
async function loadRiwayat() {
  const res = await fetch("php/get_riwayat.php");
  const data = await res.json();

  const tabelBody = document.getElementById("tabelRiwayat");
  tabelBody.innerHTML = "";

  if (data.length === 0) {
    tabelBody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-gray-400">Belum ada riwayat peminjaman.</td></tr>`;
    return;
  }

  data.forEach((item, index) => {
    tabelBody.innerHTML += `
      <tr class="border-b border-gray-700 hover:bg-[#2a2a2a] transition">
        <td class="px-4 py-2">${index + 1}</td>
        <td class="px-4 py-2">${item.nama_peminjam}</td>
        <td class="px-4 py-2">${item.kelas}</td>
        <td class="px-4 py-2">${item.nama_alat}</td>
        <td class="px-4 py-2">${item.tanggal_pinjam}</td>
        <td class="px-4 py-2">${item.tanggal_kembali}</td>
        <td class="px-4 py-2 text-[#FFBF59]">${item.status}</td>
      </tr>
    `;
  });
}

// Panggil loadRiwayat() ketika halaman “Riwayat Peminjaman” dibuka
document.getElementById("nav-riwayat").addEventListener("click", () => {
  tampilHalaman("halaman-riwayat");
  loadRiwayat();
});

document.getElementById("searchInputRiwayat").addEventListener("keyup", function() {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll("#tabelRiwayat tr");

    rows.forEach(row => {
        const namaPeminjam = row.cells[1]?.textContent.toLowerCase() || "";
        const kelas = row.cells[2]?.textContent.toLowerCase() || "";
        const namaAlat = row.cells[3]?.textContent.toLowerCase() || "";

        if (namaPeminjam.includes(keyword) || kelas.includes(keyword) || namaAlat.includes(keyword)) {
            row.style.display = "";
        } else if (row.querySelector("td[colspan]")) {
            // baris pesan "Belum ada riwayat" biarkan tampil
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});

// ==================== DROPDOWN FILE ====================

const uploadContainer = document.querySelector(".upload-container");
const uploadButton = document.querySelector(".continue-application");

uploadButton.addEventListener("click", (e) => {
  e.stopPropagation();
  uploadContainer.classList.toggle("active");
});

document.addEventListener("click", (e) => {
  if (!uploadContainer.contains(e.target)) {
    uploadContainer.classList.remove("active");
  }
});

// ==================== UPLOAD EXCEL ====================

console.log("Script upload Excel aktif!"); // ← Tambahkan baris ini


const uploadBtn = document.getElementById('uploadExcelBtn');
const fileInput = document.getElementById('uploadExcel');
const uploadStatus = document.getElementById('uploadStatus');

// Klik tombol → buka file explorer
uploadBtn.addEventListener('click', () => {
  fileInput.click();
});

// Saat file dipilih
fileInput.addEventListener('change', async () => {
  if (!fileInput.files.length) return;
  
  const formData = new FormData();
  formData.append('file', fileInput.files[0]);
  
  uploadStatus.textContent = 'Mengunggah dan memproses data...';
  uploadStatus.style.color = 'blue';
  
  try {
    console.log("Mengirim file:", fileInput.files[0].name);
    
    const response = await fetch('excel/upload_excel.php', {
      method: 'POST',
      body: formData
    });
    
    console.log("Response status:", response.status);
    
    // Ambil response mentah untuk debugging
    const text = await response.text();
    console.log("Response raw:", text);
    
    let result;
    try {
      result = JSON.parse(text); // coba ubah ke JSON
    } catch (jsonError) {
      console.error("Gagal parse JSON:", jsonError);
      uploadStatus.textContent = 'Server mengirim response tidak valid.';
      uploadStatus.style.color = 'red';
      return;
    }
    
    if (result.status === 'success') {
      uploadStatus.textContent = result.message;
      uploadStatus.style.color = 'green';
    } else {
      uploadStatus.textContent = 'Gagal: ' + result.message;
      uploadStatus.style.color = 'red';
    }
    
  } catch (error) {
    console.error("Upload error:", error);
    uploadStatus.textContent = 'Terjadi kesalahan saat mengupload.';
    uploadStatus.style.color = 'red';
  }
  
});

// Tombol download template
document.getElementById('downloadTemplateBtn').addEventListener('click', function() {
  window.location.href = 'excel/download_template.php';
});

document.getElementById('extractDataBtn').addEventListener('click', function() {
  window.location.href = 'excel/export_excel.php';
});

</script>


</body>
</html>

