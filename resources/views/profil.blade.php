<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pribadi Sakumu</title>
    <link rel="stylesheet" href="../css/data pribadi.css">
</head>
<body>

    <div class="halaman-data-pribadi">
        <h1>Data Pribadi</h1>

        <div class="area-foto-profil">
            <img class="foto-profil-aktif terisi" src="" alt="">

            <button type="button" class="tombol-ubah-foto">
                <img src="../assets/camera.png" alt="camera" class="ikon-camera">
                <span>Ubah Foto</span>
            </button>

            <div class="popup-avatar">
                <div class="kotak-popup-avatar">
                    <p class="judul-popup-avatar">Gunakan Avatar Bawaan</p>
                    <div class="daftar-avatar">
                        <img src="../assets/profil6.png" alt="profil6" class="pilihan-avatar">
                        <img src="../assets/profil7.png" alt="profil7" class="pilihan-avatar">
                        <img src="../assets/profil8.png" alt="profil8" class="pilihan-avatar">
                        <img src="../assets/profil9.png" alt="profil9" class="pilihan-avatar">
                    </div>
                    <div class="aksi-popup-avatar">
                        <button type="button" class="tutup-popup-avatar">Batal</button>
                        <button type="button" class="simpan-popup-avatar">Simpan</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-akun-terkunci">
            <p>Nama Lengkap</p>
            <input type="text" class="nama-lengkap" value="Nama User" readonly>

            <p>Email</p>
            <input type="email" class="email-user" value="Nama User@gmail.com" readonly>
        </div>

        <div class="aksi-bawah-profil">
            <a href="dashsboard.html" class="tombol-kembali">Kembali</a>
        </div>
    </div>

    <script src="../js/data pribadi.js"></script>
</body>
</html>

