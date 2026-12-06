<?php
// Memanggil fungsi-fungsi perhitungan
require_once 'fungsi.php';

// Judul halaman untuk header.php
$judul = 'Aplikasi Pengolahan Nilai Ujian';
// Ambil semua data siswa
$siswa = ambilSiswa();
// Cari siswa dengan rata-rata tertinggi
$atas = cariEkstrem($siswa, 'tertinggi');
// Cari siswa dengan rata-rata terendah
$bawah = cariEkstrem($siswa, 'terendah');
// Hitung jumlah siswa yang lulus
$jmlLulus = hitungLulus($siswa);
// Ambil pesan notifikasi (jika ada) lalu hapus dari session
$pesan = $_SESSION['pesan'] ?? null;
// Pesan hanya tampil satu kali
unset($_SESSION['pesan']);

// Memuat bagian atas halaman
include 'header.php';
?>

<?php if ($pesan): ?> <!-- Jika ada pesan notifikasi -->
  <div class="notif <?= $pesan[0] === 'ok' ? 'notif-ok' : 'notif-err' ?>" role="status"><?= e($pesan[1]) ?></div> <!-- Tampilkan pesan -->
<?php endif; ?>

<section class="kartu form-kartu"> <!-- Kartu form input -->
  <h2>Tambah Nilai Siswa</h2> <!-- Judul form -->
  <form action="proses.php" method="post" class="form"> <!-- Form dikirim ke proses.php -->
    <input type="hidden" name="aksi" value="tambah"> <!-- Penanda aksi tambah -->
    <label for="nama">Nama siswa</label> <!-- Label nama -->
    <input type="text" id="nama" name="nama" placeholder="Contoh: Leon" required> <!-- Input nama -->
    <div class="baris-3"> <!-- Tiga kolom nilai -->
      <div> <!-- Kolom Matematika -->
        <label for="mat">Nilai Matematika</label> <!-- Label -->
        <input type="number" id="mat" name="matematika" min="0" max="100" step="any" required> <!-- Input -->
      </div>
      <div> <!-- Kolom Bahasa -->
        <label for="bhs">Nilai Bahasa</label> <!-- Label -->
        <input type="number" id="bhs" name="bahasa" min="0" max="100" step="any" required> <!-- Input -->
      </div>
      <div> <!-- Kolom IPA -->
        <label for="ipa">Nilai IPA</label> <!-- Label -->
        <input type="number" id="ipa" name="ipa" min="0" max="100" step="any" required> <!-- Input -->
      </div>
    </div>
    <button type="submit" class="tombol">Tambah data</button> <!-- Tombol kirim -->
  </form>
</section>

<?php if ($atas): ?> <!-- Statistik hanya tampil jika ada data -->
<section class="statistik" aria-label="Ringkasan nilai"> <!-- Deretan kartu ringkasan -->
  <div class="stat peach"> <!-- Kartu nilai tertinggi -->
    <span class="stat-label">Nilai tertinggi</span> <!-- Label -->
    <strong><?= hitungRataRata($atas) ?></strong> <!-- Angka rata-rata tertinggi -->
    <span class="stat-ket"><?= e($atas['nama']) ?></span> <!-- Nama pemilik nilai -->
  </div>
  <div class="stat sky"> <!-- Kartu nilai terendah -->
    <span class="stat-label">Nilai terendah</span> <!-- Label -->
    <strong><?= hitungRataRata($bawah) ?></strong> <!-- Angka rata-rata terendah -->
    <span class="stat-ket"><?= e($bawah['nama']) ?></span> <!-- Nama pemilik nilai -->
  </div>
  <div class="stat mint"> <!-- Kartu jumlah lulus -->
    <span class="stat-label">Siswa lulus</span> <!-- Label -->
    <strong><?= $jmlLulus ?> <small>dari <?= count($siswa) ?></small></strong> <!-- Jumlah lulus -->
    <span class="stat-ket">Batas lulus rata-rata <?= BATAS_LULUS ?></span> <!-- Keterangan -->
  </div>
</section>
<?php endif; ?>

<section class="kartu"> <!-- Kartu tabel -->
  <div class="judul-tabel"> <!-- Baris judul tabel + tombol reset -->
    <h2>Daftar Nilai Siswa</h2> <!-- Judul tabel -->
  </div>
  <div class="gulung"> <!-- Agar tabel bisa digeser di HP -->
    <table> <!-- Tabel nilai -->
      <thead> <!-- Kepala tabel -->
        <tr>
          <th>No</th> <!-- Kolom nomor -->
          <th>Nama</th> <!-- Kolom nama -->
          <th>Matematika</th> <!-- Kolom nilai -->
          <th>Bahasa</th> <!-- Kolom nilai -->
          <th>IPA</th> <!-- Kolom nilai -->
          <th>Total</th> <!-- Kolom total -->
          <th>Rata-rata</th> <!-- Kolom rata-rata -->
          <th>Keterangan</th> <!-- Kolom status -->
          <th>Aksi</th> <!-- Kolom detail/hapus -->
        </tr>
      </thead>
      <tbody> <!-- Isi tabel -->
      <?php if (count($siswa) === 0): ?> <!-- Jika data kosong -->
        <tr><td colspan="9" class="kosong">Belum ada data. Tambahkan siswa lewat form di atas.</td></tr> <!-- Pesan kosong -->
      <?php endif; ?>
      <?php foreach ($siswa as $i => $s): ?> <!-- Ulangi untuk tiap siswa -->
        <?php $rata = hitungRataRata($s); ?> <!-- Hitung rata-rata siswa ini -->
        <tr>
          <td><?= $i + 1 ?></td> <!-- Nomor urut -->
          <td class="nama"><?= e($s['nama']) ?></td> <!-- Nama siswa -->
          <td><?= $s['matematika'] ?></td> <!-- Nilai matematika -->
          <td><?= $s['bahasa'] ?></td> <!-- Nilai bahasa -->
          <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
          <td><?= hitungTotal($s) ?></td> <!-- Nilai total -->
          <td><?= $rata ?></td> <!-- Rata-rata -->
          <td><span class="lencana <?= kelasStatus($rata) ?>"><?= keterangan($rata) ?></span></td> <!-- Label Lulus/Tidak Lulus -->
          <td class="aksi"> <!-- Kolom aksi -->
            <a href="detail.php?index=<?= $i ?>" class="link-detail">Detail</a> <!-- Link ke halaman detail -->
            <form action="proses.php" method="post" onsubmit="return confirm('Hapus data siswa ini?')"> <!-- Form hapus + konfirmasi -->
              <input type="hidden" name="aksi" value="hapus"> <!-- Penanda aksi hapus -->
              <input type="hidden" name="index" value="<?= $i ?>"> <!-- Indeks siswa -->
              <button type="submit" class="link-hapus">Hapus</button> <!-- Tombol hapus -->
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include 'footer.php'; // Memuat bagian bawah halaman ?>