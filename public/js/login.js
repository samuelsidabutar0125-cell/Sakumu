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

function prosesLogin(event) {
    if (event) {
        event.preventDefault();
    }

    const email = document.getElementById("email").value.trim().toLowerCase();
    const isiSandi = document.getElementById("kata-sandi").value;

    if (!email || !isiSandi) {
        alert("Email dan kata sandi wajib diisi.");
        return;
    }

    const dataTersimpan = localStorage.getItem("sakumu_pengguna_terdaftar");
    let daftarPengguna = [];

    if (dataTersimpan !== null) {
        daftarPengguna = JSON.parse(dataTersimpan);
    }

    let akunDitemukan = null;

    for (let i = 0; i < daftarPengguna.length; i++) {
        if (daftarPengguna[i].email.toLowerCase() === email && daftarPengguna[i].sandi === isiSandi) {
            akunDitemukan = daftarPengguna[i];
            break;
        }
    }

    if (akunDitemukan !== null) {
        localStorage.setItem("sakumu_user_aktif", akunDitemukan.email);
        alert("Login berhasil! Selamat datang, " + akunDitemukan.nama);
        window.location.href = "dashsboard.html";
    } else {
        alert("kata sandi salah, silakan coba lagi.");
    }
}

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   1. Cegah form terkirim ganda / halaman reload saat menekan tombol Masuk
   2. Tekan Enter di kolom input = Masuk
   3. Jika datang dari halaman "Ganti Akun" (?email=...), email terisi otomatis
      dan pengguna tinggal memasukkan kata sandi
   ===================================================================== */
document.addEventListener("submit", function (event) {
    event.preventDefault();
    event.stopImmediatePropagation();
}, true);

(function () {
    const kolomEmail = document.getElementById("email");
    const kolomSandi = document.getElementById("kata-sandi");

    [kolomEmail, kolomSandi].forEach(function (kolom) {
        if (kolom === null) return;
        kolom.addEventListener("keydown", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                prosesLogin();
            }
        });
    });

    const emailDariUrl = new URLSearchParams(window.location.search).get("email");
    if (emailDariUrl && kolomEmail !== null) {
        kolomEmail.value = emailDariUrl;
        if (kolomSandi !== null) kolomSandi.focus();
    }
})();
