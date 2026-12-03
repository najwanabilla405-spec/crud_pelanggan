
<?php

require_once 'config/auth.php';
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');

    if ($nama == '' || $alamat == '' || $telepon == '') {
        die("Semua kolom wajib diisi!");
    }

    $query = mysqli_prepare(
        $koneksi,
        "INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $query,
        "sss",
        $nama,
        $alamat,
        $telepon
    );

    if (mysqli_stmt_execute($query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($query);

} else {
    header("Location: tambah.php");
    exit;
}

?>
