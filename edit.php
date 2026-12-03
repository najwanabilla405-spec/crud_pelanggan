
<?php
require_once 'config/auth.php';
include 'config/koneksi.php';

$id = $_GET['id'] ?? '';

if ($id == '' || !ctype_digit($id)) {
    die("ID pelanggan tidak valid!");
}

$query = mysqli_prepare(
    $koneksi,
    "SELECT * FROM pelanggan WHERE id_pelanggan = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pelanggan tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Edit Data Pelanggan</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden" name="id"
                    value="<?= htmlspecialchars($data['id_pelanggan']); ?>">

                <div class="mb-3">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nama_pelanggan']); ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat"
                        class="form-control" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Nomor Telepon</label>
                    <input type="text" name="telepon"
                        class="form-control"
                        value="<?= htmlspecialchars($data['telepon']); ?>"
                        required>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
