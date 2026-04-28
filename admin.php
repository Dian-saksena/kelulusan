<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Informasi Kontak Admin Website">
  <meta name="author" content="rumah.belajar.obrain@gmail.com">
  <title>Admin - SMK YIS Martapura</title>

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
    .section-admin {
      padding: 60px 15px;
    }
    .card-admin {
      max-width: 700px;
      margin: 0 auto;
      background-color: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      border-left: 5px solid #198754;
    }
    .alert-custom {
      background: #e8f5e9;
      border: 1px solid #c3e6cb;
      border-left: 5px solid #28a745;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .alert-custom i {
      font-size: 1.5rem;
      color: #28a745;
      margin-right: 10px;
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
<nav class="navbar navbar-expand-lg mb-4">
  <div class="container">
    <a class="navbar-brand" href="./">SMK YIS MARTAPURA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon bg-light"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="./">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link active" href="admin.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- admin Info Section -->
<section class="section-admin">
  <div class="container">
    <div class="card card-admin">
      <h4 class="mb-3">Admin</h4>
      <div class="alert alert-warning mb-0">
        <p class="mb-2"><strong>Hubungi</strong></p>
        <p class="mb-1"><i class="bi bi-person-fill text-secondary me-2"></i>Nama : Alzhidan </p>
        <p class="mb-1"><i class="bi bi-geo-alt-fill text-secondary me-2"></i>Alamat : Martapura, Sumatera Selatan</p>
        <p class="mb-1"><i class="bi bi-envelope-fill text-secondary me-2"></i>Email : diansaksena927@gmail.com</p>
        <p class="mb-1"><i class="bi bi-youtube text-danger me-2"></i>Youtube : belajar bersama d01</p>
      </div>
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
