<?php include "database.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang - SMK YIS Martapura</title>
  <meta name="description" content="Tentang Website Pengumuman Kelulusan SMK YIS Martapura">
  <link rel="icon" href="images/icon.png" type="image/png">

  <!-- Google Fonts & Bootstrap 5 -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }
    .navbar {
      background-color: #003366;
    }
    .navbar-brand, .navbar-nav .nav-link {
      color: white !important;
      font-weight: 600;
    }
    .section-about {
      padding: 60px 15px;
    }
    .card-about {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      border-left: 5px solid #ffc107;
    }
    .footer {
      background-color: #003366;
      color: white;
      padding: 20px 0;
      margin-top: 60px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">SMK YIS MARTAPURA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon bg-light"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="./">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- About Section -->
<section class="section-about">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Tentang Website Kelulusan</h2>
      <p class="text-muted">SMK YIS Martapura Tahun 2026</p>
    </div>
    <div class="card-about">
      <h5><i class="bi bi-info-circle-fill text-warning me-2"></i><strong>Website Informasi SMK YIS MARTAPURA</strong></h5>
      <p class="mt-3 mb-0">
        Website ini diperuntukkan memberikan informasi kelulusan kepada peserta didik berbasis Website atau Online.
      </p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
  <div class="container">
    <p class="mb-0">&copy; 2026 SMK YIS Martapura</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
