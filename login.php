```php
<?php
session_start();
include 'config/koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = mysqli_prepare(
        $koneksi,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;

    } else {
        $error = "Username atau password salah!";
    }

    mysqli_stmt_close($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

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

        .login-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .login-header {
            background-color: #172554;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .login-header h3 {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .login-body {
            padding: 35px;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-login {
            background-color: #2563eb;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            border: none;
        }

        .btn-login:hover {
            background-color: #1d4ed8;
            color: white;
        }

        .login-footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5 col-lg-4">

            <div class="card login-card shadow-lg">

                <!-- Header -->
                <div class="login-header">

                    <h3>Admin Panel</h3>

                    <p class="mb-0">
                        Manajemen Data Pelanggan
                    </p>

                </div>

                <!-- Form Login -->
                <div class="login-body">

                    <h4 class="text-center fw-bold mb-2">
                        Selamat Datang!
                    </h4>

                    <p class="text-center text-secondary mb-4">
                        Silakan login untuk melanjutkan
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
                                placeholder="Masukkan username"
                                autocomplete="username"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-login w-100">

                            Login

                        </button>

                    </form>

                    <!-- Link Registrasi -->
                    <p class="text-center mt-3 mb-0">
                        Belum punya akun?
                        <a href="register.php" class="text-primary fw-semibold">
                            Daftar sekarang
                        </a>
                    </p>

                    <div class="login-footer">

                        &copy; 2026 Sistem Manajemen Data Pelanggan

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
```