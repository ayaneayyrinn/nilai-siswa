<?php
// Memulai session agar data siswa tersimpan selama browser terbuka (tanpa database)
session_start();

// Konstanta batas kelulusan: nilai rata-rata minimal 70 dinyatakan lulus
const BATAS_LULUS = 70;

// Jika belum ada data di session (kunjungan pertama)
if (!isset($_SESSION['siswa'])) {
    // Isi session dengan data awal
    $_SESSION['siswa'] = [];
}

// Fungsi untuk mengambil seluruh data siswa dari session
function ambilSiswa() {
    // Mengembalikan array siswa yang tersimpan
    return $_SESSION['siswa'];
}

// Fungsi menghitung nilai total satu siswa
function hitungTotal($s) {
    // Total = Matematika + Bahasa + IPA
    return $s['matematika'] + $s['bahasa'] + $s['ipa'];
}

// Fungsi menghitung rata-rata satu siswa
function hitungRataRata($s) {
    // Rata-rata = total dibagi 3 mapel, dibulatkan 2 desimal
    return round(hitungTotal($s) / 3, 2);
}

// Fungsi menentukan nilai tertinggi dari satu siswa
function nilaiTertinggi($s) {
    // max() mengambil nilai terbesar dari ketiga mapel
    return max($s['matematika'], $s['bahasa'], $s['ipa']);
}

// Fungsi menentukan nilai terendah dari satu siswa
function nilaiTerendah($s) {
    // min() mengambil nilai terkecil dari ketiga mapel
    return min($s['matematika'], $s['bahasa'], $s['ipa']);
}

// Fungsi menentukan keterangan kelulusan
function keterangan($rata) {
    // Jika rata-rata >= 70 maka "Lulus", selain itu "Tidak Lulus"
    return $rata >= BATAS_LULUS ? 'Lulus' : 'Tidak Lulus';
}

// Fungsi memberi nama kelas CSS sesuai keterangan (untuk warna label)
function kelasStatus($rata) {
    // Lulus memakai kelas "lulus", yang lain memakai "gagal"
    return $rata >= BATAS_LULUS ? 'lulus' : 'gagal';
}

// Fungsi mencari siswa dengan rata-rata tertinggi/terendah di seluruh kelas
function cariEkstrem($daftar, $tipe) {
    // Jika daftar kosong, tidak ada yang dicari
    if (count($daftar) === 0) { return null; }
    // Anggap siswa pertama sebagai pemenang sementara
    $hasil = $daftar[0];
    // Periksa setiap siswa satu per satu
    foreach ($daftar as $s) {
        // Jika mencari tertinggi dan rata-rata siswa ini lebih besar
        if ($tipe === 'tertinggi' && hitungRataRata($s) > hitungRataRata($hasil)) { $hasil = $s; }
        // Jika mencari terendah dan rata-rata siswa ini lebih kecil
        if ($tipe === 'terendah' && hitungRataRata($s) < hitungRataRata($hasil)) { $hasil = $s; }
    }
    // Mengembalikan data siswa yang ditemukan
    return $hasil;
}

// Fungsi menghitung jumlah siswa yang lulus
function hitungLulus($daftar) {
    // Penghitung awal = 0
    $jumlah = 0;
    // Telusuri semua siswa
    foreach ($daftar as $s) {
        // Tambah 1 bila rata-ratanya mencapai batas lulus
        if (hitungRataRata($s) >= BATAS_LULUS) { $jumlah++; }
    }
    // Mengembalikan jumlah siswa lulus
    return $jumlah;
}

// Fungsi singkat untuk mengamankan teks sebelum ditampilkan di HTML
function e($teks) {
    // htmlspecialchars mencegah kode berbahaya (XSS)
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}