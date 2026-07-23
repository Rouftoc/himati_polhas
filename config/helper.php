<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function base_url($path = '') {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

    $root = rtrim($protocol . "://" . $host . $script_dir, '/');

    $root = preg_replace('/\/admin.*|\/config.*$/', '', $root);
    return rtrim($root, '/') . '/' . ltrim($path, '/');
}

function sanitize($data) {
    global $koneksi;
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    $data = trim((string)$data);
    $data = htmlspecialchars_decode($data, ENT_QUOTES);
    if ($koneksi) {
        return mysqli_real_escape_string($koneksi, $data);
    }
    return addslashes($data);
}

function upload_image($file_input, $folder = 'berita') {
    if (!isset($_FILES[$file_input])) {
        return null;
    }

    $error_code = $_FILES[$file_input]['error'];
    if ($error_code === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error_code !== UPLOAD_ERR_OK) {
        if ($error_code === UPLOAD_ERR_INI_SIZE || $error_code === UPLOAD_ERR_FORM_SIZE) {
            set_flash('danger', 'Ukuran file gambar melebihi batas upload server (upload_max_filesize)!');
        } else {
            set_flash('danger', 'Gagal mengunggah file gambar (Kode Error: ' . $error_code . ').');
        }
        return false;
    }

    $file = $_FILES[$file_input];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    
    if (!in_array($ext, $allowed_exts)) {
        set_flash('danger', 'Format file tidak didukung! Harap upload file gambar JPG, PNG, atau WEBP.');
        return false;
    }

    if ($file['size'] > 10 * 1024 * 1024) { 
        set_flash('danger', 'Ukuran file terlalu besar! Maksimal 10MB.');
        return false;
    }

    $filename = time() . '_' . uniqid() . '.' . $ext;
    
    $target_dir = __DIR__ . '/../uploads/' . $folder . '/';
    if (!file_exists($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return 'uploads/' . $folder . '/' . $filename;
    }

    set_flash('danger', 'Gagal mengunggah gambar ke server. Pastikan folder uploads memiliki izin tulis.');
    return false;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $icon = $flash['type'] === 'danger' ? 'error' : ($flash['type'] === 'success' ? 'success' : 'warning');
        $title = $flash['type'] === 'danger' ? 'Gagal!' : ($flash['type'] === 'success' ? 'Berhasil!' : 'Perhatian!');
        $msg = addslashes(htmlspecialchars_decode($flash['message'], ENT_QUOTES));
        
        return "<script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: '{$icon}',
                        title: '{$title}',
                        text: '{$msg}',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0'
                        }
                    });
                }
            });
        </script>";
    }
    return '';
}

function check_admin_login() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        set_flash('danger', 'Silakan login terlebih dahulu untuk mengakses Panel Admin.');
        header('Location: login.php');
        exit;
    }
}

function get_total_suara_evoting() {
    global $koneksi;
    if (!$koneksi) return 0;
    $res = @mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM suara_evoting");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        return (int)$row['total'];
    }
    return 0;
}

function has_voted_nim($nim) {
    global $koneksi;
    if (!$koneksi || empty($nim)) return false;
    $nim = sanitize($nim);
    $res = @mysqli_query($koneksi, "SELECT id_suara FROM suara_evoting WHERE nim = '$nim' LIMIT 1");
    return ($res && mysqli_num_rows($res) > 0);
}

function get_paslon_vote_count($id_paslon) {
    global $koneksi;
    if (!$koneksi) return 0;
    $id_paslon = (int)$id_paslon;
    $res = @mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM suara_evoting WHERE id_paslon = $id_paslon");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        return (int)$row['total'];
    }
    return 0;
}
?>
