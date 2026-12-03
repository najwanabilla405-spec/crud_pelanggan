
<?php

require_once 'config/auth.php';
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'] ?? '';
    $nama = trim($_POST['nama_pelanggan'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');

    if ($id == '' || !ctype_digit($id)) {
        die("ID pelanggan tidak valid!");
    }

    if ($nama == '' || $alamat == '' || $telepon == '') {
        die("Semua kolom wajib diisi!");
    }

    $query = mysqli_prepare(
        $koneksi,
        "UPDATE pelanggan
         SET nama_pelanggan = ?, alamat = ?, telepon = ?
         WHERE id_pelanggan = ?"
    );

    mysqli_stmt_bind_param(
        $query,
        "sssi",
        $nama,
        $alamat,
        $telepon,
        $id
    );

    if (mysqli_stmt_execute($query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($query);

} else {
    header("Location: index.php");
    exit;
}

?>
