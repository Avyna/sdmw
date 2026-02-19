<?php
// Koneksi ke Database
$host = 'localhost'; // ganti dengan host Anda
$username = 'root'; // ganti dengan username database Anda
$password = ''; // ganti dengan password database Anda
$dbname = 'sekolah'; // ganti dengan nama database Anda

$conn = new mysqli($host, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari form
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $pesan = $conn->real_escape_string($_POST['pesan']);

    // Query untuk menyimpan data ke database
    $sql = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

    if ($conn->query($sql) === TRUE) {
        echo "Pesan Anda telah terkirim. Terima kasih!";
    } else {
        echo "Terjadi kesalahan: " . $conn->error;
    }

    // Menutup koneksi
    $conn->close();
} else {
    echo "Metode pengiriman data tidak valid.";
}
?>
