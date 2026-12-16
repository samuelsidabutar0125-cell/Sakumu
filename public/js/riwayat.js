const usernameAktif = localStorage.getItem("sakumu_user_aktif");

const pilihBulan = document.getElementById("pilihBulan");
const daftarRiwayat = document.getElementById("daftarRiwayat");
const ikonPanahBulan = document.getElementById("ikonPanahBulan");

const daftarNamaBulan = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
];

const hariIni = new Date();
const bulanSekarang = daftarNamaBulan[hariIni.getMonth()] + " " + hariIni.getFullYear();
const tglOtomatis =
    String(hariIni.getDate()).padStart(2, "0") + "/" +
    String(hariIni.getMonth() + 1).padStart(2, "0") + "/" +
    hariIni.getFullYear();

function ambilTransaksiUser() {
    const data = localStorage.getItem("sakumu_transaksi");
    const hasil = [];

    if (data !== null && usernameAktif !== null) {
        const semuaTransaksi = JSON.parse(data);
        for (let i = 0; i < semuaTransaksi.length; i++) {
            if (semuaTransaksi[i].email.toLowerCase() === usernameAktif.toLowerCase()) {
                hasil.push(semuaTransaksi[i]);
            }
        }
    }
    return hasil;
}

function muatPilihanBulan() {
    const tahunSekarang = hariIni.getFullYear();
    const transaksiUser = ambilTransaksiUser();
    const daftarBulanUnik = [];

    for (let i = 0; i < daftarNamaBulan.length; i++) {
        daftarBulanUnik.push(daftarNamaBulan[i] + " " + tahunSekarang);
    }

    for (let i = 0; i < transaksiUser.length; i++) {
        const namaBulan = (transaksiUser[i].bulan || bulanSekarang).replace("Bulan : ", "").trim();
        if (!daftarBulanUnik.includes(namaBulan)) {
            daftarBulanUnik.push(namaBulan);
        }
    }

    pilihBulan.innerHTML = "";
    for (let i = 0; i < daftarBulanUnik.length; i++) {
        const opsi = document.createElement("option");
        opsi.value = daftarBulanUnik[i];
        opsi.textContent = daftarBulanUnik[i];
        if (daftarBulanUnik[i] === bulanSekarang) {
            opsi.selected = true;
        }
        pilihBulan.appendChild(opsi);
    }
}

function buatKunciWaktu(item) {
    const tgl = item.tanggal || tglOtomatis;
    const bagian = tgl.split("/");
    const jam = item.jam || "00:00";
    return bagian[2] + "-" + bagian[1].padStart(2, "0") + "-" + bagian[0].padStart(2, "0") + " " + jam;
}

function tampilkanRiwayatBulan() {
    const bulanDipilih = pilihBulan.value;
    const transaksiUser = ambilTransaksiUser();
    const transaksiBulanIni = [];

    for (let i = 0; i < transaksiUser.length; i++) {
        const bulanItem = (transaksiUser[i].bulan || bulanSekarang).replace("Bulan : ", "").trim();
        if (bulanItem === bulanDipilih) {
            transaksiBulanIni.push(transaksiUser[i]);
        }
    }

    let htmlKonten = '<h2 class="judul-bulan">' + bulanDipilih + '</h2>';

    if (transaksiBulanIni.length === 0) {
        htmlKonten += '<div class="kotak-kosong">Belum ada riwayat transaksi</div>';
    } else {
        
        transaksiBulanIni.reverse();

        transaksiBulanIni.sort(function (a, b) {
            if (buatKunciWaktu(b) > buatKunciWaktu(a)) return 1;
            if (buatKunciWaktu(b) < buatKunciWaktu(a)) return -1;
            return 0;
        });

      for (let i = 0; i < transaksiBulanIni.length; i++) {
            const item = transaksiBulanIni[i];
            const tgl = item.tanggal || tglOtomatis;
            const waktuTampil = item.jam ? tgl + " • " + item.jam : tgl;
            const ket = item.keterangan || item.kategori || (item.jenis === "pemasukan" ? "Pemasukan" : "Pengeluaran");
            const kategoriBesar = item.jenis === "pemasukan" ? "Pemasukan" : (item.kategori || "Lainnya");
            const nom = Number(item.nominal).toLocaleString("id-ID");

            const daftarIkon = {
                "makanan/minuman": "../assets/makanan.png",
                "transportasi": "../assets/transportasi.png",
                "trasportasi": "../assets/transportasi.png",
                "pendidikan/tugas": "../assets/pendidikan.png",
                "tempat tinggal": "../assets/tempat tinggal.png",
                "kebutuhan lain nya": "../assets/lainnya.png",
                "lainnya": "../assets/lainnya.png"
            };
            const ikonKat = item.jenis === "pemasukan"
                ? "../assets/ikon-pemasukan.png"
                : (daftarIkon[kategoriBesar.trim().toLowerCase()] || "../assets/lainnya.png");

            const kelasNominal = item.jenis === "pemasukan" ? "nominal pemasukan" : "nominal";
            const teksNominal = item.jenis === "pemasukan" ? "+RP " + nom : "-RP " + nom;
            const warnaLabel = item.jenis === "pemasukan" ? "background: #dcfce7; color: #166534;" : "background: #f1f5f9; color: #475569;";

          htmlKonten +=
                '<div class="baris">' +
                    '<div class="waktu" style="display: flex; align-items: center; gap: 8px;">' +
                        '<img src="' + ikonKat + '" alt="" onerror="this.style.display=\'none\'" style="width: 22px; height: 22px; object-fit: contain;">' +
                        '<span>' + waktuTampil + '</span>' +
                    '</div>' +
                    '<div class="keterangan" style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; flex-wrap: wrap;">' +
                        '<span>' + ket + '</span>' +
                        '<span style="font-weight: 500; font-size: 0.85em; padding: 3px 10px; border-radius: 999px; ' + warnaLabel + '">' +
                            kategoriBesar +
                        '</span>' +
                    '</div>' +
                    '<div class="' + kelasNominal + '">' + teksNominal + '</div>' +
                '</div>';
        }
    }

    daftarRiwayat.innerHTML = htmlKonten;
}

pilihBulan.addEventListener("change", tampilkanRiwayatBulan);

if (ikonPanahBulan !== null) {
    ikonPanahBulan.addEventListener("click", function () {
        if (pilihBulan.showPicker) {
            pilihBulan.showPicker();
        } else {
            pilihBulan.focus();
        }
    });
}

muatPilihanBulan();
tampilkanRiwayatBulan();

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   Pilihan bulan dimulai dari bulan & tahun saat akun mulai daftar/mencatat,
   sampai bulan berjalan (atau periode aktif bila lebih maju).
   ===================================================================== */
(function () {
    const emailAktif = SK.email();
    if (emailAktif === null) return;

    const mulai = SK.indeksMulai(emailAktif);
    let akhir = SK.indeksSekarang();

    const periodeAktif = SK.periodeAktif(emailAktif);
    const idxAktif = periodeAktif !== null ? SK.indeks(periodeAktif) : null;
    if (idxAktif !== null && idxAktif > akhir) akhir = idxAktif;

    const trx = SK.semuaTransaksiUser(emailAktif);
    for (let i = 0; i < trx.length; i++) {
        const idx = SK.indeks(trx[i].bulan || "");
        if (idx !== null && idx > akhir) akhir = idx;
    }

    pilihBulan.innerHTML = "";
    for (let idx = mulai; idx <= akhir; idx++) {
        const opsi = document.createElement("option");
        opsi.value = SK.dariIndeks(idx);
        opsi.textContent = SK.dariIndeks(idx);
        pilihBulan.appendChild(opsi);
    }

    const pilihanAwal = (periodeAktif !== null && idxAktif >= mulai && idxAktif <= akhir)
        ? periodeAktif
        : bulanSekarang;
    pilihBulan.value = pilihanAwal;

    tampilkanRiwayatBulan();
})();
