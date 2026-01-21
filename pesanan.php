<?php
session_start();
require_once "database.php";

if (file_exists(__DIR__ . '/payment.php')) {
    require_once 'payment.php';
}

// Cek login
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION["username"];

// Inisialisasi
$snapToken = '';
$snap_order_id = ''; 
$edit_data = null;   
$harga_kopi = array(
    'Espresso' => 15000,
    'Cappuccino' => 20000,
    'Latte' => 22000,
    'Americano' => 17000,
    'Mocha' => 25000,
    'Macchiato' => 23000,
    'Flat White' => 21000,
    'Cold Brew' => 18000,
);

// Handle Edit request (opsional)
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM orderan WHERE id = $edit_id AND nama = '".mysqli_real_escape_string($conn, $username)."'");
    if ($res && mysqli_num_rows($res) > 0) {
        $edit_data = mysqli_fetch_assoc($res);
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM orderan WHERE id = $del_id AND nama = '".mysqli_real_escape_string($conn, $username)."'");
    header("Location: pesanan.php");
    exit();
}

// Handle Update (dari form edit)
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $harga = isset($harga_kopi[$pesan]) ? (int)$harga_kopi[$pesan] : (int)$_POST['harga'];
    mysqli_query($conn, "UPDATE orderan SET nama='$nama', pesan='$pesan', harga='$harga', catatan='$catatan' WHERE id=$id AND nama='".mysqli_real_escape_string($conn, $username)."'");
    header("Location: pesanan.php");
    exit();
}

// Handle Bayar (generate snap token)
if (isset($_POST['bayar'])) {
    
    if (!class_exists('\Midtrans\Snap')) {
       
        if (file_exists(__DIR__ . '/payment.php')) {
            require_once 'payment.php';
        }
    }

    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $result = mysqli_query($conn, "SELECT * FROM orderan WHERE id='$order_id' AND nama='".mysqli_real_escape_string($conn, $username)."'");
    $pesanan = $result ? mysqli_fetch_assoc($result) : null;

    if ($pesanan) {
        $harga = (int)$pesanan['harga'];
        if ($harga <= 0) {
            echo "<script>alert('Harga tidak valid!'); window.location.href='pesanan.php';</script>";
            exit();
        }

        $transaction_details = [
            'order_id' => 'COFFEE-' . $pesanan['id'] . '-' . time(),
            'gross_amount' => $harga,
        ];

        $item_details = [[
            'id' => $pesanan['id'],
            'price' => $harga,
            'quantity' => 1,
            'name' => $pesanan['pesan'],
        ]];

        $customer_details = [
            'first_name' => $username,
            'email' => "erick@gmail.com",
            'phone' => "081232378185",
        ];

        $transaction_data = [
            'transaction_details' => $transaction_details,
            'customer_details' => $customer_details,
            'item_details' => $item_details,
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction_data);

            $safe_token = mysqli_real_escape_string($conn, $snapToken);
            mysqli_query($conn, "UPDATE orderan SET snap_token='$safe_token', status_pembayaran='pending' WHERE id='$order_id'");

            $snap_order_id = $order_id; 

        } catch (Exception $e) {
            // jangan tampilkan raw exception ke user, cukup alert
            $msg = addslashes($e->getMessage());
            echo "<script>alert('Gagal memproses pembayaran: {$msg}');</script>";
        }
    } else {
        echo "<script>alert('Pesanan tidak ditemukan');</script>";
    }
}

// Ambil daftar pesanan user (selalu ambil untuk tampilan)
$result = mysqli_query($conn, "SELECT * FROM orderan WHERE nama = '".mysqli_real_escape_string($conn, $username)."' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Sya Coffee</title>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="pesanan.css">

    <?php

    $midtrans_client_key = '';
    if (class_exists('\Midtrans\Config') && !empty(\Midtrans\Config::$clientKey)) {
        $midtrans_client_key = \Midtrans\Config::$clientKey;
    } elseif (defined('MIDTRANS_CLIENT_KEY')) {
        $midtrans_client_key = MIDTRANS_CLIENT_KEY;
    }
  
    if (empty($midtrans_client_key)) {
        $midtrans_client_key = 'Mid-client-Fm-rDqV7IJJzk3uR';
    }
    ?>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo htmlspecialchars($midtrans_client_key); ?>"></script>

    <style>
    
    </style>
</head>
<body>
    
    <nav>
        <div class="logo">
            <i class="fas fa-mug-hot"></i>
            <span>Sya Coffee</span>
        </div>
        <div class="nav-links">
            <a href="web.php"><i class="fas fa-home"></i> Beranda</a>
            <a href="#"><i class="fas fa-user"></i> <?php echo htmlspecialchars($username); ?></a>
            <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header" data-aos="fade-down">
            <h1><i class="fas fa-clipboard-list"></i> Pesanan Saya</h1>
            <p>Kelola pesanan kopi Anda</p>
        </div>

        <?php if ($edit_data): ?>
     
        <div class="edit-form" data-aos="fade-up">
            <h2><i class="fas fa-edit"></i> Edit Pesanan</h2>
            <form method="POST" action="pesanan.php">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <div class="form-group">
                    <label for="nama">Nama Pemesan</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($edit_data['nama']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="pesan">Jenis Kopi</label>
                    <select id="pesan" name="pesan" required onchange="updateHarga(this.value)">
                        <option value="">Pilih Jenis Kopi</option>
                        <?php foreach ($harga_kopi as $kopi => $harga): ?>
                            <option value="<?php echo $kopi; ?>" <?php echo ($edit_data['pesan'] == $kopi) ? 'selected' : ''; ?>>
                                <?php echo $kopi; ?> - Rp <?php echo number_format($harga); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="<?php echo $edit_data['harga']; ?>" required readonly>
                </div>
                <div class="form-group">
                    <label for="catatan">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3"><?php echo htmlspecialchars($edit_data['catatan']); ?></textarea>
                </div>
                <button type="submit" name="update" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Pesanan
                </button>
                <a href="pesanan.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </form>
        </div>
        <?php endif; ?>

        <!-- Table Pesanan -->
        <div class="table-container" data-aos="fade-up" data-aos-delay="100">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenis Kopi</th>
                            <th>Harga</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                            $status = isset($row['status_pembayaran']) ? $row['status_pembayaran'] : 'pending';
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['pesan']); ?></strong></td>
                            <td>Rp <?php echo number_format($row['harga']); ?></td>
                            <td><?php echo htmlspecialchars($row['catatan']); ?></td>
                            <td>
                                <span class="status <?php echo $status == 'paid' ? 'status-paid' : 'status-pending'; ?>">
                                    <?php 
                                    if ($status == 'paid') {
                                        echo '<i class="fas fa-check-circle"></i> Lunas';
                                    } else {
                                        echo '<i class="fas fa-clock"></i> Belum Bayar';
                                    }
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($status == 'pending'): ?>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="bayar" class="btn-bayar">
                                                <i class="fas fa-credit-card"></i> Bayar
                                            </button>
                                        </form>
                                        <a href="pesanan.php?edit=<?php echo $row['id']; ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    <?php endif; ?>
                                    <a href="pesanan.php?delete=<?php echo $row['id']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-orders">
                    <i class="fas fa-coffee"></i>
                    <h3>Belum ada pesanan</h3>
                    <p>Silahkan pesan kopi favorit Anda terlebih dahulu</p>
                    <a href="web.php#menu" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>


    <script>
        // Initialize AOS
        AOS.init({ duration: 1000, once: true });

        // Update harga berdasarkan jenis kopi
        function updateHarga(jenisKopi) {
            const hargaKopi = {
                'Espresso': 15000,
                'Cappuccino': 20000,
                'Latte': 22000,
                'Americano': 17000,
                'Mocha': 25000,
                'Macchiato': 23000,
                'Flat White': 21000,
                'Cold Brew': 18000,
            };
            
            if (hargaKopi[jenisKopi]) {
                const el = document.getElementById('harga');
                if (el) el.value = hargaKopi[jenisKopi];
            }
        }
    </script>

    <!-- Hanya panggil snap.pay jika $snapToken berhasil dibuat -->
    <?php if (!empty($snapToken)): ?>
    <script>
        // Pastikan snap object ada
        if (typeof snap !== 'undefined') {
            snap.pay('<?php echo $snapToken; ?>', {
                onSuccess: function(result){
                    window.location.href = 'payment_success.php?order_id=<?php echo urlencode($snap_order_id); ?>';
                },
                onPending: function(result){
                    window.location.href = 'payment_pending.php?order_id=<?php echo urlencode($snap_order_id); ?>';
                },
                onError: function(result){
                    window.location.href = 'payment_error.php?order_id=<?php echo urlencode($snap_order_id); ?>';
                }
            });
        } else {
            alert('Midtrans Snap JS tidak ter-load. Periksa client key dan koneksi.');
        }
    </script>
    <?php endif; ?>
</body>
</html>
