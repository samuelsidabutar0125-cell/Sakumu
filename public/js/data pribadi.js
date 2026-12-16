const usernameAktif = localStorage.getItem("sakumu_user_aktif");
const dataPengguna = localStorage.getItem("sakumu_pengguna_terdaftar");
let daftarPengguna = [];

if (dataPengguna !== null) {
    daftarPengguna = JSON.parse(dataPengguna);
}

const fotoAktif = document.querySelector(".foto-profil-aktif");
const inputNama = document.querySelector(".nama-lengkap");
const inputEmail = document.querySelector(".email-user");

const tombolUbahFoto = document.querySelector(".tombol-ubah-foto");
const popupAvatar = document.querySelector(".popup-avatar");
const tombolBatal = document.querySelector(".tutup-popup-avatar");
const tombolSimpan = document.querySelector(".simpan-popup-avatar");
const daftarPilihanAvatar = document.querySelectorAll(".pilihan-avatar");

let indexUser = -1;
let avatarSementara = "";

if (usernameAktif !== null) {
    for (let i = 0; i < daftarPengguna.length; i++) {
        if (daftarPengguna[i].email.toLowerCase() === usernameAktif.toLowerCase()) {
            indexUser = i;
            inputNama.value = daftarPengguna[i].nama;
            inputEmail.value = daftarPengguna[i].email;

            if (daftarPengguna[i].foto) {
                fotoAktif.src = daftarPengguna[i].foto;
                fotoAktif.classList.add("terisi");
            }
            break;
        }
    }
}

tombolUbahFoto.addEventListener("click", function () {
    popupAvatar.classList.add("aktif");
});

tombolBatal.addEventListener("click", function () {
    popupAvatar.classList.remove("aktif");
    avatarSementara = "";

    for (let i = 0; i < daftarPilihanAvatar.length; i++) {
        daftarPilihanAvatar[i].classList.remove("terpilih");
    }
});

for (let i = 0; i < daftarPilihanAvatar.length; i++) {
    daftarPilihanAvatar[i].addEventListener("click", function () {
        for (let j = 0; j < daftarPilihanAvatar.length; j++) {
            daftarPilihanAvatar[j].classList.remove("terpilih");
        }

        daftarPilihanAvatar[i].classList.add("terpilih");
        avatarSementara = daftarPilihanAvatar[i].getAttribute("src");
    });
}

tombolSimpan.addEventListener("click", function () {
    if (avatarSementara === "") {
        alert("Pilih salah satu avatar terlebih dahulu!");
        return;
    }

    fotoAktif.src = avatarSementara;
    fotoAktif.classList.add("terisi");

    if (indexUser !== -1) {
        daftarPengguna[indexUser].foto = avatarSementara;
        localStorage.setItem("sakumu_pengguna_terdaftar", JSON.stringify(daftarPengguna));
    }

    popupAvatar.classList.remove("aktif");
    alert("Foto profil berhasil diperbarui!");
});
