<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Website menampilkan pengumuman kelulusan">
  <meta name="author" content="rumah.belajar.obrain@gmail.com">
  <title>Contact - SMK YIS Martapura</title>
  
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
    .navbar-brand, .nav-link {
      color: white !important;
      font-weight: 600;
    }
    .section-contact {
      padding: 60px 15px;
    }
    .card-contact {
      background-color: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      border-left: 5px solid #0d6efd;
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
    <a class="navbar-brand" href="./">SMK YIS MARTAPURA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon bg-light"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="./">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="#">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="Informasi.php">Informasi</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Contact Section -->
<section class="section-contact">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Hubungi Kami</h2>
      <p class="text-muted">Informasi Kontak SMK YIS Martapura</p>
    </div>
    <div class="card-contact">
      <h5><i class="bi bi-geo-alt-fill text-primary me-2"></i><strong>SMK YIS MARTAPURA</strong></h5>
      <p class="mb-2"><i class="bi bi-geo-fill text-secondary me-2"></i>Jln. Merdeka No.398 Terukis, Martapura, Sumatera Selatan</p>
      <p class="mb-2"><i class="bi bi-envelope-fill text-secondary me-2"></i>smkyismpa@gmail.com</p>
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
