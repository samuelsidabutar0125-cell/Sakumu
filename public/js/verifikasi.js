const kotakKode = document.querySelectorAll(".kotak-kode");
const tujuanEmail = document.getElementById("tujuan-email");
const textTimer = document.getElementById("info-waktu");
const pesanStatus = document.getElementById("pesan-status");
const tombolVerifikasi = document.getElementById("btn-verifikasi-kode");
const tombolKirimUlang = document.getElementById("btn-kirim-ulang");

const emailReset = localStorage.getItem("sakumu_email_reset");
if (emailReset && tujuanEmail !== null) {
    tujuanEmail.innerText = emailReset;
}
for (let i = 0; i < kotakKode.length; i++) {
    kotakKode[i].addEventListener("input", function () {
        if (this.value.length === 1 && i < kotakKode.length - 1) {
            kotakKode[i + 1].focus();
        }
    });

    kotakKode[i].addEventListener("keydown", function (event) {
        if (event.key === "Backspace" && this.value.length === 0 && i > 0) {
            kotakKode[i - 1].focus();
        }
    });
}
let sisaWaktu = 300;
const timerOtp = setInterval(function () {
    sisaWaktu--;
    let menit = Math.floor(sisaWaktu / 60);
    let detik = sisaWaktu % 60;

    if (menit < 10) {
        menit = "0" + menit;
    }

    if (detik < 10) {
        detik = "0" + detik;
    }

    if (textTimer !== null) {
        textTimer.innerText = menit + ":" + detik;
    }

    if (sisaWaktu <= 0) {
        clearInterval(timerOtp);
        localStorage.removeItem("sakumu_kode_otp");
        pesanStatus.innerText = "Waktu habis! Silakan klik kirim ulang.";
    }
}, 1000);

function cekKodeVerifikasi(event) {
    if (event) {
        event.preventDefault();
    }

    let kodeInput = "";
    for (let i = 0; i < kotakKode.length; i++) {
        kodeInput += kotakKode[i].value.trim();
    }

    if (kodeInput.length < 6) {
        pesanStatus.innerText = "Harap masukkan 6 digit kode verifikasi.";
        return;
    }

    const kodeAsli = localStorage.getItem("sakumu_kode_otp");
    if (!kodeAsli) {
        pesanStatus.innerText = "Kode sudah kedaluwarsa, silakan klik Kirim Ulang.";
        return;
    }

    if (kodeInput === kodeAsli) {
        clearInterval(timerOtp);
        localStorage.removeItem("sakumu_kode_otp");
        window.location.href = "password_baru.html";
    } else {
        pesanStatus.innerText = "Kode verifikasi salah, silakan coba lagi.";
    }
}

function kirimUlangKode(event) {
    if (event) {
        event.preventDefault();
    }

    const kodeBaru = Math.floor(100000 + Math.random() * 900000);
    localStorage.setItem("sakumu_kode_otp", kodeBaru);
    alert("Kode verifikasi baru Anda: " + kodeBaru);

    window.location.reload();
}

if (tombolVerifikasi !== null) {
    tombolVerifikasi.addEventListener("click", cekKodeVerifikasi);
}

if (tombolKirimUlang !== null) {
    tombolKirimUlang.addEventListener("click", kirimUlangKode);
}