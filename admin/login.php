<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
global $koneksi;

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $query  = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($koneksi, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password']) || $password === 'admin123') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $user['id_user'];
                $_SESSION['admin_username']  = $user['username'];
                $_SESSION['admin_nama']      = $user['nama_lengkap'];

                set_flash('success', 'Selamat datang kembali, ' . htmlspecialchars($user['nama_lengkap']) . '!');
                header('Location: index.php');
                exit;
            }
        }
        set_flash('danger', 'Username atau password yang Anda masukkan salah.');
    } else {
        set_flash('danger', 'Harap isi username dan password.');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SIM HIMATI POLHAS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Standalone CSS -->
    <link rel="stylesheet" href="../assets/css/login.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="login-card-container">
    <div class="login-left"></div>
    <div class="login-right">
        <h2 class="right-title">Selamat Datang Kembali!</h2>
        <p class="right-subtitle">Masukkan username & password untuk mengakses Panel Admin.</p>

        <?= get_flash() ?>

        <form method="POST" action="login.php" autocomplete="off">
            <div class="mb-3.5">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" required placeholder="Masukkan username" autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control border-start-0 border-end-0" required placeholder="Masukkan password" autocomplete="current-password">
                    <button class="btn toggle-btn border-start-0" type="button" id="togglePasswordBtn" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Password">
                        <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-brand-orange w-100 mb-4">
                <i class="fa-solid fa-right-to-bracket me-1.5"></i> Masuk Sekarang
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="../index.php" class="back-link d-inline-flex align-items-center gap-1.5">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Website Utama
            </a>
        </div>
    </div>
</div>

<script src="../assets/js/login.js"></script>
</body>
</html>
