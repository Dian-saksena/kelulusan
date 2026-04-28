<?php include "database.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengumuman Kelulusan 2026 - SMK YIS Martapura</title>
    <meta name="description" content="Aplikasi Pengumuman Kelulusan SMK YIS Martapura Tahun 2026">
    <link rel="icon" href="images/biru.png" type="image/png">
    
    <!-- Google Fonts & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
        .hero {
            background: linear-gradient(135deg, #004080, #0066cc);
            color: white;
            padding: 40px 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }
        .input-group input {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }
        .input-group .btn {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .footer {
            background-color: #003366;
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
        .marquee {
            background-color: #e0f0ff;
            padding: 10px;
            border-left: 4px solid #007bff;
            font-size: 0.95rem;
            margin-top: 30px;
            border-radius: 6px;
        }
        .btn-download {
            background-color: #198754;
            color: white;
            border-radius: 6px;
            padding: 10px 20px;
        }
        .emoji-float {
            position: fixed;
            top: 100%;
            font-size: 2rem;
            z-index: 9999;
            animation: float-up linear forwards;
        }
        @keyframes float-up {
            to {
                transform: translateY(-120vh);
                opacity: 0;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center">
    <span class="ms-2">SMK YIS MARTAPURA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon bg-light"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="./">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
                <li class="nav-item"><a class="nav-link" href="admin.php">Informasi</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <h1 class="mb-3"><strong>Pengumuman Kelulusan 2026</strong></h1>
    <h5 id="greeting">Selamat datang, siswa SMK YIS Martapura</h5>
    <div class="mt-3">
        <script language="JavaScript">
            TargetDate = "05/04/2026 15:00:00";
            BackColor = "";
            ForeColor = "#ffffff";
            CountActive = true;
            CountStepper = -1;
            LeadingZero = true;
            DisplayFormat = "%%D%% Hari %%H%% Jam %%M%% Menit %%S%% Detik lagi menuju pengumuman!";
            FinishMessage = "Hore! Waktunya pengumuman!";
        </script>
        <script language="JavaScript" src="js/countdown.js"></script>
    </div>
</section>

<div class="container">
<?php
if (isset($_POST['submit'])) {
    $nisn = $_POST['nomor'];
    $hasil = mysqli_query($db_conn, "SELECT * FROM un_siswa WHERE nisn='$nisn'");
    if (mysqli_num_rows($hasil) > 0) {
        $data = mysqli_fetch_array($hasil);
?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-semibold">Data Siswa</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>NISN</th><td><?php echo $data['nisn']; ?></td></tr>
                <tr><th>Nama Lengkap</th><td><?php echo $data['nama']; ?></td></tr>
                <tr><th>Kelas/Jurusan</th><td><?php echo $data['kelas']; ?></td></tr>
                <tr><th>Tempat / Tgl. Lahir</th><td><?php echo $data['ttl']; ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?php echo $data['jk']; ?></td></tr>
            </table>
        </div>
    </div>

   <div class="card mb-3">
        <div class="card-body text-center">
            <h4 class="text-success">STATUS: <?php echo $data['status']; ?></h4>
        </div>
    </div>

    <?php if (strtoupper($data['status']) == 'LULUS') { ?>
    <script>
        const emojis = ['🎓','🎉','✨','🥳'];
        for (let i = 0; i < 30; i++) {
            setTimeout(() => {
                const emoji = document.createElement('div');
                emoji.className = 'emoji-float';
                emoji.innerText = emojis[Math.floor(Math.random() * emojis.length)];
                emoji.style.left = Math.random() * 100 + 'vw';
                emoji.style.animationDuration = (Math.random() * 2 + 3) + 's';
                document.body.appendChild(emoji);
                setTimeout(() => emoji.remove(), 5000);
            }, i * 200);
        }
    </script>
    <?php } ?>

    <div class="alert alert-success">
        <strong>Pesan:</strong> <?php echo $data['pesan']; ?>
    </div>

    <a href="http://ujicobabaru.byethost16.com/informasi.php" class="btn btn-download" target="_blank">Unduh Surat Keterangan Lulus</a>

<?php
    } else {
        echo '<div class="alert alert-danger">Data tidak ditemukan atau belum waktunya pengumuman.</div>';
    }
	
} else {
?>
    <div class="card p-4 mb-4">
        <p class="mb-2">Silakan masukkan <strong>NISN</strong> untuk melihat hasil kelulusan Anda:</p>
        <form method="post" class="row g-2">
            <div class="col-md-9 col-12">
                <input type="text" name="nomor" class="form-control" enabled value="" placeholder="Contoh: 1234567890" required>
            </div>
            <div class="col-md-3 col-12">
                <button type="submit" name="submit" class="btn btn-primary w-100">Periksa</button>
            </div>
        </form>
    </div>
<?php } ?>

    <div class="mt-4">
        <p><strong class="text-primary">Catatan:</strong></p>
        <ul>
            <li>📌 Jika ada perbedaan data, acuan utama adalah dokumen asli kelulusan yang ditandatangani dan dicap resmi.</li>
            <li>📅 Silakan ambil Surat Keterangan Lulus di Ruang Administrasi dengan berpakaian Rapi dan Sopan. <strong>Mulai 6 Mei 2026</strong>.</li>
        </ul>
    </div>

    <div class="marquee">
        <marquee>Langkah kecilmu hari ini, gaungkan masa depan. Berani adaptasi, siap inovasi. Bukan sekadar lulus, tapi siap sukses!</marquee>
    </div>
</div>

<!-- Footer -->
<footer class="footer text-center">
    <div class="container">
        <p class="mb-0">&copy; 2026 SMK YIS Martapura</p>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const hour = new Date().getHours();
    let greet = "Selamat datang";
    if (hour < 11) greet = "Selamat pagi";
    else if (hour < 15) greet = "Selamat siang";
    else if (hour < 19) greet = "Selamat sore";
    else greet = "Selamat malam";
    document.getElementById("greeting").innerText = greet + ", siswa SMK YIS Martapura";
</script>

</body>
</html>
