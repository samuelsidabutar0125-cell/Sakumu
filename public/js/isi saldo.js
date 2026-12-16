const usernameAktif = localStorage.getItem("sakumu_user_aktif");

const selectBulan = document.getElementById("bulan-saldo");
const inputNominal = document.getElementById("nominal-saldo");

const daftarNamaBulan = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
];

const hariIni = new Date();
const tahunSekarang = hariIni.getFullYear();

for (let i = 0; i < daftarNamaBulan.length; i++) {
    const opsi = document.createElement("option");
    opsi.value = "Bulan : " + daftarNamaBulan[i] + " " + tahunSekarang;
    opsi.innerText = "Bulan : " + daftarNamaBulan[i] + " " + tahunSekarang;
    selectBulan.appendChild(opsi);
}

selectBulan.selectedIndex = hariIni.getMonth();

inputNominal.addEventListener("input", function () {
    const angkaSaja = inputNominal.value.replace(/[^0-9]/g, "");

    if (angkaSaja === "") {
        inputNominal.value = "";
        return;
    }

    inputNominal.value = Number(angkaSaja).toLocaleString("id-ID");
});

function simpanSaldo(event) {
    event.preventDefault();

    const bulanDipilih = selectBulan.value;
    const teksNominal = inputNominal.value;

    const nominalBersih = teksNominal.replaceAll(".", "");
    const nominalAngka = Number(nominalBersih);

    if (!teksNominal || isNaN(nominalAngka) || nominalAngka <= 0) {
        alert("Masukkan uang");
        return;
    }

    const dataTersimpan = localStorage.getItem("sakumu_transaksi");
    let daftarTransaksi = [];

    if (dataTersimpan !== null) {
        daftarTransaksi = JSON.parse(dataTersimpan);
    }

    let sudahIsiBulanIni = false;

    for (let i = 0; i < daftarTransaksi.length; i++) {
        if (
            usernameAktif !== null &&
            daftarTransaksi[i].email.toLowerCase() === usernameAktif.toLowerCase() &&
            daftarTransaksi[i].bulan === bulanDipilih &&
            daftarTransaksi[i].jenis === "pemasukan"
        ) {
            sudahIsiBulanIni = true;
            break;
        }
    }

    if (sudahIsiBulanIni) {
        alert("Uang saku " + bulanDipilih + " sudah pernah diisi! Hanya bisa 1 kali dalam sebulan.");
        return;
    }

const waktuSimpan = new Date();
    const hari = String(waktuSimpan.getDate()).padStart(2, "0");
    const bulanAngka = String(waktuSimpan.getMonth() + 1).padStart(2, "0");
    const tanggalTeks = hari + "/" + bulanAngka + "/" + waktuSimpan.getFullYear();

    const jam = String(waktuSimpan.getHours()).padStart(2, "0");
    const menit = String(waktuSimpan.getMinutes()).padStart(2, "0");
    const jamTeks = jam + ":" + menit;

    daftarTransaksi.push({
        email: usernameAktif,
        bulan: bulanDipilih,
        tanggal: tanggalTeks,
        jam: jamTeks,
        jenis: "pemasukan",
        keterangan: "Uang Saku Bulanan",
        nominal: nominalAngka
    });

    localStorage.setItem("sakumu_transaksi", JSON.stringify(daftarTransaksi));

    alert("Saldo awal bulan " + bulanDipilih + " berhasil disimpan!");
    window.location.href = "dashsboard.html";
}

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   1. Halaman ini hanya muncul saat pertama daftar dan saat login di bulan baru
   2. Pilihan bulan & tahun dimulai dari bulan ini sampai 3 tahun ke depan
   3. Setelah saldo tersimpan, bulan yang dipilih dicatat sebagai periode aktif
   ===================================================================== */
(function () {
    const emailAktif = SK.email();

    if (emailAktif === null) {
        window.location.replace("login.html");
        return;
    }

    if (!SK.butuhIsiSaldo(emailAktif)) {
        window.location.replace("dashsboard.html");
        return;
    }

    selectBulan.innerHTML = "";
    const awal = SK.indeksSekarang();

    for (let i = 0; i < 36; i++) {
        const teks = "Bulan : " + SK.dariIndeks(awal + i);
        const opsi = document.createElement("option");
        opsi.value = teks;
        opsi.innerText = teks;
        selectBulan.appendChild(opsi);
    }
    selectBulan.selectedIndex = 0;
})();

const simpanSaldoAsli = simpanSaldo;

simpanSaldo = function (event) {
    const bulanDipilih = selectBulan.value;
    simpanSaldoAsli(event);

    const emailAktif = SK.email();
    const tersimpan = SK.semuaTransaksiUser(emailAktif).some(function (t) {
        return t.jenis === "pemasukan" && SK.bersihkan(t.bulan) === SK.bersihkan(bulanDipilih);
    });

    if (tersimpan) {
        SK.setPeriodeAktif(emailAktif, bulanDipilih);
    }
};
