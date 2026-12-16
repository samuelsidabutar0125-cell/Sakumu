function kataSandi() {
    const inputSandi = document.getElementById("kata-sandi");
    const gambarMata = document.getElementById("gambar-mata");

    if (inputSandi.type === "password") {
        inputSandi.type = "text";
        gambarMata.src = "../assets/mata-buka.png";
    } else {
        inputSandi.type = "password";
        gambarMata.src = "../assets/mata-tutup.png";
    }
}

function daftarAkun(event) {
    event.preventDefault();

    const namaLengkap = document.getElementById("nama-lengkap").value.trim();
    const email = document.getElementById("email").value.trim().toLowerCase();
    const isiSandi = document.getElementById("kata-sandi").value;

    if (!namaLengkap || !email || !isiSandi) {
        alert("Semua kolom harus diisi");
        return;
    }

    const daftarSimbol = "!@#$%^&*()_+{}[]?>.,;:'|~`";
    let adaSimbol = false;

    for (let i = 0; i < isiSandi.length; i++) {
        if (daftarSimbol.includes(isiSandi[i])) {
            adaSimbol = true;
            break;
        }
    }

    if (isiSandi.length < 8 || !adaSimbol) {
        alert("Kata sandi harus memiliki minimal 8 karakter dan mengandung setidaknya satu simbol");
        return;
    }

    const dataTersimpan = localStorage.getItem("sakumu_pengguna_terdaftar");
    let daftarPengguna = [];

    if (dataTersimpan !== null) {
        daftarPengguna = JSON.parse(dataTersimpan);
    }

    for (let i = 0; i < daftarPengguna.length; i++) {
        if (daftarPengguna[i].email.toLowerCase() === email) {
            alert("Email ini sudah terdaftar.");
            return;
        }
    }

    daftarPengguna.push({
        nama: namaLengkap,
        email: email,
        sandi: isiSandi
    });

    localStorage.setItem("sakumu_pengguna_terdaftar", JSON.stringify(daftarPengguna));
    localStorage.setItem("sakumu_user_aktif", email);

    alert("Akun berhasil dibuat! Silakan masukkan saldo awalmu.");
    window.location.href = "isi saldo.html";
}

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   Mencatat bulan & tahun saat akun pertama kali dibuat. Dipakai halaman
   Riwayat untuk menampilkan pilihan bulan mulai dari saat daftar.
   ===================================================================== */
const daftarAkunAsli = daftarAkun;

daftarAkun = function (event) {
    const emailDiketik = document.getElementById("email").value.trim().toLowerCase();

    function akunAda() {
        const data = localStorage.getItem("sakumu_pengguna_terdaftar");
        if (data === null) return false;
        return JSON.parse(data).some(function (p) {
            return p.email.toLowerCase() === emailDiketik;
        });
    }

    const adaSebelumnya = akunAda();
    daftarAkunAsli(event);

    if (!adaSebelumnya && akunAda()) {
        const daftar = JSON.parse(localStorage.getItem("sakumu_pengguna_terdaftar"));
        const sekarang = new Date();
        const namaBulan = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        for (let i = 0; i < daftar.length; i++) {
            if (daftar[i].email.toLowerCase() === emailDiketik) {
                daftar[i].bulanDaftar = namaBulan[sekarang.getMonth()] + " " + sekarang.getFullYear();
                daftar[i].tanggalDaftar = sekarang.toISOString();
                break;
            }
        }
        localStorage.setItem("sakumu_pengguna_terdaftar", JSON.stringify(daftar));
    }
};
