<?php
session_start();
require_once "database.php";

// Jika sudah login → redirect
if (isset($_SESSION['username'])) {
    header("Location: " . ($_SESSION['user_role'] == 'admin' ? 'admin/dashboard.php' : 'web.php'));
    exit();
}

$errors = [];

if (isset($_POST["buat"])) {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["konfirmasi_password"];
    $role = "user";

    // Validasi dasar
    if ($username === "" || strlen($username) < 3 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username minimal 3 karakter & hanya boleh huruf/angka/underscore";
    }

    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter";
    }

    if ($password !== $confirm) {
        $errors[] = "Password dan konfirmasi tidak cocok";
    }

    if (!$errors) {
        $sql = $conn->prepare("SELECT id FROM mahasiswa WHERE username=?");
        $sql->bind_param("s", $username);
        $sql->execute();
        $sql->store_result();
        if ($sql->num_rows > 0) $errors[] = "Username sudah digunakan!";
        $sql->close();
    }

    // Insert data
    if (!$errors) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Cek apakah kolom email ada
        $check = $conn->query("SHOW COLUMNS FROM mahasiswa LIKE 'email'");
        if ($check->num_rows > 0) {
            $sql = "INSERT INTO mahasiswa (username, email, password, role) VALUES (?, ?, ?, ?)";
            $sql = $conn->prepare($sql);
            $sql->bind_param("ssss", $username, $email, $hashed, $role);
        } else {
            $sql = "INSERT INTO mahasiswa (username, password, role) VALUES (?, ?, ?)";
            $sql = $conn->prepare($sql);
            $sql->bind_param("sss", $username, $hashed, $role);
        }

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $sql->insert_id;
            $_SESSION['username'] = $username;
            $_SESSION['user_role'] = $role;

            echo "<script>alert('Registrasi berhasil!'); window.location='index.php';</script>";
            exit();
        } else {
            $errors[] = "Gagal membuat akun.";
        }
    }

    if ($errors) {
        echo "<script>alert('" . implode("\\n", $errors) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sya Coffee</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="register.css">
</head>
<body>

<div class="coffee-background"></div>

<div class="register-container">
    <div class="register-box">

        <div class="register-header">
            <div class="logo">
                <i class="fas fa-mug-hot"></i> <span>Sya Coffee</span>
            </div>
            <h1>Daftar Akun Baru</h1>
            <p class="register-subtitle">Bergabunglah dengan komunitas pecinta kopi kami</p>
        </div>

        <form class="register-form" method="POST">

            <div class="form-group">
                <input type="text" name="username" placeholder=" " required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                <label>Username</label>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder=" " value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                <label>Email (opsional)</label>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder=" " required>
                <label>Password</label>
            </div>

            <div class="form-group">
                <input type="password" name="konfirmasi_password" placeholder=" " required>
                <label>Konfirmasi Password</label>
            </div>

            <div class="terms-group">
                <input type="checkbox" required>
                <label>Saya menyetujui <a href="terms.php">Syarat & Ketentuan</a></label>
            </div>

            <button type="submit" class="submit-btn" name="buat">
                <i class="fas fa-user-plus"></i> Daftar
            </button>

        </form>

        <div class="login-link">
            <p>Sudah punya akun? <a href="index.php">Login</a></p>
        </div>
    </div>
</div>

</body>
</html>
