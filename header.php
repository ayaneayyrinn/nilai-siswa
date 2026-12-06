<?php /* Bagian atas halaman: dipakai oleh index.php dan detail.php */ ?>
<!DOCTYPE html> <!-- Menandakan dokumen HTML5 -->
<html lang="id"> <!-- Bahasa halaman: Indonesia -->
<head> <!-- Bagian informasi halaman -->
  <meta charset="UTF-8"> <!-- Mendukung semua karakter -->
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsif di HP -->
  <title><?= e($judul ?? 'Aplikasi Pengolahan Nilai Ujian') ?></title> <!-- Judul tab browser -->
  <link rel="preconnect" href="https://fonts.googleapis.com"> <!-- Mempercepat muat font -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"> <!-- Font Nunito -->
  <link rel="stylesheet" href="style.css"> <!-- Menghubungkan file CSS -->
</head>
<body> <!-- Isi halaman -->
  <header class="kop"> <!-- Kop sekolah -->
    <img class="logo" src="assets/logo.png" alt="Logo sekolah"> <!-- Logo sekolah: taruh file logo.png di folder ini -->
    <h1>Aplikasi Pengolahan Nilai Ujian</h1> <!-- Judul aplikasi -->
    <p class="sekolah">SMK Negeri 1 Tengaran</p> <!-- Nama sekolah -->
    <p class="alamat">Jl. Darul'Islam Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- Alamat -->
  </header>
  <main class="wadah"> <!-- Wadah isi utama -->