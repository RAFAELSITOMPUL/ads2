<?php
include 'koneksi.php';
if(isset($_POST['registrasi'])){
  $nama_user = $_POST['nama_user'];
  $email = $_POST['email'];
  $telp = $_POST['telp'];
  $alamat = $_POST['alamat'];
  $jenkel = $_POST['jenkel'];
  $username = $_POST['username'];
  $password = md5($_POST['password']);
  $status = $_POST['status'];
  $regis = mysqli_query($koneksi,"INSERT INTO tb_user VALUES(NULL,'$nama_user','$email','$telp','$alamat','$jenkel','$username','$password','$status')");
  if ($regis) {
    header('location:login.php');
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>ADS - Registrasi</title>
  <meta name="description" content="Responsive mobile-first HTML template" />
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="topbar">
    <div class="brand">
      <div class="logo">ADS</div>
      <div>
        <div class="title">AdaSampah</div>
        <div class="subtitle">Based of Geolocation</div>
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
        <div class="card">
        <h2 style="margin:0 0 8px">Registrasi</h2>
        <form action="" method="post">
          <div style="display:flex;flex-direction:column;gap:8px">
            <input type="text" name="nama_user" placeholder="Nama Lengkap" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/>
            <input type="email" name="email" placeholder="E-Mail" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/>
            <input type="text" name="telp" placeholder="Telpon/HP" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/>
            <textarea name="alamat" placeholder="Alamat" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/></textarea>
            <select name="jenkel" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/>
              <option value="">Jenis Kelamin</option>
              <option value="Pria">Pria</option>
              <option value="Wanita">Wanita</option>
            </select>
            <input type="text" name="username" placeholder="Username" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/>
            <input type="password" name="password" placeholder="Password" style="padding:10px;border-radius:8px;border:1px solid #e6edf2" required/>
            <input type="hidden" name="status" value="Daftar">
            <button name="registrasi" type="submit" style="padding:12px;border-radius:8px;border:0;background:var(--accent);color:white;font-weight:700">Daftar Sekarang</button>
          </div>
        </form>
      </div>
        </div>
      </div>

      <?php include 'history_laporan.php'; ?>

      
    </section>

  </main>

  <button class="fab" aria-label="tambah">+ Buat</button>

  <nav class="nav">
    <button>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 12h18" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round"/></svg>
      Home
    </button>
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
