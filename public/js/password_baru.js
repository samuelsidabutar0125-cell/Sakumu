const emailReset = localStorage.getItem("sakumu_email_reset");

if (!emailReset) {
    alert("Sesi reset password tidak valid. Silakan masukkan email terlebih dahulu.");
    window.location.href = "lupa password.html";
}

function kataSandi(idInput, idGambar) {
    const inputSandi = document.getElementById(idInput);
    const gambarMata = document.getElementById(idGambar);

    if (inputSandi.type === "password") {
        inputSandi.type = "text";
        gambarMata.src = "../assets/mata-buka.png";
    } else {
        inputSandi.type = "password";
        gambarMata.src = "../assets/mata-tutup.png";
    }
}

function simpanSandi(event) {
    if (event) {
        event.preventDefault();
    }

    const sandiBaru = document.getElementById("sandi-baru").value;
    const konfirmasiSandi = document.getElementById("konfirmasi-sandi").value;
    const pesanStatus = document.getElementById("pesan-status");

    if (!sandiBaru || !konfirmasiSandi) {
        pesanStatus.innerText = "Semua kolom harus diisi.";
        return;
    }

    const daftarSimbol = "!@#$%^&*()_+{}[]?>.,;:'|~`";
    let adaSimbol = false;

    for (let i = 0; i < sandiBaru.length; i++) {
        if (daftarSimbol.includes(sandiBaru[i])) {
            adaSimbol = true;
            break;
        }
    }

    if (sandiBaru.length < 8 || !adaSimbol) {
        pesanStatus.innerText = "Kata sandi harus memiliki minimal 8 karakter dan mengandung setidaknya satu simbol.";
        return;
    }

    if (sandiBaru !== konfirmasiSandi) {
        pesanStatus.innerText = "Konfirmasi password tidak cocok.";
        return;
    }

    const dataTersimpan = localStorage.getItem("sakumu_pengguna_terdaftar");
    let daftarPengguna = [];

    if (dataTersimpan !== null) {
        daftarPengguna = JSON.parse(dataTersimpan);
    }

    for (let i = 0; i < daftarPengguna.length; i++) {
        if (daftarPengguna[i].email.toLowerCase() === emailReset.toLowerCase()) {
            daftarPengguna[i].sandi = sandiBaru;
            break;
        }
    }

    localStorage.setItem("sakumu_pengguna_terdaftar", JSON.stringify(daftarPengguna));
    localStorage.removeItem("sakumu_email_reset");

    alert("Password berhasil diperbarui! Silakan login dengan password baru.");
    window.location.href = "login.html";
}