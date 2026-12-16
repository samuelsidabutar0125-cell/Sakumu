const usernameAktif = localStorage.getItem("sakumu_user_aktif");

const tombolBukaPopup = document.getElementById("tombolBukaPopup");
const tombolKalenderKecil = document.getElementById("tombolKalenderKecil");
const labelRentang = document.getElementById("labelRentang");
const elemenTotalPengeluaran = document.getElementById("totalPengeluaran");
const isiTabelKategori = document.getElementById("isiTabelKategori");

const overlayPopup = document.getElementById("overlayPopup");
const inputDari = document.getElementById("tanggalDari");
const inputSampai = document.getElementById("tanggalSampai");
const tombolTerapkan = document.getElementById("tombolTerapkan");

const namaBulanSingkat = [
    "Jan", "Feb", "Mar", "Apr", "Mei", "Jun",
    "Jul", "Agu", "Sep", "Okt", "Nov", "Des"
];

const hariIni = new Date();
const tahunIni = hariIni.getFullYear();
const bulanIni = String(hariIni.getMonth() + 1).padStart(2, "0");
const tglHariIni = String(hariIni.getDate()).padStart(2, "0");
const tanggalHariIniISO = tahunIni + "-" + bulanIni + "-" + tglHariIni;

const tanggalAkhirBulan = new Date(tahunIni, hariIni.getMonth() + 1, 0).getDate();
if (inputDari !== null && inputSampai !== null) {
    inputDari.value = tahunIni + "-" + bulanIni + "-01";
    inputSampai.value = tahunIni + "-" + bulanIni + "-" + String(tanggalAkhirBulan).padStart(2, "0");
}

function ambilIkonKategori(kategori, jenis) {
    if (jenis === "pemasukan") {
        return "../assets/ikon-pemasukan.png";
    }

    const kunci = (kategori || "").trim().toLowerCase();
    const daftarIkon = {
        "makanan/minuman": "../assets/makanan.png",
        "transportasi": "../assets/transportasi.png",
        "trasportasi": "../assets/transportasi.png",
        "pendidikan/tugas": "../assets/pendidikan.png",
        "tempat tinggal": "../assets/tempat tinggal.png",
        "kebutuhan lain nya": "../assets/lainnya.png",
        "lainnya": "../assets/lainnya.png"
    };

    return daftarIkon[kunci] || "../assets/lainnya.png";
}

function formatLabelTanggal(tanggalISO) {
    const bagian = tanggalISO.split("-");
    const indeksBulan = Number(bagian[1]) - 1;
    return bagian[2] + " " + namaBulanSingkat[indeksBulan] + " " + bagian[0];
}

function ubahKeFormatISO(tanggalIndo) {
    if (!tanggalIndo) return tanggalHariIniISO;
    if (tanggalIndo.includes("-")) return tanggalIndo;

    const bagian = tanggalIndo.split("/");
    return bagian[2] + "-" + bagian[1].padStart(2, "0") + "-" + bagian[0].padStart(2, "0");
}

function bukaPopupTanggal() {
    if (overlayPopup !== null) {
        overlayPopup.style.display = "flex";
    }
}

if (tombolBukaPopup !== null) {
    tombolBukaPopup.addEventListener("click", bukaPopupTanggal);
}

if (tombolKalenderKecil !== null) {
    tombolKalenderKecil.addEventListener("click", bukaPopupTanggal);
}

if (overlayPopup !== null) {
    overlayPopup.addEventListener("click", function (event) {
        if (event.target === overlayPopup) {
            overlayPopup.style.display = "none";
        }
    });
}

function tampilkanAnalisis() {
    const dari = inputDari.value;
    const sampai = inputSampai.value;

    labelRentang.innerText = formatLabelTanggal(dari) + " - " + formatLabelTanggal(sampai);

    const data = localStorage.getItem("sakumu_transaksi");
    let totalSemua = 0;
    const totalPerKategori = {
        "Makanan/Minuman": 0,
        "Transportasi": 0,
        "Pendidikan/Tugas": 0,
        "Tempat Tinggal": 0,
        "kebutuhan lain nya": 0
    };

    if (data !== null && usernameAktif !== null) {
        const semuaTransaksi = JSON.parse(data);

        for (let i = 0; i < semuaTransaksi.length; i++) {
            const item = semuaTransaksi[i];
            const tanggalItem = ubahKeFormatISO(item.tanggal);

            if (
                item.email.toLowerCase() === usernameAktif.toLowerCase() &&
                item.jenis === "pengeluaran" &&
                tanggalItem >= dari &&
                tanggalItem <= sampai
            ) {
                const namaKategori = item.kategori || "Lainnya";
                const nominalItem = Number(item.nominal);

                if (totalPerKategori[namaKategori] === undefined) {
                    totalPerKategori[namaKategori] = 0;
                }

                totalPerKategori[namaKategori] += nominalItem;
                totalSemua += nominalItem;
            }
        }
    }

    elemenTotalPengeluaran.innerText = "Rp " + totalSemua.toLocaleString("id-ID");

    const daftarKategori = Object.keys(totalPerKategori);

    if (daftarKategori.length === 0) {
        isiTabelKategori.innerHTML =
            '<tr><td colspan="2" class="baris-kosong">Belum ada pengeluaran pada rentang tanggal ini.</td></tr>';
    } else {
        isiTabelKategori.innerHTML = "";

        for (let i = 0; i < daftarKategori.length; i++) {
            const kat = daftarKategori[i];
            const nom = totalPerKategori[kat].toLocaleString("id-ID");
            const ikonKat = ambilIkonKategori(kat, "pengeluaran");

            isiTabelKategori.innerHTML +=
                "<tr>" +
                    '<td><img src="' + ikonKat + '" alt="' + kat + '" style="width: 22px; height: 22px; object-fit: contain; vertical-align: middle; margin-right: 8px;">' + kat + "</td>" +
                    '<td class="kolom-kanan">Rp ' + nom + "</td>" +
                "</tr>";
        }
    }
}

if (tombolTerapkan !== null) {
    tombolTerapkan.addEventListener("click", function () {
        if (inputDari.value > inputSampai.value) {
            alert("Tanggal 'Dari' tidak boleh melewati tanggal 'Sampai'!");
            return;
        }

        tampilkanAnalisis();
        overlayPopup.style.display = "none";
    });
}

tampilkanAnalisis();