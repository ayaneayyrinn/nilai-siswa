<?php
// Memanggil file fungsi (sekaligus memulai session)
require_once 'fungsi.php';

// Hanya menerima permintaan lewat method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Jika bukan POST, kembali ke halaman utama
    header('Location: index.php');
    // Hentikan program
    exit;
}

// Ambil jenis aksi yang diminta (tambah / hapus / reset)
$aksi = $_POST['aksi'] ?? '';

// Jika aksinya menambah data siswa
if ($aksi === 'tambah') {
    // Ambil nama dan hilangkan spasi berlebih
    $nama = trim($_POST['nama'] ?? '');
    // Ambil nilai matematika
    $mat = $_POST['matematika'] ?? '';
    // Ambil nilai bahasa
    $bhs = $_POST['bahasa'] ?? '';
    // Ambil nilai IPA
    $ipa = $_POST['ipa'] ?? '';

    // Validasi: nama harus diisi dan semua nilai berupa angka 0-100
    $valid = $nama !== '';
    // Periksa tiga nilai sekaligus dengan perulangan
    foreach ([$mat, $bhs, $ipa] as $n) {
        // Nilai harus numerik dan berada di antara 0 sampai 100
        if (!is_numeric($n) || $n < 0 || $n > 100) { $valid = false; }
    }

    // Jika data valid
    if ($valid) {
        // Simpan siswa baru di akhir array session
        $_SESSION['siswa'][] = [
            'nama' => $nama,          // Nama siswa
            'matematika' => (float)$mat + 0, // Nilai matematika
            'bahasa' => (float)$bhs + 0,     // Nilai bahasa
            'ipa' => (float)$ipa + 0,        // Nilai IPA
        ];
        // Simpan pesan sukses
        $_SESSION['pesan'] = ['ok', 'Data ' . $nama . ' berhasil ditambahkan.'];
    } else {
        // Simpan pesan error yang jelas
        $_SESSION['pesan'] = ['err', 'Data belum lengkap. Isi nama dan nilai 0 sampai 100.'];
    }
}

// Jika aksinya menghapus satu siswa
if ($aksi === 'hapus') {
    // Ambil nomor indeks siswa yang akan dihapus
    $i = (int)($_POST['index'] ?? -1);
    // Pastikan indeks ada di dalam data
    if (isset($_SESSION['siswa'][$i])) {
        // Hapus siswa dari array
        unset($_SESSION['siswa'][$i]);
        // Susun ulang indeks agar berurutan kembali
        $_SESSION['siswa'] = array_values($_SESSION['siswa']);
        // Simpan pesan sukses
        $_SESSION['pesan'] = ['ok', 'Data siswa dihapus.'];
    }
}



// Kembali ke halaman utama setelah selesai
header('Location: index.php');
// Hentikan program
exit;