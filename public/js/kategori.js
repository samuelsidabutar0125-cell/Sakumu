const usernameAktif = localStorage.getItem("sakumu_user_aktif");

const daftarKategori = document.querySelectorAll(".item-kategori");
const formTransaksi = document.getElementById("formTransaksi");
const inputKeterangan = document.getElementById("keterangan");
const inputNominal = document.getElementById("nominal");

const daftarNamaBulan = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
];

let kategoriDipilih = "";

for (let i = 0; i < daftarKategori.length; i++) {
    daftarKategori[i].addEventListener("click", function () {
        for (let j = 0; j < daftarKategori.length; j++) {
            daftarKategori[j].classList.remove("aktif");
            daftarKategori[j].style.border = "";
            daftarKategori[j].style.backgroundColor = "";
        }

        daftarKategori[i].classList.add("aktif");
        daftarKategori[i].style.border = "2px solid #0d47a1";
        daftarKategori[i].style.backgroundColor = "#e3f2fd";
        kategoriDipilih = daftarKategori[i].getAttribute("data-kategori");
    });
}

inputNominal.addEventListener("input", function () {
    const angkaSaja = inputNominal.value.replace(/[^0-9]/g, "");
    if (angkaSaja !== "") {
        inputNominal.value = Number(angkaSaja).toLocaleString("id-ID");
    } else {
        inputNominal.value = "";
    }
});

formTransaksi.addEventListener("submit", function (event) {
    event.preventDefault();

    if (kategoriDipilih === "") {
        alert("Mohon pilih kategori dulu sebelum melanjutkan!");
        return;
    }

    const teksNominal = inputNominal.value;
    const nominalBersih = teksNominal.replaceAll(".", "");
    const nominalAngka = Number(nominalBersih);

    if (!teksNominal || isNaN(nominalAngka) || nominalAngka <= 0) {
        alert("Isi nominal saldo!");
        return;
    }

    const hariIni = new Date();
    const bulanDefault = "Bulan : " + daftarNamaBulan[hariIni.getMonth()] + " " + hariIni.getFullYear();
    const bulanAktif = localStorage.getItem("sakumu_bulan_aktif") || bulanDefault;

    let keteranganTeks = inputKeterangan.value.trim();
    if (keteranganTeks === "") {
        keteranganTeks = kategoriDipilih;
    }

    const dataTersimpan = localStorage.getItem("sakumu_transaksi");
    let daftarTransaksi = [];

    if (dataTersimpan !== null) {
        daftarTransaksi = JSON.parse(dataTersimpan);
    }
    const hari = String(hariIni.getDate()).padStart(2, "0");
    const bulanAngka = String(hariIni.getMonth() + 1).padStart(2, "0");
    const tanggalTeks = hari + "/" + bulanAngka + "/" + hariIni.getFullYear();

    const jam = String(hariIni.getHours()).padStart(2, "0");
    const menit = String(hariIni.getMinutes()).padStart(2, "0");
    const jamTeks = jam + ":" + menit;

    daftarTransaksi.push({
        email: usernameAktif,
        bulan: bulanAktif,
        tanggal: tanggalTeks,
        jam: jamTeks,
        jenis: "pengeluaran",
        kategori: kategoriDipilih,
        keterangan: keteranganTeks,
        nominal: nominalAngka
    });

    localStorage.setItem("sakumu_transaksi", JSON.stringify(daftarTransaksi));

    alert("Transaksi berhasil disimpan!");
    window.location.href = "dashsboard.html";
});

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   Pastikan pengeluaran dicatat ke bulan aktif milik akun yang sedang login.
   Jika sudah masuk bulan baru dan uang saku belum diisi, kembali ke beranda
   (beranda akan mengarahkan ke halaman isi uang saku).
   ===================================================================== */
(function () {
    const emailAktif = SK.email();
    if (emailAktif === null) return;

    if (SK.butuhIsiSaldo(emailAktif)) {
        window.location.replace("dashsboard.html");
        return;
    }
    SK.setPeriodeAktif(emailAktif, SK.periodeAktif(emailAktif));
})();


/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   Jika saldo bulan aktif sudah habis (Rp0 atau kurang), pengguna tidak bisa
   menyimpan catatan baru. Notifikasi dompet marah ditampilkan.
   ===================================================================== */
function saldoSudahHabis() {
    const emailAktif = SK.email();
    if (emailAktif === null) return false;

    const periode = SK.periodeAktif(emailAktif);
    if (periode === null) return false;

    const hasil = SK.hitung(emailAktif, periode);
    return hasil.adaPemasukan && hasil.saldo <= 0;
}

function tampilkanSaldoHabis() {
    document.getElementById("modalSaldoHabis").style.display = "flex";
}

function tutupSaldoHabis() {
    document.getElementById("modalSaldoHabis").style.display = "none";
}

/* capture: berjalan sebelum handler simpan lama, lalu menghentikannya */
formTransaksi.addEventListener("submit", function (event) {
    if (saldoSudahHabis()) {
        event.preventDefault();
        event.stopImmediatePropagation();
        tampilkanSaldoHabis();
    }
}, true);

if (saldoSudahHabis()) {
    tampilkanSaldoHabis();
}


/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   Jika nominal yang dicatat lebih besar dari saldo bulan aktif, catatan
   tidak bisa disimpan. Notifikasi dompet sedih ditampilkan.
   ===================================================================== */
function tampilkanSaldoKurang() {
    document.getElementById("modalSaldoKurang").style.display = "flex";
}

function tutupSaldoKurang() {
    document.getElementById("modalSaldoKurang").style.display = "none";
}

/* capture: berjalan sebelum handler simpan lama, lalu menghentikannya */
formTransaksi.addEventListener("submit", function (event) {
    if (kategoriDipilih === "") return;

    const nominalAngka = Number(inputNominal.value.replaceAll(".", ""));
    if (isNaN(nominalAngka) || nominalAngka <= 0) return;

    const emailAktif = SK.email();
    if (emailAktif === null) return;

    const periode = SK.periodeAktif(emailAktif);
    if (periode === null) return;

    const hasil = SK.hitung(emailAktif, periode);
    if (nominalAngka > hasil.saldo) {
        event.preventDefault();
        event.stopImmediatePropagation();
        tampilkanSaldoKurang();
    }
}, true);
