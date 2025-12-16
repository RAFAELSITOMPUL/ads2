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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
  
  <!-- Leaflet CSS untuk Maps -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  
  <link rel="stylesheet" href="css/style.css">
  <style>
    #map {
      height: 300px;
      width: 100%;
      border-radius: 8px;
      margin-top: 20px;
      border: 2px solid #e6edf2;
    }
    #my_camera {
      border: 2px solid #e6edf2;
      border-radius: 8px;
      overflow: hidden;
    }
    #my_camera video {
      width: 100% !important;
      height: auto !important;
    }
    /* Custom attribution untuk maps */
    .leaflet-control-attribution {
      background: rgba(255, 255, 255, 0.9) !important;
      padding: 5px 10px !important;
      border-radius: 4px !important;
      font-size: 11px !important;
    }
  </style>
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
        <h2 style="margin:0 0 8px">Lapor Ada Sampah <br>at <?= date('Y-m-d H:i:s'); ?></h2>
        <form id="formLokasi" method="POST" action="upload.php">
        <div class="row">
            <div align="center" style="width : 100%">
              <div align="center" id="my_camera"></div>
              <br>
              <div style="display:flex;gap:10px;justify-content:center;align-items:center;">
                <input type="button" value="📷 Ambil Gambar" onClick="take_snapshot()" style="padding:10px 20px;border-radius:8px;border:0;background:#3b82f6;color:white;font-weight:700;cursor:pointer;">
                <input type="button" id="autoBtn" value="▶️ Auto Capture" onClick="toggleAuto()" style="padding:10px 20px;border-radius:8px;border:0;background:#10b981;color:white;font-weight:700;cursor:pointer;">
              </div>
              <input type="hidden" name="image" class="image-tag">
              <div style="margin-top : 30px; padding: 20px;">
                <input class="form-control" type="hidden" name="id_user" value="<?= $id_user; ?>">
                <input type="text" disabled class="form-control" value="<?= $nama; ?>"><br>
                <textarea class="form-control" rows="5" name="keterangan" placeholder="Isi keterangan" required></textarea>
                <input class="form-control" type="hidden" name="waktu" value="<?= date('Y-m-d H:i:s'); ?>">
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                
                <!-- OpenStreetMap -->
                <div id="map"></div>
                
                <div style="margin-top : 10px;" id="results">Hasil Foto Anda Akan Tampil Disini...</div>
              </div> 
                <button type="submit" style="padding:12px;border-radius:8px;border:0;background:var(--accent);color:white;font-weight:700">Lapor Ada Sampah</button>
            </div>
        </div>
    </form>
        </div>
      </div>

      <?php include 'history_laporan.php'; ?>

      
    </section>

  </main>

  <button class="fab" aria-label="tambah">+ Buat</button>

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

  <!-- Footer -->
  <div style="text-align:center;padding:20px 16px 80px;color:#6b7280;font-size:14px;">
    © Rafael Paulus Sitompoel - STIKOM Tunas Bangsa
  </div>

  
</body>
</html>

<!-- Configure webcam -->
<script language="JavaScript">
    let autoInterval = null;
    let isAutoCapture = false;

    // Set webcam configuration
    Webcam.set({
        width: 400,
        height: 360,
        image_format: 'jpeg',
        jpeg_quality: 90,
        force_flash: false,
        flip_horiz: false,
        fps: 30,
        constraints: {
            video: true,
            facingMode: "environment" // kamera belakang tanpa exact
        }
    });

    // Attach webcam
    Webcam.attach('#my_camera');

    // Fungsi ambil snapshot manual
    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            $(".image-tag").val(data_uri);
            document.getElementById('results').innerHTML =
                '<img src="'+data_uri+'" style="width:100%;border:2px solid #ccc;border-radius:8px;"/>';
        });
    }

    // Toggle auto capture
    function toggleAuto() {
        const btn = document.getElementById('autoBtn');
        
        if (!isAutoCapture) {
            // Mulai auto capture setiap 3 detik
            isAutoCapture = true;
            btn.value = "⏸️ Stop Auto";
            btn.style.background = "#ef4444";
            
            autoInterval = setInterval(function() {
                take_snapshot();
            }, 3000); // 3 detik
            
        } else {
            // Stop auto capture
            isAutoCapture = false;
            btn.value = "▶️ Auto Capture";
            btn.style.background = "#10b981";
            
            clearInterval(autoInterval);
        }
    }
</script>

<!-- Leaflet.js untuk Maps -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let map;
    let marker;

    // Ambil lokasi pengguna dan tampilkan di Maps
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;
        
        document.getElementById("latitude").value = lat;
        document.getElementById("longitude").value = lng;
        
        // Initialize Map
        initMap(lat, lng);
        
      }, function(error) {
        alert("Gagal ambil lokasi: " + error.message);
        // Default ke Medan jika gagal
        initMap(3.5952, 98.6722);
      });
    } else {
      alert("Browser tidak mendukung Geolocation!");
      // Default ke Medan
      initMap(3.5952, 98.6722);
    }
    
    function initMap(lat, lng) {
      // Buat map dengan custom attribution
      map = L.map('map', {
        attributionControl: true
      }).setView([lat, lng], 15);
      
      // Tambah tile layer dari OpenStreetMap dengan attribution custom
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> | © Rafael Paulus Sitompoel - STIKOM Tunas Bangsa',
        maxZoom: 19
      }).addTo(map);
      
      // Tambah marker yang bisa di-drag
      marker = L.marker([lat, lng], {
        draggable: true,
        title: "Lokasi Sampah"
      }).addTo(map);
      
      // Popup info
      marker.bindPopup("<b>Lokasi Sampah</b><br>Drag marker untuk ubah lokasi").openPopup();
      
      // Update koordinat saat marker dipindah
      marker.on('dragend', function(event) {
        const position = marker.getLatLng();
        document.getElementById("latitude").value = position.lat;
        document.getElementById("longitude").value = position.lng;
      });
    }
</script>