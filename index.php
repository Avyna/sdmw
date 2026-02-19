<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SD MUHAMMDIYAH WONOREJO</title>
    <link rel="icon" type="image/x-icon" href="gambar/Logo SD-1.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
     <header>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="logo">
            <img src="gambar/SDMBIRU PUTIH.png" alt="Logo Sekolah">
            </div>
            <div class="menu" id="menu">
                <ul>
                <li><a href="#home">Beranda</a></li>
                <li><a href="#profil">Profil Sekolah</a></li>
                <li class="dropdown"><a href="#berita" class="dropbtn">Berita</a>
                    <div class="dropdown-content">
                        <a href="daftar.php">Pendaftaran</a>
                    </div>
                </li>
                <li><a href="#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
     </header>

    <script src="script.js"></script>

    <section id="home" class="utama">
        <div class="utama-content">
            <h1>Selamat Datang di </h1>
            <h1>SD MUHAMMADIYAH WONOREJO</h1>
            <p>Tempat belajar yang nyaman dan berprestasi</p>
            <a href="#kontak" class="btn">Hubungi Kami</a>
        </div>
    </section>
    <section id="profil" class="profil">
        <h2>Profil Sekolah</h2>
        <p>SD MUHAMMADIYAH WONOREJO berkomitmen untuk menciptakan lingkungan pendidikan yang mendukung perkembangan intelektual dan karakter siswa yang islami, mandiri dan berprestasi.</p>
    </section>
    <section id="kegiatan" class="kegiatan">
        <h2>Kegiatan Sekolah</h2>
        <div class="aktifitas">
            <div class="activity-card">
                <img src="kegiatan1.jpg" alt="Kegiatan 1">
                <h3>Muda Berkarya</h3>
                <p>Program pengembangan karakter.</p>
            </div>
            <div class="activity-card">
                <img src="kegiatan2.jpg" alt="Kegiatan 2">
                <h3>Festival Seni Sekolah</h3>
                <p>Acara tahunan yang menampilkan bakat seni siswa.</p>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section id="berita" class="berita">
        <h2>Berita Terbaru</h2>
        <ul>
            <li><a href="#">Sekolah Menyambut Hari Guru Nasional</a></li>
            <li><a href="#">Lomba</a></li>
        </ul>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="kontak">
        <h2>Kontak Kami</h2>
        <form id="contact-form" action="proses_form.php" method="POST">
            <input type="text" id="nama" name="nama" placeholder="Nama Anda" required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <textarea id="pesan" name="pesan" placeholder="Pesan Anda" required></textarea>
            <button type="submit" class="btn">Kirim Pesan</button>
        </form>
        <script>
            document.getElementById('contact-form').addEventListener('submit', function(event) {
                let nama = document.getElementById('nama').value;
                let email = document.getElementById('email').value;
                let pesan = document.getElementById('pesan').value;
                let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

                // Validasi Nama
                if (nama === "") {
                    alert("Nama tidak boleh kosong.");
                    event.preventDefault();
                    return;
                }

                // Validasi Email
                if (!emailPattern.test(email)) {
                    alert("Email tidak valid.");
                    event.preventDefault();
                    return;
                }

                // Validasi Pesan
                if (pesan === "") {
                    alert("Pesan tidak boleh kosong.");
                    event.preventDefault();
                    return;
                }
            });
        </script>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 SD MUHAMMADIYAH WONOREJO. Semua Hak Cipta Dilindungi.</p>
    </footer>
  
</body>
</html>