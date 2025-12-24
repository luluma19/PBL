<?php
session_start();
include 'config/conn_db.php';

$token_valid = false;
$user_data = null;

// Cek token dari URL
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);

    // Ambil data user dengan token
    $result = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token'");
    $user_data = mysqli_fetch_assoc($result);

    if ($user_data) {
        // Debug: tampilkan informasi waktu
        $current_time = date('Y-m-d H:i:s');
        $expires_time = $user_data['reset_expires'];
        
        // Cek apakah token masih valid dengan perbandingan string
        if ($expires_time && strtotime($expires_time) > time()) {
            $token_valid = true;
        } else {
            // Debug info (hapus di production)
            $error = "Link reset password sudah kadaluarsa!<br>";
            $error .= "<small>Waktu sekarang: $current_time<br>";
            $error .= "Token kadaluarsa: $expires_time</small>";
        }
    } else {
        $error = "Link reset password tidak valid!";
    }
}

// Proses reset password
if (isset($_POST['update_password']) && $token_valid) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // Hash password baru
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $user_id = $user_data['id'];

        // Update password dan hapus token
        $update = mysqli_query($conn, "UPDATE users SET 
            password='$hashed_password', 
            reset_token=NULL, 
            reset_expires=NULL 
            WHERE id=$user_id");

        if ($update) {
            header("Location: login.php?reset=success");
            exit;
        } else {
            $error = "Gagal mengupdate password. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | PIKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Caveat+Brush&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        .header-bar {
            background-color: #FFDE59;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .header-bar a {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
            font-family: 'Caveat Brush', cursive;
            font-size: 1.6rem;
            font-weight: bold;
            text-shadow: 
                1px 1px 2px rgba(0, 0, 0, 0.3),
                0 0 3px rgba(0, 0, 0, 0.2);
        }

        .header-bar img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: white;
            padding: 5px;
            border: 2px solid #ffc107;
        }

        .reset-box {
            width: 400px;
            margin: 120px auto 60px auto;
            border: 1px solid #eee;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .footer-bar {
            background-color: #FFDE59;
            text-align: center;
            padding: 15px 10px;
            font-size: 0.9rem;
            font-weight: 500;
            position: fixed;
            bottom: 0;
            width: 100%;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
        }

        .footer-bar strong {
            color: #ffffff;
            font-weight: 700;
            text-shadow: 
                1px 1px 2px rgba(0, 0, 0, 0.3),
                0 0 3px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
        }

        .password-strength {
            font-size: 0.85rem;
            margin-top: 5px;
        }

        @media (max-width: 480px) {
            .reset-box {
                width: 90%;
                margin-top: 100px;
            }
            
            .footer-bar strong {
                font-size: 0.75rem;
            }
        }
    </style>
</head>

<body>

    <div class="header-bar">
        <a href="index.php">
            <img src="../logo/logo_pikk.png" alt="PIKK">
            <span>INOVASIKATAKARSA.ID</span>
        </a>
    </div>

    <div class="reset-box">
        <h5 class="text-center mb-3">RESET PASSWORD</h5>

        <?php if (!$token_valid): ?>
            <div class="alert alert-danger py-2">
                ❌ <?= isset($error) ? $error : "Token tidak valid!" ?>
            </div>
            <div class="text-center">
                <a href="lupa_password.php" class="btn btn-warning">Request Link Baru</a>
            </div>
        <?php else: ?>
            <p class="text-muted text-center small mb-4">
                Masukkan password baru untuk akun <strong><?= htmlspecialchars($user_data['email']) ?></strong>
            </p>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2">❌ <?= $error ?></div>
            <?php endif; ?>

            <form method="POST" id="resetForm">
                <div class="mb-3">
                    <label>Password Baru</label>
                    <input type="password" class="form-control" name="password"
                        id="password" required minlength="6"
                        placeholder="Minimal 6 karakter">
                    <div class="password-strength" id="strength"></div>
                </div>
                <div class="mb-3">
                    <label>Konfirmasi Password</label>
                    <input type="password" class="form-control" name="confirm_password"
                        id="confirm_password" required minlength="6"
                        placeholder="Ulangi password">
                    <div class="text-danger small mt-1" id="match-error" style="display:none;">
                        ⚠️ Password tidak cocok!
                    </div>
                </div>
                <button type="submit" name="update_password" class="btn w-100"
                    style="background:#FFD43B; font-weight:600;">
                    UPDATE PASSWORD
                </button>
            </form>
        <?php endif; ?>
    </div>

    <div class="footer-bar">
        <strong>©2025 ALL RIGHTS RESERVED | INOVASIKATAKARSA.ID</strong>
    </div>

    <script>
        // Validasi password match
        document.getElementById('confirm_password').addEventListener('input', function() {
            const pass = document.getElementById('password').value;
            const conf = this.value;
            const error = document.getElementById('match-error');

            if (conf && pass !== conf) {
                error.style.display = 'block';
            } else {
                error.style.display = 'none';
            }
        });

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const pass = this.value;
            const strength = document.getElementById('strength');

            if (pass.length === 0) {
                strength.textContent = '';
                return;
            }

            if (pass.length < 6) {
                strength.textContent = '⚠️ Terlalu pendek';
                strength.style.color = '#dc3545';
            } else if (pass.length < 8) {
                strength.textContent = '🟡 Cukup';
                strength.style.color = '#ffc107';
            } else if (pass.match(/[A-Z]/) && pass.match(/[0-9]/)) {
                strength.textContent = '✅ Kuat';
                strength.style.color = '#28a745';
            } else {
                strength.textContent = '🟢 Baik';
                strength.style.color = '#17a2b8';
            }
        });
    </script>

</body>

</html>