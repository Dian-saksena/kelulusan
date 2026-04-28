<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Informasi Website">
  <meta name="author" content="rumah.belajar.obrain@gmail.com">
  <title>Admin - SMK YIS Martapura</title>

  <!-- Google Fonts & Bootstrap 5 -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
    }
    .navbar {
      background-color: #003366;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    .navbar-brand, .nav-link {
      color: white !important;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #ffc107 !important;
    }
    .section-informasi {
      padding: 60px 15px;
    }
    .card-informasi {
      max-width: 700px;
      margin: 0 auto;
      background-color: white;
      border-radius: 16px;
      padding: 35px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
      border-left: 5px solid #198754;
      animation: fadeIn 0.8s ease-in-out;
    }
    .alert-custom {
      background: linear-gradient(135deg, #e8f5e9, #f1fff0);
      border: 1px solid #c3e6cb;
      padding: 20px 25px;
      border-radius: 12px;
      box-shadow: inset 0 0 5px rgba(0,0,0,0.03);
      display: flex;
      gap: 15px;
      align-items: flex-start;
    }
    .alert-custom i {
      font-size: 2rem;
      color: #28a745;
      flex-shrink: 0;
    }
    .alert-custom p {
      margin: 0;
      font-size: 1.15rem;
      color: #2e7d32;
    }
    h4 {
      font-weight: 600;
      color: #003366;
    }
    .footer {
      background-color: #003366;
      color: white;
      padding: 20px 0;
      margin-top: 60px;
      font-size: 0.95rem;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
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

<!-- Informasi Section -->
<section class="section-informasi">
  <div class="container">
    <div class="card card-informasi">
      <h4 class="mb-4">Informasi Penting</h4>
      <div class="alert-custom">
        <i class="bi bi-info-circle-fill"></i>
        <div>
          <p>
            Silakan ambil <strong>Surat Keterangan Lulus</strong> di <strong>Ruang Administrasi</strong> 
            dengan berpakaian <strong>Rapi dan Sopan</strong>.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
  <div class="container">
    <p class="mb-0">&copy; 2025 SMK YIS Martapura</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
