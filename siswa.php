<?php
session_start();
include "php/koneksi.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "siswa") {
    header("Location: login.php");
    exit;
}

$kelas = $_SESSION["kelas"];
$jurusan = $_SESSION["jurusan"];

$result = $conn->query("SELECT * FROM alat_lab WHERE jurusan = '$jurusan' ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Peminjaman Alat - LAB TKJJ</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #121212;
      color: #ffffff;
    }
    input, select, textarea {
      background-color: #1e1e1e;
      color: white;
      border: 1px solid #444;
    }
    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #92DCE5;;
    }
    label {
      color: #ffffff;
    }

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

.input1 {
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

.input1-border {
  position: absolute;
  background: var(--border-after-color);
  width: 0%;
  height: 2px;
  bottom: 0;
  left: 0;
  transition: width 0.3s cubic-bezier(0.6, -0.28, 0.735, 0.045);
}

.input1:focus {
  outline: none;
}

.input1:focus + .input1-border {
  width: 100%;
}

.form-control {
  position: relative;
  --width-of-input: 300px;
}

.input1-alt {
  font-size: 0.9rem;
  padding-inline: 1em;
  padding-block: 0.8em;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.input1-border-alt {
  height: 3px;
  background: linear-gradient(90deg, #FF6464 0%, #FFBF59 50%, #47C9FF 100%);
  transition: width 0.4s cubic-bezier(0.42, 0, 0.58, 1.00);
}

.input1-alt:focus + .input1-border-alt {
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

/* Aktifkan efek hover melalui klik di HP */
@media (max-width: 768px) {
  /* Hilangkan tooltip di HP */
  .example-2 .icon-content .tooltip {
    display: none !important;
  }

  /* Tambahkan efek aktif (klik) */
  .example-2 .icon-content.active a {
    box-shadow: 3px 2px 25px 0px rgba(0,0,0,0.2);
    color: white;
  }

  .example-2 .icon-content.active a .filled {
    height: 100%;
  }

  .example-2 .icon-content.active a svg {
    color: white;
    fill: white;
    stroke: white;
    transition: all 0.3s ease-in-out;
    z-index: 2;
    position: relative;
  }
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

.favorite-btn {
  user-select: none;
  color: white;
}

input:checked + label svg {
  fill: hsl(142, 71%, 45%);
  stroke: hsl(142, 71%, 45%);
  animation: cartButton 0.8s;
}

@keyframes cartButton {
  0%, 50%, 100% { transform: scale(1); }
  25%, 75% { transform: scale(1.3); }
}

input + label .action {
  position: relative;
  overflow: hidden;
  display: grid;
}

input + label .action span {
  grid-column: 1;
  grid-row: 1;
  transition: all .5s;
}

input + label .action .option-1 {
  transform: translateY(0);
  opacity: 1;
}

input:checked + label .action .option-1 {
  transform: translateY(-100%);
  opacity: 0;
}

input + label .action .option-2 {
  transform: translateY(100%);
  opacity: 0;
}

input:checked + label .action .option-2 {
  transform: translateY(0);
  opacity: 1;
}

/* Layout kartu responsif */
@media (max-width: 768px) {
  .card-alat {
    flex-direction: row !important;
    align-items: center;
    height: auto;
    width: 100%;
  }

  .card-alat img {
    width: 25%;
    height: 100%;
    object-fit: cover;
    border-radius: 0.75rem 0 0 0.75rem;
  }

  .card-info {
    padding: 0.75rem 1rem;
    flex: 1;
  }

  .card-actions {
    flex-direction: column;
    gap: 0.5rem;
    justify-content: center;
    padding: 0.5rem;
  }

  .card-actions button,
  .card-actions label {
    width: 100%;
  }
}

/* Sembunyikan scrollbar tapi tetap bisa scroll */
#modalPeminjaman > div {
  scrollbar-width: none; /* Firefox */
  -ms-overflow-style: none; /* IE 10+ */
}

#modalPeminjaman > div::-webkit-scrollbar {
  display: none; /* Chrome, Safari, Edge */
}


  </style>
</head>
<body>

<nav class="bottom-nav">
  <ul class="example-2">
    <li class="icon-content relative">
      <span class="tooltip absolute bottom-16 left-1/2 -translate-x-1/2 bg-black/60 text-white text-xs py-1 px-2 rounded-md opacity-0 transition duration-300">
        Keranjang Pinjaman
      </span>
            <a data-social="spotify" id="btnTambah" class="flex items-center justify-center w-16 h-16 rounded-full 
                bg-white/10 backdrop-blur-md border border-white/20 
                text-white shadow-lg hover:bg-white/20 transition duration-300">
        <div class="filled"></div>
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" 
             viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" 
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.293 2.293A1 1 0 007 17h10m0 0a2 2 0 11-4 0m4 0a2 2 0 104 0" />
        </svg>
      </a>
    </li>

    <li class="icon-content relative">
      <span class="tooltip">Daftar Peminjaman</span>
      <a data-social="pinterest" id="btnDaftarPinjam" class="flex items-center justify-center w-16 h-16 rounded-full 
        bg-white/10 backdrop-blur-md border border-white/20 
        text-white shadow-lg hover:bg-white/20 transition duration-300">
        <div class="filled"></div>
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" 
             viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" 
                d="M5 13l4 4L19 7" />
        </svg>
      </a>
    </li>
  </ul>
</nav>

<section class="max-w-7xl mx-auto px-6 pt-12 lg:py-12 flex flex-col items-center justify-center text-center gap-6">
  <div class="flex-1 space-y-4 w-full">
    <!-- Judul -->
    <h2 class="pt-5 font-extrabold leading-tight text-center" style="font-family: 'Interphases Regular', sans-serif;">
      <span class="gradient-text text-5xl md:text-6xl lg:text-7xl xl:text-8xl block leading-none">ThreƐtory</span>
      <span class="text-xs md:text-sm lg:text-lg xl:text-xl text-gray-400 font-light block mt-1">(Skanthree's Inventory)</span>
    </h2>

    <!-- Deskripsi -->
    <p class="text-[10px] sm:text-xs md:text-sm lg:text-base text-[#92DCE5] leading-snug max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl mx-auto mt-2">
      Temukan, catat, dan kelola semua alat laboratorium dalam satu sistem yang modern, efisien, dan mudah digunakan.
    </p>

    <!-- Search Bar -->
    <div class="form-control mt-4 w-[90%] sm:w-[80%] md:w-[70%] lg:w-[75%] xl:w-[80%] 2xl:w-[70%] mx-auto" id="search">
      <input 
        class="input1 input1-alt text-xs md:text-sm lg:text-base px-3 py-2 md:px-4 md:py-3 w-full rounded-lg" 
        placeholder="Apa yang Kamu Cari?" 
        required 
        type="text"
      >
      <span class="input1-border input1-border-alt"></span>
    </div>
  </div>
</section>


<!-- Modal Keranjang -->
<div id="modalKeranjang" class="fixed inset-0 hidden bg-black bg-opacity-70 flex items-center justify-center z-40">
  <div class="bg-[#1e1e1e] border border-gray-700 rounded-2xl lg:w-[400px] w-full mx-10 max-h-[80vh] overflow-y-auto p-6 shadow-xl">
    <h2 class="lg:text-xl text-sm font-semibold mb-4 text-[#47C9FF]">Keranjang Pinjaman</h2>
    <div id="isiKeranjang" class="lg:text-xl text-sm space-y-4"></div>
    <div class="flex justify-end mt-6 gap-3">
      <button onclick="tutupKeranjang()" class="lg:text-xl text-sm bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Tutup</button>
      <button onclick="konfirmasiSemua()" class="lg:text-xl text-sm bg-[#47C9FF] text-white px-4 py-2 rounded-lg hover:bg-[ #47C9FF] transition">Pinjam Semua</button>
    </div>
  </div>
</div>

<div id="modalPeminjaman" class="fixed inset-0 hidden bg-black bg-opacity-70 flex items-center justify-center z-40">
  <div class="bg-[#1e1e1e] border border-gray-700 rounded-2xl lg:w-[400px] w-full mx-10 lg:max-h-[80vh] max-h-[60vh] overflow-y-auto  p-6 shadow-xl">
    <h2 class="lg:text-xl text-sm font-semibold mb-4 text-[#FF6464]">Daftar Peminjaman Kamu</h2>
    <div id="isiPeminjaman" class="space-y-4"></div>
    <div class="flex justify-end mt-6">
      <button onclick="tutupModalPeminjaman()" class="lg:text-xl text-sm bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
        Tutup
      </button>
    </div>
  </div>
</div>



  <main class="max-w-7xl mx-auto px-6">
    <!-- Data siswa -->
    <div class="rounded-lg lg:p-6 pt-6 lg:mb-8 max-w-2xl mx-auto">
      <input type="hidden" name="jurusan" value="<?= htmlspecialchars($_SESSION['jurusan']) ?>">

      <form id="formSiswa">
        <div>
          <input id="namaSiswa" type="text" required class="text-center rounded-lg w-full p-2 text-sm lg:text-xl" placeholder="Nama Pminjam">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1 hidden">Kelas</label>
          <input class="hidden" id="kelas" type="text" value="<?= htmlspecialchars($kelas) ?>" readonly class="rounded-lg w-full p-2 cursor-not-allowed opacity-80">
        </div>
      </form>
    </div>

  </main>
    <!-- Daftar alat -->
      <section class="max-w-8xl px-6 lg:py-12">
        <main class="max-w-7xl mx-auto">
          <div id="alatGridLaptop" class="hidden lg:grid mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6"></div>
        </main>

        <div id="alatGridMobile" class="grid lg:hidden mt-6 mb-60 grid-cols-1 gap-4"></div>

      </section>

  <!-- Modal Konfirmasi Pinjam -->
  <div id="modalPinjam" class="fixed inset-0 hidden bg-black bg-opacity-70 flex items-center justify-center z-30">
    <div class="bg-[#1e1e1e] border border-gray-700 rounded-2xl lg:w-[380px]  w-full mx-10 p-6 shadow-xl">
      <h2 class="lg:text-xl text-sm font-semibold mb-4 text-[#47C9FF]">Konfirmasi Peminjaman</h2>
      <p id="alatDipinjam" class="lg:text-xl text-sm mb-4 text-gray-200"></p>
      <div class="flex justify-end gap-3">
        <button type="button" onclick="tutupModal()" class="lg:text-xl text-sm bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</button>
        <button id="btnKonfirmasi" class="lg:text-xl text-sm bg-[#47C9FF] text-white px-4 py-2 rounded-lg hover:bg-[ #47C9FF] transition">Pinjam</button>
      </div>
    </div>
  </div>

<script>
// ==================== VARIABEL GLOBAL ====================
const alatGridLaptop = document.getElementById("alatGridLaptop");
const alatGridMobile = document.getElementById("alatGridMobile");
const modalPinjam = document.getElementById("modalPinjam");
const alatDipinjam = document.getElementById("alatDipinjam");
const btnKonfirmasi = document.getElementById("btnKonfirmasi");
const listContainer = document.createElement("div");

let semuaAlat = []; // simpan semua data alat untuk filter
let alatTerpilih = null;
let keranjang = JSON.parse(localStorage.getItem("keranjang") || "[]"); // Keranjang

// ==================== LOAD ALAT ====================
async function loadAlat() {
  try {
    const res = await fetch("php/get_items.php");
    semuaAlat = await res.json();

    const searchInput = document.querySelector("#search input");

    function tampilkanAlat(filterText = "") {
      const filtered = semuaAlat.filter(alat =>
        alat.nama.toLowerCase().includes(filterText.toLowerCase()) ||
        alat.kategori.toLowerCase().includes(filterText.toLowerCase())
      );

      if (filtered.length === 0) {
        alatGridLaptop.innerHTML = `<p class="text-gray-400 text-center col-span-full">Tidak ada alat yang cocok.</p>`;
        alatGridMobile.innerHTML = `<p class="text-gray-400 text-center col-span-full">Tidak ada alat yang cocok.</p>`;
        return;
      }

      // -------------------- Card Laptop --------------------
      alatGridLaptop.innerHTML = filtered.map(alat => {
        const sudahDipilih = keranjang.some(item => item.id === alat.id);
        const checkedAttr = sudahDipilih ? "checked" : "";

        return `
          <div class="relative drop-shadow-xl w-64 h-90 overflow-hidden rounded-xl bg-[#1e1e1e]/70 backdrop-blur-md group">
            <div class="w-full h-40">
              <img src="${alat.gambar || 'img/default-alat.png'}"
                   alt="${alat.nama}"
                   class="w-full h-full object-cover">
              <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent 
                opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>

            <div class="p-4 text-left text-white flex flex-col justify-between h-[calc(100%-10rem)]">
              <h3 class="text-sm text-white-400 mb-1">${alat.nama}</h3>
              <p class="text-sm text-gray-400 mb-1">${alat.kategori}</p>
              <p class="text-sm text-gray-300 mb-1">Stok: <span class="font-semibold text-green-400">${alat.jumlah}</span></p>
              <p class="text-sm text-gray-300 mb-3">Kondisi: <span class="font-semibold text-blue-400">${alat.kondisi}</span></p>

              <div class="flex justify-between items-center gap-2 mt-auto">
                <button onclick="pinjamAlat(${alat.id}, '${alat.nama}')"
                  class="flex-grow bg-gradient-to-r from-[#92DCE5] to-[#92DCE5] text-black py-2 rounded-xl font-medium transition-all duration-300 hover:from-[#FFBF59] hover:to-[#FFBF59]">
                  Pinjam
                </button>

                <div class="w-12 flex justify-center">
                  <input 
                      type="checkbox" 
                      id="fav-${alat.id}" 
                      class="hidden peer" 
                      onchange="toggleKeranjang(${alat.id}, '${alat.nama}', '${alat.kategori}', this.checked)"
                      ${checkedAttr}>
                  <label for="fav-${alat.id}" 
                    class="w-12 h-10 flex items-center justify-center rounded-xl cursor-pointer bg-white/10 backdrop-blur-md border border-white/20 transition-all duration-300 hover:bg-white/20 peer-checked:bg-[#08605F]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                      fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      class="feather feather-shopping-cart">
                      <circle cx="9" cy="21" r="1"></circle>
                      <circle cx="20" cy="21" r="1"></circle>
                      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                  </label>
                </div>
              </div>
            </div>
          </div>
        `;
      }).join("");

      // -------------------- Card Mobile --------------------
      alatGridMobile.innerHTML = filtered.map(alat => {
        const sudahDipilih = keranjang.some(item => item.id == alat.id);
        return `
          <div class="relative flex items-center bg-[#1e1e1e]/70 backdrop-blur-md rounded-xl p-3 text-white shadow-lg w-full max-w-md mx-auto overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-28">
              <img src="${alat.gambar || 'img/default-alat.png'}" alt="${alat.nama}" class="w-full h-full object-cover rounded-l-xl">
              <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent rounded-l-xl"></div>
            </div>

            <div class="ml-28 pl-1 flex-1 flex flex-col justify-between z-10">
              <div>
                <h3 class="text-base font-semibold truncate">${alat.nama}</h3>
                <p class="text-sm text-gray-400">${alat.kategori}</p>
                <p class="text-xs text-gray-300 mt-1">Stok: <span class="text-green-400 font-medium">${alat.jumlah}</span></p>
              </div>

              <div class="flex items-center justify-between mt-2 gap-2">
                <button onclick="pinjamAlat(${alat.id}, '${alat.nama}')"
                  class="flex-grow bg-[#92DCE5] text-black text-xs py-1.5 px-3 rounded-md hover:bg-[#FFBF59] transition-all duration-300">
                  Pinjam
                </button>

                <button id="btn-keranjang-${alat.id}"
                  class="w-10 h-8 flex items-center justify-center rounded-lg cursor-pointer 
                         bg-white/10 backdrop-blur-md border border-white/20 transition-all duration-300 
                         hover:bg-white/20 ${sudahDipilih ? 'bg-[#08605F] border-[#92DCE5]' : ''}">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="${sudahDipilih ? '#92DCE5' : 'white'}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-shopping-cart">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        `;
      }).join("");

      // -------------------- Event Listener Tombol Keranjang --------------------
      document.querySelectorAll("[id^='btn-keranjang-']").forEach(btn => {
        btn.addEventListener("click", () => {
          const id = btn.id.replace("btn-keranjang-", "");
          const alat = semuaAlat.find(a => a.id == id);
          const sudahAda = keranjang.some(item => item.id == id);

          if (sudahAda) {
            keranjang = keranjang.filter(item => item.id != id);
          } else {
            keranjang.push({ id: alat.id, nama: alat.nama, kategori: alat.kategori });
          }

          localStorage.setItem("keranjang", JSON.stringify(keranjang));

          if (sudahAda) {
            btn.classList.remove("bg-[#08605F]", "border-[#92DCE5]");
            btn.style.borderColor = "rgba(255,255,255,0.2)";
            btn.querySelector("svg").style.stroke = "white";
          } else {
            btn.classList.add("bg-[#08605F]", "border-[#92DCE5]");
            btn.querySelector("svg").style.stroke = "#92DCE5";
          }
        });
      });
    }

    // Jalankan pertama kali
    tampilkanAlat();

    // Pencarian real-time
    searchInput.addEventListener("input", e => tampilkanAlat(e.target.value));

  } catch (error) {
    console.error("Gagal memuat data alat:", error);
    alatGridLaptop.innerHTML = `<p class="text-red-500">Gagal memuat daftar alat.</p>`;
    alatGridMobile.innerHTML = `<p class="text-red-500">Gagal memuat daftar alat.</p>`;
  }
}

// ==================== MODAL PINJAM ====================
function pinjamAlat(id, nama) {
  alatTerpilih = id;
  alatDipinjam.textContent = `Apakah kamu ingin meminjam alat "${nama}" ini?`;
  modalPinjam.classList.remove("hidden");
}

function tutupModal() {
  modalPinjam.classList.add("hidden");
  alatTerpilih = null;
}

btnKonfirmasi.addEventListener("click", async () => {
  const namaSiswa = document.getElementById("namaSiswa").value.trim();
  const kelas = document.getElementById("kelas").value.trim();

  if (!namaSiswa || !kelas) {
    alert("Isi data siswa terlebih dahulu!");
    return;
  }

  try {
    const formData = new FormData();
    formData.append('nama_siswa', namaSiswa);
    formData.append('kelas', kelas);
    formData.append('alat_id', alatTerpilih);

    const res = await fetch('php/pinjam_alat.php', { method: 'POST', body: formData });
    const result = await res.text();

    alert(result);  // alert sukses
    tutupModal();

    // Hanya reload data alat, jangan panggil global loadPeminjaman
    await loadAlat();

    // Update modal peminjaman bottom nav jika terbuka
    if (!document.getElementById("modalPeminjaman").classList.contains("hidden")) {
      await loadPeminjamanModal();
    }

  } catch (err) {
    console.error(err);
    alert("Terjadi kesalahan saat meminjam alat.");
  }
});

// ==================== KERANJANG ====================
document.getElementById("btnTambah").addEventListener("click", bukaKeranjang);

function toggleKeranjang(id, nama, kategori, checked) {
  if (checked) {
    keranjang.push({ id, nama, kategori });
  } else {
    keranjang = keranjang.filter(item => item.id !== id);
  }
  localStorage.setItem("keranjang", JSON.stringify(keranjang));
}

function bukaKeranjang() {
  const modal = document.getElementById("modalKeranjang");
  const isi = document.getElementById("isiKeranjang");
  const nama = document.getElementById("namaSiswa").value.trim();
  const kelas = document.getElementById("kelas").value.trim();

  if (!nama || !kelas) { alert("Nama dan kelas harus diisi terlebih dahulu!"); return; }

  isi.innerHTML = keranjang.length === 0 
    ? `<p class="text-gray-400 text-center">Keranjang masih kosong.</p>`
    : keranjang.map(item => `
        <div class="flex justify-between items-center bg-[#2a2a2a] p-3 rounded-lg">
          <div>
            <p class="font-semibold text-white">${item.nama}</p>
            <p class="text-sm text-gray-400">${item.kategori ?? ''}</p>
          </div>
          <button onclick="hapusDariKeranjang(${item.id})" class="text-red-400 hover:text-red-500 text-sm">Hapus</button>
        </div>
      `).join('');

  modal.classList.remove("hidden");
}

function tutupKeranjang() { document.getElementById("modalKeranjang").classList.add("hidden"); }
function hapusDariKeranjang(id) { keranjang = keranjang.filter(item => item.id !== id); bukaKeranjang(); }

function konfirmasiSemua() {
  const nama = document.getElementById("namaSiswa").value.trim();
  const kelas = document.getElementById("kelas").value.trim();
  if (!nama || !kelas) { alert("Nama dan kelas harus diisi!"); return; }
  if (keranjang.length === 0) { alert("Keranjang masih kosong!"); return; }

  kirimPeminjaman(nama, kelas);
}

async function kirimPeminjaman(nama, kelas) {
  try {
    const formData = new FormData();
    formData.append('nama_siswa', nama);
    formData.append('kelas', kelas);
    formData.append('alat_list', JSON.stringify(keranjang.map(a => a.id)));

    const res = await fetch('php/pinjam_alat.php', { method: 'POST', body: formData });
    const result = await res.text();
    alert(result);

    keranjang.length = 0;
    localStorage.setItem("keranjang", JSON.stringify(keranjang));

    tutupKeranjang();
    await loadAlat();

    // Update modal peminjaman bottom nav jika terbuka
    if (!document.getElementById("modalPeminjaman").classList.contains("hidden")) {
      await loadPeminjamanModal();
    }

    // Reset UI tombol keranjang
    document.querySelectorAll("input[id^='fav-']").forEach(chk => chk.checked = false);
    document.querySelectorAll("[id^='btn-keranjang-']").forEach(btn => {
      btn.classList.remove("bg-[#08605F]", "border-[#92DCE5]");
      btn.querySelector("svg").style.stroke = "white";
    });

  } catch (err) {
    console.error(err);
    alert("Terjadi kesalahan saat meminjam alat dari keranjang.");
  }
}

// ==================== MODAL PEMINJAMAN (BOTTOM NAV) ====================
const modal = document.getElementById("modalPeminjaman");
const daftarIcon = document.getElementById("btnDaftarPinjam").closest('.icon-content');

async function loadPeminjamanModal() {
  const isi = document.getElementById("isiPeminjaman");
  try {
    const res = await fetch("php/get_peminjaman.php");
    const data = await res.json();

    isi.innerHTML = data.length === 0 
      ? `<p class="text-gray-400 text-center">Belum ada alat yang sedang dipinjam.</p>`
      : data.map(p => `
          <div class="flex justify-between items-center bg-[#2a2a2a] p-3 rounded-lg">
            <div>
              <p class="font-semibold text-white">${p.nama_alat}</p>
              <p class="text-sm text-gray-400">${new Date(p.tanggal_pinjam).toLocaleString("id-ID")}</p>
            </div>
            <button onclick="kembalikan(${p.id})" class="text-red-400 hover:text-red-500 text-sm">Kembalikan</button>
          </div>
        `).join('');
  } catch (err) {
    console.error(err);
    isi.innerHTML = `<p class="text-red-400 text-center">Gagal memuat daftar peminjaman.</p>`;
  }
}

// Bottom nav
document.getElementById("btnDaftarPinjam").addEventListener("click", async () => {
  if (!modal.classList.contains("hidden")) {
    tutupModalPeminjaman();
    return;
  }
  await loadPeminjamanModal();
  modal.classList.remove("hidden");
  daftarIcon.classList.add("active");
});

function tutupModalPeminjaman() {
  modal.classList.add("hidden");
  daftarIcon.classList.remove("active");
}

document.addEventListener("click", (e) => {
  if (!modal.classList.contains("hidden") && !e.target.closest("#modalPeminjaman") && !e.target.closest("#btnDaftarPinjam")) {
    tutupModalPeminjaman();
  }
});

async function kembalikan(id) {
  if (!confirm("Yakin ingin mengembalikan alat ini?")) return;

  try {
    const res = await fetch("php/kembalikan.php", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify({ id })
    });
    const result = await res.text();
    alert(result);

    await loadAlat();
    await loadPeminjamanModal();
  } catch (err) {
    console.error(err);
    alert("Terjadi kesalahan saat mengembalikan alat.");
  }
}

// ==================== INITIAL ====================
loadAlat();
loadPeminjamanModal();
</script>


</body>
</html>
