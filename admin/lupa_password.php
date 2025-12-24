<?php
session_start();
include 'config/conn_db.php';

// Import PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if (isset($_POST['reset'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Cek apakah email terdaftar
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // Generate token unik
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Simpan token ke database
        $user_id = $user['id'];
        mysqli_query($conn, "UPDATE users SET reset_token='$token', reset_expires='$expires' WHERE id=$user_id");

        // Buat link reset password
        $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=$token";

        // Kirim email dengan PHPMailer
        $mail = new PHPMailer(true);

        try {
            // ============================================
            // KONFIGURASI SMTP - GANTI INI!
            // ============================================
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'lulumudhiah1905@gmail.com';      // ← GANTI dengan email Gmail Anda
            $mail->Password   = 'etsa wuxj oeyg usss';        // ← GANTI dengan App Password Gmail (16 digit)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            // Pengirim dan penerima
            $mail->setFrom('noreply@inovasikatakarsa.id', 'INOVASIKATAKARSA.ID');
            $mail->addAddress($email, $user['nama']);

            // Konten email
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password - INOVASIKATAKARSA.ID';
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <div style='background: #FFD43B; padding: 20px; text-align: center;'>
                        <h2 style='margin: 0; color: #000;'>Reset Password</h2>
                    </div>
                    <div style='padding: 30px; background: #f9f9f9;'>
                        <p>Halo <strong>{$user['nama']}</strong>,</p>
                        <p>Anda telah meminta reset password untuk akun Anda di INOVASIKATAKARSA.ID.</p>
                        <p>Klik tombol di bawah untuk reset password:</p>
                        <div style='text-align: center; margin: 30px 0;'>
                            <a href='{$reset_link}' 
                               style='background: #FFD43B; 
                                      color: #000; 
                                      padding: 15px 40px; 
                                      text-decoration: none; 
                                      border-radius: 5px; 
                                      font-weight: bold;
                                      display: inline-block;'>
                                RESET PASSWORD SEKARANG
                            </a>
                        </div>
                        <p style='color: #666; font-size: 14px;'>
                            Atau copy paste link berikut ke browser Anda:<br>
                            <a href='{$reset_link}' style='color: #0066cc; word-break: break-all;'>{$reset_link}</a>
                        </p>
                        <hr style='border: 1px solid #ddd; margin: 20px 0;'>
                        <p style='color: #999; font-size: 12px;'>
                            <strong>Penting:</strong><br>
                            • Link ini berlaku selama <strong>1 jam</strong><br>
                            • Jika Anda tidak meminta reset password, abaikan email ini<br>
                            • Jangan bagikan link ini ke siapapun
                        </p>
                    </div>
                    <div style='background: #333; padding: 20px; text-align: center; color: #fff; font-size: 12px;'>
                        <p style='margin: 0;'>
                            &copy; 2025 INOVASIKATAKARSA.ID<br>
                            All Rights Reserved
                        </p>
                    </div>
                </div>
            ";

            $mail->send();
            $success = "✅ Link reset password telah dikirim ke <strong>{$email}</strong>. Silakan cek inbox/spam Anda.";
        } catch (Exception $e) {
            $error = "Gagal mengirim email. Error: {$mail->ErrorInfo}";
        }
    } else {
        $error = "Email tidak terdaftar dalam sistem!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | PIKK</title>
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
            width: 450px;
            margin: 120px auto 60px auto;
            border: 1px solid #eee;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .footer-bar {
            background-color: #FFDE59;
            text-align: center;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        /* FOOTER dengan teks putih yang terlihat jelas */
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

        /* Text putih dengan shadow agar lebih terlihat */
        .footer-bar strong {
            color: #ffffff;
            font-weight: 700;
            /* Lebih tebal dari 500 */
            text-shadow:
                1px 1px 2px rgba(0, 0, 0, 0.3),
                0 0 3px rgba(0, 0, 0, 0.2);
            /* Shadow hitam untuk kontras */
            letter-spacing: 0.5px;
        }

        /* Responsif untuk mobile */
        @media (max-width: 480px) {
            .footer-bar {
                padding: 12px 10px;
            }

            .footer-bar strong {
                font-size: 0.75rem;
            }
        }

        @media (max-width: 480px) {
            .reset-box {
                width: 90%;
                margin-top: 100px;
            }
        }
    </style>
</head>

<body>

    <div class="header-bar">
        <a href="../index.php">
            <img src="../logo/logo_pikk.png" alt="PIKK">
            <span>INOVASIKATAKARSA.ID</span>
        </a>
    </div>

    <div class="reset-box">
        <h5 class="text-center mb-3">LUPA PASSWORD</h5>
        <p class="text-muted text-center small mb-4">
            Masukkan email Anda dan kami akan mengirimkan link untuk reset password.
        </p>

        <?php if (isset($success)): ?>
            <div class="alert alert-success py-2"><?= $success ?></div>
            <div class="text-center mt-3">
                <a href="login.php" class="btn btn-warning">Kembali ke Login</a>
            </div>
        <?php else: ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2">❌ <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required
                        placeholder="contoh@gmail.com"
                        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
                <button type="submit" name="reset" class="btn w-100 mb-3"
                    style="background:#FFD43B; font-weight:600;">
                    KIRIM LINK RESET
                </button>
            </form>

            <div class="text-center">
                <a href="login.php" class="text-decoration-none small">
                    ← Kembali ke Login
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="footer-bar">
        <strong>©2025 ALL RIGHTS RESERVED | INOVASIKATAKARSA.ID</strong>
    </div>

</body>

</html>