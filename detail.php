<?php
// Memanggil fungsi-fungsi perhitungan
require_once 'fungsi.php';

// Ambil indeks siswa dari URL (detail.php?index=0)
$index = (int)($_GET['index'] ?? -1);
// Ambil semua data siswa
$siswa = ambilSiswa();

// Jika siswa dengan indeks tersebut tidak ada
if (!isset($siswa[$index])) {
    // Kembali ke halaman utama
    header('Location: index.php');
    // Hentikan program
    exit;
}

// Ambil data siswa yang dipilih
$s = $siswa[$index];
// Hitung rata-rata siswa
$rata = hitungRataRata($s);
// Judul halaman untuk header.php
$judul = 'Detail Nilai ' . $s['nama'];

// Memuat bagian atas halaman
include 'header.php';
?>

<section class="kartu detail"> <!-- Kartu detail siswa -->
  <h2>Detail Nilai Siswa</h2> <!-- Judul halaman detail -->
  <p class="sapaan"><?= e($s['nama']) ?></p> <!-- Nama siswa -->

  <div class="gulung"> <!-- Agar tabel bisa digeser di HP -->
    <table> <!-- Tabel detail -->
      <thead>
        <tr>
          <th>Nama</th> <!-- Kolom nama -->
          <th>Matematika</th> <!-- Kolom nilai -->
          <th>Bahasa</th> <!-- Kolom nilai -->
          <th>IPA</th> <!-- Kolom nilai -->
          <th>Total</th> <!-- Kolom total -->
          <th>Rata-rata</th> <!-- Kolom rata-rata -->
          <th>Keterangan</th> <!-- Kolom status -->
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="nama"><?= e($s['nama']) ?></td> <!-- Nama -->
          <td><?= $s['matematika'] ?></td> <!-- Nilai matematika -->
          <td><?= $s['bahasa'] ?></td> <!-- Nilai bahasa -->
          <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
          <td><?= hitungTotal($s) ?></td> <!-- Nilai total -->
          <td><?= $rata ?></td> <!-- Rata-rata -->
          <td><span class="lencana <?= kelasStatus($rata) ?>"><?= keterangan($rata) ?></span></td> <!-- Status -->
        </tr>
      </tbody>
    </table>
  </div>

  <div class="statistik kecil"> <!-- Ringkasan nilai siswa ini -->
    <div class="stat peach"> <!-- Kartu nilai tertinggi siswa -->
      <span class="stat-label">Nilai tertinggi</span> <!-- Label -->
      <strong><?= nilaiTertinggi($s) ?></strong> <!-- Angka tertinggi -->
    </div>
    <div class="stat sky"> <!-- Kartu nilai terendah siswa -->
      <span class="stat-label">Nilai terendah</span> <!-- Label -->
      <strong><?= nilaiTerendah($s) ?></strong> <!-- Angka terendah -->
    </div>
  </div>

  <a href="index.php" class="tombol tombol-kembali">Kembali ke daftar</a> <!-- Tombol kembali -->
</section>

<?php include 'footer.php'; // Memuat bagian bawah halaman ?>