function kirimKode(event) {
    if (event) {
        event.preventDefault();
    }

    const emailInput = document.getElementById("email-reset").value.trim().toLowerCase();
    if (!emailInput) {
        alert("Email harus diisi");
        return;
    }

    const dataTersimpan = localStorage.getItem("sakumu_pengguna_terdaftar");
    let daftarPengguna = [];
    if (dataTersimpan !== null) {
        daftarPengguna = JSON.parse(dataTersimpan);
    }

    let emailTerdaftar = false;
    for (let i = 0; i < daftarPengguna.length; i++) {
        if (daftarPengguna[i].email.toLowerCase() === emailInput) {
            emailTerdaftar = true;
            break;
        }
    }

    if (!emailTerdaftar) {
        alert("Email tidak terdaftar, silakan coba lagi.");
        return;
    }

    const kodeOtp = Math.floor(100000 + Math.random() * 900000);
    localStorage.setItem("sakumu_kode_otp", kodeOtp);
    localStorage.setItem("sakumu_email_reset", emailInput);

    alert("Kode OTP telah dikirim ke email Anda. Kode OTP: " + kodeOtp);
    window.location.href = "verifikasi.html";
}

const tombolKirimKode = document.getElementById("btn-kirim-kode");
if (tombolKirimKode !== null) {
    tombolKirimKode.addEventListener("click", kirimKode);
}