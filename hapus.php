
<?php

require_once 'config/auth.php';
include 'config/koneksi.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    if ($id == '' || !ctype_digit($id)) {
        die("ID pelanggan tidak valid!");
    }

    $query = mysqli_prepare(
        $koneksi,
        "DELETE FROM pelanggan WHERE id_pelanggan = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);

    if (mysqli_stmt_execute($query)) {
        mysqli_stmt_close($query);
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($query);

} else {
    header("Location: index.php");
    exit;
}

?>
