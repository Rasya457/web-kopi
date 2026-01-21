<?php
require_once "database.php";
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input
    if (empty($_POST["username"]) || empty($_POST["password"])) {
        $error = "Username dan password harus diisi!";
    } else {
        $username = mysqli_real_escape_string($conn, $_POST["username"]);
        $password = $_POST["password"];
        
        // Query yang benar dengan prepared statement untuk keamanan
        $sql = "SELECT * FROM mahasiswa WHERE username = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                
                // Verifikasi password (asumsi password di database sudah di-hash)
                if (password_verify($password, $row['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['user_role'] = $row['role'];
                    
                    // Redirect berdasarkan role
                    if ($row["role"] == "admin") {
                        header("Location: admin/dashboard.php");
                        exit();
                    } elseif ($row["role"] == "user") {
                        header("Location: web.php");
                        exit();
                    }
                } else {
                    $error = "Username atau password salah!";
                }
            } else {
                $error = "Username atau password salah!";
            }
            
            $stmt->close();
        } else {
            $error = "Terjadi kesalahan pada sistem. Coba lagi nanti.";
        }
    }
}
?>

