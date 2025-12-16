<?php
include 'koneksi.php';
session_start();
if($_SESSION['status']!='login'){
  header('location:login.php');
}
$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Template Web Mobile — Simple</title>
  <meta name="description" content="Responsive mobile-first HTML template" />
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="topbar">
    <div class="brand">
      <div class="logo">WS</div>
      <div>
        <div class="title">My Mobile App</div>
        <div class="subtitle">Template responsive sederhana</div>
      </div>
    </div>
    <div style="display:flex;gap:8px;align-items:center">
      <button class="btn" aria-label="notifications">
        <!-- bell svg -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 17H9v-6a3 3 0 10-6 0v1a2 2 0 002 2h12a2 2 0 002-2v-1a3 3 0 10-6 0v6z" stroke="#0f172a" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
      <button class="btn" id="menuBtn" aria-label="menu">
        <!-- hamburger -->
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6h18M3 12h18M3 18h18" stroke="#0f172a" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    </div>
  </div>

  <main class="container">
    <section class="hero">
      <div class="card">
        <h1>Selamat datang <?= $nama; ?></h1>
        <p>Aplikasi web mobile-first — cepat, ringan, dan mudah disesuaikan.</p>
        <div class="search">
          <input type="search" placeholder="Cari..." />
          <button>Telusuri</button>
        </div>
      </div>

      <div class="card">
        <h2 style="font-size:16px;margin:0 0 10px">History Laporan Anda</h2>
        <div class="grid">
        <?php
        $sampah = mysqli_query($koneksi,"SELECT * FROM tb_lapor_sampah WHERE id_user='$id_user'");
        WHILE($dtsampah = mysqli_fetch_array($sampah)){
        ?>
        <a href="detail_lapor.php?id_lapor=<?= $dtsampah['id_lapor']; ?>">
          <div class="item">
            <div class="thumb"><img src="uploads/<?= $dtsampah['foto']; ?>" width="50" height="50"></div>
            <div>
              <h3>Lapor</h3>
              <p><?= $dtsampah['keterangan']; ?></p>
            </div>
          </div>
        </a>
        <?php
        }
        ?> 
        </div>
      </div>

      <?php include 'history_laporan.php'; ?>
    </section>

   <section style="padding:0 16px 60px">
      <div class="card">
        <form action="lapor.php">
          <div style="display:flex;flex-direction:column;gap:8px">
            <button type="submit" style="padding:12px;border-radius:8px;border:0;background:var(--accent);color:white;font-weight:700">Lapor Ada Sampah</button>
          </div>
        </form>
      </div>
    </section>
  </main>


  <nav class="nav">
    <a style="text-decoration: none;" href="logout.php">
    <button>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6 20c0-3.3 2.7-6 6-6s6 2.7 6 6" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round"/></svg>
      logout
    </button>
    </a>
    <button>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round"/></svg>
      Kategori
    </button>
    <button>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3" stroke="#6b7280" stroke-width="1.6"/><path d="M6 20c0-3.3 2.7-6 6-6s6 2.7 6 6" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round"/></svg>
      Profil
    </button>
  </nav>

</body>
</html>

