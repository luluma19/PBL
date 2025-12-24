<?php
include 'header.php';
include 'admin/config/conn_db.php'; // sesuaikan path koneksi kamu

// Ambil slug dari URL
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';

// Query untuk mendapatkan detail program berdasarkan slug
$query = "SELECT * FROM programs WHERE slug = '$slug' AND status = 'aktif' LIMIT 1";
$result = mysqli_query($conn, $query);

// Cek apakah program ditemukan
if (mysqli_num_rows($result) > 0) {
  $program = mysqli_fetch_assoc($result);
} else {
  // Redirect jika program tidak ditemukan
  header('Location: index.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($program['judul']); ?> | INOVASIKATAKARSA.ID</title>

  <!-- ===== FONT ===== -->
  <link href="https://fonts.googleapis.com/css2?family=Caveat+Brush&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    /* === RESET & DASAR === */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(-45deg, #fff9e6, #fffbf0, #fef3c7, #fef9e7);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      color: #222;
      line-height: 1.6;
      padding-top: 90px;
      position: relative;
      min-height: 100vh;
      overflow-x: hidden;
    }

    @keyframes gradientShift {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }

    /* Floating particles effect */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image:
        radial-gradient(circle at 20% 30%, rgba(253, 224, 71, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(251, 191, 36, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 80%, rgba(255, 237, 160, 0.12) 0%, transparent 50%);
      pointer-events: none;
      z-index: 0;
      animation: floatingParticles 20s ease-in-out infinite;
    }

    @keyframes floatingParticles {

      0%,
      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }

      50% {
        opacity: 0.8;
        transform: translateY(-20px) scale(1.1);
      }
    }

    /* === ANIMASI BINTANG JATUH === */
    .shooting-stars {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .star {
      position: absolute;
      width: 2px;
      height: 2px;
      background: #fbbf24;
      border-radius: 50%;
      box-shadow: 0 0 10px #fbbf24;
      animation: shootingStar 3s linear infinite;
    }

    .star:nth-child(1) {
      top: 10%;
      left: 20%;
      animation-delay: 0s;
    }

    .star:nth-child(2) {
      top: 30%;
      left: 60%;
      animation-delay: 1s;
    }

    .star:nth-child(3) {
      top: 50%;
      left: 80%;
      animation-delay: 2s;
    }

    .star:nth-child(4) {
      top: 70%;
      left: 40%;
      animation-delay: 1.5s;
    }

    .star:nth-child(5) {
      top: 20%;
      left: 90%;
      animation-delay: 0.5s;
    }

    @keyframes shootingStar {
      0% {
        transform: translateX(0) translateY(0) rotate(45deg);
        opacity: 1;
      }

      70% {
        opacity: 1;
      }

      100% {
        transform: translateX(-500px) translateY(500px) rotate(45deg);
        opacity: 0;
      }
    }

    /* === ANIMASI GELEMBUNG === */
    .bubbles {
      position: fixed;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
    }

    .bubble {
      position: absolute;
      bottom: -100px;
      background: rgba(253, 224, 71, 0.3);
      border-radius: 50%;
      animation: rise 15s infinite ease-in;
      box-shadow: 0 0 20px rgba(251, 191, 36, 0.2);
    }

    .bubble:nth-child(1) {
      width: 40px;
      height: 40px;
      left: 10%;
      animation-delay: 0s;
      animation-duration: 12s;
    }

    .bubble:nth-child(2) {
      width: 20px;
      height: 20px;
      left: 20%;
      animation-delay: 2s;
      animation-duration: 14s;
    }

    .bubble:nth-child(3) {
      width: 50px;
      height: 50px;
      left: 35%;
      animation-delay: 4s;
      animation-duration: 16s;
    }

    .bubble:nth-child(4) {
      width: 30px;
      height: 30px;
      left: 50%;
      animation-delay: 0s;
      animation-duration: 13s;
    }

    .bubble:nth-child(5) {
      width: 25px;
      height: 25px;
      left: 55%;
      animation-delay: 1s;
      animation-duration: 15s;
    }

    .bubble:nth-child(6) {
      width: 35px;
      height: 35px;
      left: 65%;
      animation-delay: 3s;
      animation-duration: 17s;
    }

    .bubble:nth-child(7) {
      width: 45px;
      height: 45px;
      left: 80%;
      animation-delay: 5s;
      animation-duration: 14s;
    }

    .bubble:nth-child(8) {
      width: 28px;
      height: 28px;
      left: 90%;
      animation-delay: 2s;
      animation-duration: 12s;
    }

    @keyframes rise {
      0% {
        bottom: -100px;
        transform: translateX(0) scale(1);
        opacity: 0;
      }

      10% {
        opacity: 0.6;
      }

      90% {
        opacity: 0.6;
      }

      100% {
        bottom: 110vh;
        transform: translateX(100px) scale(0.5);
        opacity: 0;
      }
    }

    /* Floating decorative elements */
    .floating-emoji {
      position: fixed;
      font-size: 40px;
      opacity: 0.12;
      animation: floatRandom 15s infinite ease-in-out;
      pointer-events: none;
      z-index: 0;
    }

    .floating-emoji:nth-child(1) {
      top: 10%;
      left: 5%;
      animation-delay: 0s;
    }

    .floating-emoji:nth-child(2) {
      top: 20%;
      right: 8%;
      animation-delay: 2s;
    }

    .floating-emoji:nth-child(3) {
      top: 60%;
      left: 3%;
      animation-delay: 4s;
    }

    .floating-emoji:nth-child(4) {
      top: 75%;
      right: 5%;
      animation-delay: 6s;
    }

    @keyframes floatRandom {

      0%,
      100% {
        transform: translate(0, 0) rotate(0deg);
      }

      25% {
        transform: translate(20px, -20px) rotate(5deg);
      }

      50% {
        transform: translate(-15px, -30px) rotate(-5deg);
      }

      75% {
        transform: translate(15px, -15px) rotate(3deg);
      }
    }

    h1,
    h2,
    h3 {
      font-family: 'Caveat Brush', cursive;
      letter-spacing: 1px;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    /* Main Content */
    main {
      max-width: 1000px;
      margin: 30px auto;
      padding: 20px 40px;
      position: relative;
      z-index: 1;
    }

    /* Back Button */
    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 12px 24px;
      border-radius: 10px;
      border: 2px solid rgba(253, 216, 53, 0.2);
      font-weight: 600;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      margin-bottom: 30px;
      color: #222;
      cursor: pointer;
    }

    .back-btn:hover {
      transform: translateX(-5px);
      box-shadow: 0 5px 15px rgba(253, 216, 53, 0.3);
      background: linear-gradient(135deg, #fdd835, #ffb300);
      color: white;
      border-color: #ffb300;
    }

    /* Detail Container */
    .detail-container {
      background: rgba(255, 251, 234, 0.95);
      backdrop-filter: blur(10px);
      border-left: 5px solid #fdd835;
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 5px 15px rgba(253, 216, 53, 0.2);
      animation: fadeInScale 0.6s ease-out;
    }

    @keyframes fadeInScale {
      from {
        opacity: 0;
        transform: scale(0.95) translateY(20px);
      }

      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    /* Header */
    .detail-header {
      margin-bottom: 30px;
      text-align: center;
    }

    .detail-header h1 {
      font-size: 2.5em;
      color: #fbbf24;
      margin-bottom: 15px;
      text-shadow: 3px 3px 6px rgba(251, 191, 36, 0.3);
      animation: fadeInDown 0.8s ease;
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .detail-meta {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      color: #666;
      font-size: 0.95rem;
      font-weight: 500;
    }

    .meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .meta-item::before {
      content: '📅';
      font-size: 1.2em;
    }

    .meta-item.location::before {
      content: '📍';
    }

    .meta-item.category::before {
      content: '🏷️';
    }

    /* Image */
    .detail-image {
      width: 100%;
      max-height: 500px;
      object-fit: cover;
      border-radius: 15px;
      margin: 30px 0;
      box-shadow: 0 8px 20px rgba(253, 216, 53, 0.2);
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    /* Content */
    .detail-content {
      margin-top: 30px;
    }

    .detail-content h2 {
      font-size: 1.8em;
      color: #fbbf24;
      margin-top: 30px;
      margin-bottom: 15px;
    }

    .detail-content p {
      color: #555;
      font-size: 1.05rem;
      line-height: 1.9;
      text-align: justify;
      margin-bottom: 20px;
    }

    .detail-content ul {
      margin: 15px 0;
      padding-left: 0;
      color: #555;
      font-size: 1rem;
      line-height: 1.8;
      list-style: none;
    }

    .detail-content ul li {
      margin-bottom: 12px;
      padding-left: 35px;
      position: relative;
    }

    .detail-content ul li::before {
      content: '✓';
      position: absolute;
      left: 0;
      color: #fdd835;
      font-weight: bold;
      font-size: 1.5em;
    }

    /* Badge Kategori */
    .category-badge {
      display: inline-block;
      background: linear-gradient(135deg, #fdd835, #ffb300);
      color: white;
      padding: 8px 20px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      text-transform: uppercase;
      box-shadow: 0 3px 10px rgba(253, 216, 53, 0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
      body {
        padding-top: 70px;
      }

      main {
        padding: 20px;
      }

      .detail-container {
        padding: 25px;
      }

      .detail-header h1 {
        font-size: 2em;
      }

      .detail-meta {
        flex-direction: column;
        gap: 10px;
        align-items: center;
      }

      .detail-image {
        max-height: 300px;
      }

      .detail-content h2 {
        font-size: 1.5em;
      }

      .floating-emoji {
        display: none;
      }
    }

    @media (max-width: 480px) {
      body {
        padding-top: 60px;
      }

      main {
        padding: 15px;
      }

      .detail-container {
        padding: 20px;
      }

      .detail-header h1 {
        font-size: 1.8em;
      }

      .back-btn {
        padding: 10px 20px;
        font-size: 0.9rem;
      }

      .detail-content p {
        font-size: 1rem;
      }
    }
  </style>
</head>

<body>
  <!-- Animasi Bintang Jatuh -->
  <div class="shooting-stars">
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
  </div>

  <!-- Animasi Gelembung -->
  <div class="bubbles">
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
  </div>

  <!-- Floating Decorative Elements -->
  <div class="floating-emoji">📚</div>
  <div class="floating-emoji">✨</div>
  <div class="floating-emoji">🌟</div>
  <div class="floating-emoji">🎈</div>

  <main>
    <a href="javascript:history.back()" class="back-btn">
      ← Kembali
    </a>

    <div class="detail-container">
      <div class="detail-header">
        <h1><?php echo htmlspecialchars($program['judul']); ?></h1>

        <div class="detail-meta">
          <span class="meta-item">
            <?php echo date('d F Y', strtotime($program['tanggal'])); ?>
          </span>
          <span class="meta-item location">
            <?php echo htmlspecialchars($program['lokasi']); ?>
          </span>
          <span class="meta-item category">
            <span class="category-badge"><?php echo strtoupper(htmlspecialchars($program['kategori'])); ?></span>
          </span>
        </div>
      </div>

      <?php if (!empty($program['gambar'])): ?>
        <img src="pict/<?php echo htmlspecialchars($program['gambar']); ?>"
          alt="<?php echo htmlspecialchars($program['judul']); ?>"
          class="detail-image">
      <?php endif; ?>

      <div class="detail-content">
        <?php echo nl2br(htmlspecialchars($program['deskripsi'])); ?>
      </div>
    </div>
  </main>

  <?php include 'footer.php'; ?>
</body>

</html>