
<?php
require_once 'config/auth.php';
include 'config/koneksi.php';

// Menghitung total pelanggan
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan");
$total_data = mysqli_fetch_assoc($total_query);
$total_pelanggan = $total_data['total'];

// Fitur pencarian
$keyword = trim($_GET['cari'] ?? '');

if ($keyword != '') {
    $query = mysqli_prepare(
        $koneksi,
        "SELECT * FROM pelanggan WHERE nama_pelanggan LIKE ? ORDER BY id_pelanggan DESC"
    );

    $cari = "%" . $keyword . "%";
    mysqli_stmt_bind_param($query, "s", $cari);
    mysqli_stmt_execute($query);
    $result = mysqli_stmt_get_result($query);
} else {
    $result = mysqli_query(
        $koneksi,
        "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC"
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #172554;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .dashboard-title {
            color: #172554;
            font-weight: bold;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .total-card {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
        }

        .table thead th {
            background-color: #172554;
            color: white;
            padding: 14px;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }

        .search-box {
            max-width: 350px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Admin Pelanggan
        </a>

        <a href="logout.php" class="btn btn-danger btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

    <!-- Judul -->
    <div class="mb-4">
        <h2 class="dashboard-title">Dashboard</h2>
        <p class="text-secondary">
            Selamat datang di Sistem Manajemen Data Pelanggan.
        </p>
    </div>

    <!-- Total Pelanggan -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card total-card shadow p-4">
                <h6>Total Pelanggan</h6>
                <h2 class="fw-bold">
                    <?= $total_pelanggan; ?>
                </h2>
                <small>Jumlah seluruh data pelanggan</small>
            </div>
        </div>
    </div>

    <!-- Tabel Pelanggan -->
    <div class="card shadow">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <h5 class="fw-bold mb-0">
                    Data Pelanggan
                </h5>

                <a href="tambah.php" class="btn btn-primary">
                    + Tambah Pelanggan
                </a>

            </div>

            <!-- Pencarian -->
            <form method="GET" action="index.php" class="mb-4">
                <div class="input-group search-box">
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama pelanggan..."
                        value="<?= htmlspecialchars($keyword); ?>"
                    >

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <?php if ($keyword != '') { ?>
                        <a href="index.php" class="btn btn-secondary">
                            Reset
                        </a>
                    <?php } ?>
                </div>
            </form>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($data = mysqli_fetch_assoc($result)) {
                        ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($data['id_pelanggan']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_pelanggan']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['alamat']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['telepon']); ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= $data['id_pelanggan']; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="hapus.php?id=<?= $data['id_pelanggan']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                        <?php
                            }
                        } else {
                        ?>

                        <tr>
                            <td colspan="6" class="text-center text-secondary">
                                <?php
                                if ($keyword != '') {
                                    echo "Data pelanggan tidak ditemukan.";
                                } else {
                                    echo "Belum ada data pelanggan.";
                                }
                                ?>
                            </td>
                        </tr>

                        <?php } ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <p class="text-center text-secondary mt-4">
        &copy; 2026 Sistem Manajemen Data Pelanggan
    </p>

</div>

</body>
</html>
