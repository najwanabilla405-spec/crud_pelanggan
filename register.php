
<?php
ob_start();
session_start();
include 'config/koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($username == '' || $password == '' || $konfirmasi == '') {
        $error = "Semua kolom wajib diisi!";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter!";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sama!";
    } else {

        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id FROM users WHERE username = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $error = "Username sudah digunakan!";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_prepare(
                $koneksi,
                "INSERT INTO users (username, password) VALUES (?, ?)"
            );

            mysqli_stmt_bind_param(
                $query,
                "ss",
                $username,
                $password_hash
            );

            if (mysqli_stmt_execute($query)) {

                session_regenerate_id(true);

                $_SESSION['login'] = true;
                $_SESSION['username'] = $username;

                header("Location: index.php");
                exit;

            } else {
                $error = "Gagal membuat akun!";
            }

            mysqli_stmt_close($query);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #172554, #2563eb);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .register-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .register-header {
            background-color: #172554;
            color: white;
            text-align: center;
            padding: 25px;
        }

        .register-header h3 {
            font-weight: bold;
        }

        .register-body {
            padding: 30px;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-register {
            background-color: #2563eb;
            color: white;
            padding: 12px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
        }

        .btn-register:hover {
            background-color: #1d4ed8;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="card register-card shadow-lg">

                <div class="register-header">
                    <h3>Admin Panel</h3>
                    <p class="mb-0">Buat Akun Administrator</p>
                </div>

                <div class="register-body">

                    <h4 class="text-center fw-bold mb-2">
                        Daftar Akun
                    </h4>

                    <p class="text-center text-secondary mb-4">
                        Silakan isi data akun baru
                    </p>

                    <?php if ($error != "") { ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Buat username"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                name="konfirmasi_password"
                                class="form-control"
                                placeholder="Ulangi password"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-register w-100">
                            Daftar
                        </button>

                    </form>

                    <p class="text-center mt-3 mb-0">
                        Sudah punya akun?
                        <a href="login.php">Login</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
