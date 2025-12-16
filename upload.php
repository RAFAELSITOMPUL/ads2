<?php
include 'koneksi.php'; 
    $img = $_POST['image'];
    $folderPath = "uploads/";
    $image_parts = explode(";base64,", $img);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1]; 
    $image_base64 = base64_decode($image_parts[1]);
    $fileName = uniqid() . '.png'; 
    $file = $folderPath . $fileName;
    file_put_contents($file, $image_base64); 
$id_user   = $_POST['id_user'];
$waktu = $_POST['waktu'];
$keterangan = $_POST['keterangan'];
$latitude  = $_POST['latitude'];
$longitude = $_POST['longitude'];
$sql = "INSERT INTO tb_lapor_sampah 
        VALUES (NULL, '$id_user', '$waktu', '$keterangan', '$latitude', '$longitude', '$fileName')";
if ($koneksi->query($sql) === TRUE) {
    header('location:index.php');
} else {
    echo "Error: " . $conn->error;
}
$koneksi->close(); 
?>