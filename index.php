<?php
require_once "database.php";
session_start();

// Cek jika sudah login
if (isset($_SESSION['username'])) {
    // Redirect ke halaman berdasarkan role
    if ($_SESSION['user_role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: web.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debug: tampilkan bahwa form sudah submit
    echo "Form submitted<br>";

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Debug: tampilkan username dan password (jangan di production)
    echo "Username: $username<br>";
    echo "Password: $password<br>";

    // Cari user di tabel mahasiswa
    $sql = $conn->prepare("SELECT id, username, password, role FROM mahasiswa WHERE username = ?");
    if ($sql === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $sql->bind_param('s', $username);
    $sql->execute();
    $result = $sql->get_result();

    echo "Number of rows: " . $result->num_rows . "<br>";

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        echo "User ID: " . $user['id'] . "<br>";
        echo "Username: " . $user['username'] . "<br>";
        echo "Password hash: " . $user['password'] . "<br>";
        echo "Role: " . $user['role'] . "<br>";

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            echo "Password verified!<br>";
            // Set session untuk semua user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            
            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: web.php");
            }
            exit();
        } else {
            $error = "Password salah!";
            echo "Password verification failed!<br>";
        }
    } else {
        $error = "Username tidak ditemukan!";
        echo "Username not found!<br>";
    }
    $sql->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - sya Coffe</title>
    <link rel="stylesheet" href="inde.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>

    <i class="fas fa-coffee coffee-icon"></i>
    <i class="fas fa-mug-hot coffee-icon"></i>
    <i class="fas fa-coffee-bean coffee-icon"></i>
    <i class="fas fa-mug-saucer coffee-icon"></i>

    <section>
        <div class="form-box">
            <form method="post" action="login.php">
                <h2>Silahkan Login Dulu</h2>
                
                <?php if($error): ?>
                    <div style="color: red; text-align: center; margin-bottom: 15px;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="inputbox">
                    <ion-icon name="person-outline"></ion-icon>
                    <input type="text" required name="username">
                    <label>Username</label>
                </div>

                <div class="inputbox">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" required name="password">
                    <label>Password</label>
                </div>

                <button type="submit" name="login">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i> Login
                </button>
                <div class="register">
                    <p>Belum punya akun? <a href="regsiter.php">Register di sini</a></p>
                    <p style="margin-top: 10px;">
                        <a href="index.php" style="font-size: 0.9em;">
                            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </section>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>