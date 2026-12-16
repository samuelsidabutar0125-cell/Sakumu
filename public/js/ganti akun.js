const usernameAktif = localStorage.getItem("sakumu_user_aktif");
const dataPengguna = localStorage.getItem("sakumu_pengguna_terdaftar");
let daftarPengguna = [];

if (dataPengguna !== null) {
    daftarPengguna = JSON.parse(dataPengguna);
}

const wadahDaftarAkun = document.querySelector(".daftar-akun");
const contohKartu = document.querySelector(".kartu-akun");
const tombolKeluar = document.querySelector(".tombol-keluar");

const daftarUrut = [];

for (let i = 0; i < daftarPengguna.length; i++) {
    if (usernameAktif !== null && daftarPengguna[i].email.toLowerCase() === usernameAktif.toLowerCase()) {
        daftarUrut.push(daftarPengguna[i]);
        break;
    }
}
for (let i = 0; i < daftarPengguna.length; i++) {
    if (usernameAktif === null || daftarPengguna[i].email.toLowerCase() !== usernameAktif.toLowerCase()) {
        daftarUrut.push(daftarPengguna[i]);
    }
}
if (daftarUrut.length > 0 && wadahDaftarAkun !== null && contohKartu !== null) {
    wadahDaftarAkun.innerHTML = "";

    for (let i = 0; i < daftarUrut.length; i++) {
        const akun = daftarUrut[i];
        const kartuBaru = contohKartu.cloneNode(true);

        const fotoAkun = kartuBaru.querySelector(".avatar-akun");
        const namaAkun = kartuBaru.querySelector(".nama-akun");
        const emailAkun = kartuBaru.querySelector(".email-akun");
        const tandaCeklis = kartuBaru.querySelector(".ikon-tanda-aktif");

        namaAkun.innerText = akun.nama;
        emailAkun.innerText = akun.email;

        if (akun.foto) {
            fotoAkun.src = akun.foto;
        } else {
            const lingkaranPutih = document.createElement("div");
            lingkaranPutih.className = "avatar-akun";
            lingkaranPutih.style.backgroundColor = "#ffffff";
            fotoAkun.replaceWith(lingkaranPutih);
        }

        if (usernameAktif !== null && akun.email.toLowerCase() === usernameAktif.toLowerCase()) {
            kartuBaru.classList.add("aktif");
            tandaCeklis.classList.add("aktif");
        } else {
            kartuBaru.classList.remove("aktif");
            tandaCeklis.classList.remove("aktif");
        }

        kartuBaru.addEventListener("click", function () {
            localStorage.setItem("sakumu_user_aktif", akun.email);
        });

        wadahDaftarAkun.appendChild(kartuBaru);
    }
}

if (tombolKeluar !== null) {
    tombolKeluar.addEventListener("click", function () {
        localStorage.removeItem("sakumu_user_aktif");
    });
}

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   Klik akun yang BUKAN akun aktif -> tidak langsung pindah, tetapi menuju
   halaman login dengan email terisi, pengguna tinggal memasukkan kata sandi.
   Akun yang bertanda ceklis hijau (akun aktif) tetap menuju beranda.
   ===================================================================== */
if (wadahDaftarAkun !== null) {
    wadahDaftarAkun.addEventListener("click", function (event) {
        const kartu = event.target.closest(".kartu-akun");

        if (kartu === null || kartu.classList.contains("aktif")) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        const emailAkun = kartu.querySelector(".email-akun").innerText.trim();
        window.location.href = "login.html?email=" + encodeURIComponent(emailAkun);
    }, true);
}
