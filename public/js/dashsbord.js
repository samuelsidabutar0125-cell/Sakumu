const usernameAktif = localStorage.getItem("sakumu_user_aktif");
const dataPengguna = localStorage.getItem("sakumu_pengguna_terdaftar");

if (dataPengguna !== null && usernameAktif !== null) {
    let daftarPengguna = JSON.parse(dataPengguna);

    for (let i = 0; i < daftarPengguna.length; i++) {
        if (daftarPengguna[i].email.toLowerCase() === usernameAktif.toLowerCase()) {
            document.getElementById("nama-lengkap").innerText = " " + daftarPengguna[i].nama;
            break;
        }
    }
}

const hariIni = new Date();
const formatTanggal  ={weekday:'long',day:'numeric',month:'long',year:'numeric'};
document.getElementById("tanggal-hari-ini").innerText = hariIni.toLocaleDateString("id-ID",formatTanggal);

const tanggalSekarang = hariIni.getDate();
const tanggalAkhirBulan = new Date(hariIni.getFullYear(), hariIni.getMonth() + 1, 0).getDate();

let totalPemasukan = 0;
let totalPengeluaran = 0;

let dataTransaksi = localStorage.getItem("sakumu_transaksi");

if (dataTransaksi !== null && usernameAktif !== null) {
    let daftarTransaksi = JSON.parse(dataTransaksi);

    for (let i = 0; i < daftarTransaksi.length; i++) {
        if (daftarTransaksi[i].email.toLowerCase() === usernameAktif.toLowerCase()) {
            if (daftarTransaksi[i].jenis === "pemasukan") {
                totalPemasukan += daftarTransaksi[i].nominal;
            } else if (daftarTransaksi[i].jenis === "pengeluaran") {
                totalPengeluaran += daftarTransaksi[i].nominal;
            }
        }
    }
}

let saldoSaatIni = totalPemasukan - totalPengeluaran;

document.getElementById("total-saldo").innerText =  saldoSaatIni.toLocaleString("id-ID");
document.getElementById("total-pemasukan").innerText =  totalPemasukan.toLocaleString("id-ID");
document.getElementById("total-pengeluaran").innerText = totalPengeluaran.toLocaleString("id-ID");

const batasSaldo = 100000;

function ekspresiDompet() {
    const gambarDompet = document.getElementById("ikon-saldo");

    if (saldoSaatIni < batasSaldo) {
        gambarDompet.src = "../assets/dompet marah.png";
    } else {
        gambarDompet.src = "../assets/dompet senang.png";
    }
}
ekspresiDompet();


function cekNotifikasiAkhirBulan() {
    const badge = document.getElementById("badge-notif");

    if (badge !== null && tanggalSekarang >= tanggalAkhirBulan) {
        badge.style.display = "flex";
    }
}
cekNotifikasiAkhirBulan();

function bukaNotifikasi(){

    if (tanggalSekarang < tanggalAkhirBulan - 2) {
        alert("Notifikasi misi berhemat hanya muncul di akhir bulan!");
        return;
    }

    if (saldoSaatIni> 0){
        document.getElementById("notif-sukses").style.display= "flex";
        document.getElementById("notif-gagal").style.display = "none";  
    }else {
        document.getElementById("notif-gagal").style.display = "flex";  
        document.getElementById("notif-sukses").style.display = "none";  
    }
    document.getElementById("modalNotifikasi").style.display = "flex";
}

function tutupNotifikasi(){
    document.getElementById("modalNotifikasi").style.display = "none";
}
function keluarAkun(event){
    event.preventDefault();
    let yakin = confirm("Yakin ingin keluar dari Dompet Sakumu");
    if (yakin){
        localStorage.removeItem("sakumu_user_aktif");
        window.location.href ="login.html";
    }
}

function ambilIkonKategori(kategori) {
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

function tampilkanRiwayat() {
    const tempatTransaksi = document.getElementById("isiRiwayat");

    if (dataTransaksi !== null && usernameAktif !== null && tempatTransaksi !== null) {
        const daftar = JSON.parse(dataTransaksi);
        const pengeluaranUser = [];

        const tglOtomatis =
            String(hariIni.getDate()).padStart(2, "0") + "/" +
            String(hariIni.getMonth() + 1).padStart(2, "0") + "/" +
            hariIni.getFullYear();

        for (let i = 0; i < daftar.length; i++) {
            if (
                daftar[i].email.toLowerCase() === usernameAktif.toLowerCase() &&
                daftar[i].jenis === "pengeluaran"
            ) {
                pengeluaranUser.push(daftar[i]);
            }
        }

        if (pengeluaranUser.length > 0) {
            tempatTransaksi.innerHTML = "";
            pengeluaranUser.reverse();

            const batas = pengeluaranUser.length < 10 ? pengeluaranUser.length : 10;
            for (let i = 0; i < batas; i++) {
                const item = pengeluaranUser[i];
                const tgl = item.tanggal || tglOtomatis;
                const waktuTampil = item.jam ? tgl + " • " + item.jam : tgl;
                const kat = item.kategori || "Lainnya";
                const ikonKat = ambilIkonKategori(kat);
                const nom = Number(item.nominal).toLocaleString("id-ID");

                tempatTransaksi.innerHTML +=
                    "<tr>" +
                        '<td><img src="' + ikonKat + '" alt="' + kat + '" style="width: 22px; height: 22px; object-fit: contain; vertical-align: middle; margin-right: 8px;">' + waktuTampil + "</td>" +
                        "<td>" + item.keterangan + "</td>" +
                        "<td>" + kat + "</td>" +
                        "<td>-RP " + nom + "</td>" +
                    "</tr>";
            }
        }
    }
}

tampilkanRiwayat();

/* =====================================================================
   TAMBAHAN (kode di atas tidak diubah)
   - Pencatatan per bulan: total saldo/pemasukan/pengeluaran = bulan aktif
   - Login di bulan baru -> diarahkan ke halaman isi uang saku
   - Ikon dompet: >= Rp100.000 senyum, < Rp100.000 sedih
   - Notifikasi sukses (menyisakan uang sampai ganti bulan) dan
     notifikasi gagal (saldo habis sebelum ganti bulan)
   - Riwayat transaksi: seluruh catatan hari ini (tanpa batas 10 baris)
   ===================================================================== */
const SK_emailAktif = SK.email();
let SK_periode = null;
let SK_notifTampil = { sukses: false, gagal: false };

function SK_aturPeriode() {
    if (SK_emailAktif === null) return;

    if (SK.butuhIsiSaldo(SK_emailAktif)) {
        const periodeLama = SK.periodeAktif(SK_emailAktif);

        if (periodeLama !== null) {
            const hasilLama = SK.hitung(SK_emailAktif, periodeLama);
            if (hasilLama.adaPemasukan && hasilLama.saldo > 0) {
                localStorage.setItem("sakumu_notif_sukses_" + SK_emailAktif, periodeLama);
            }
        }

        window.location.replace("isi saldo.html");
        return;
    }

    SK_periode = SK.periodeAktif(SK_emailAktif);
    SK.setPeriodeAktif(SK_emailAktif, SK_periode);
}

function SK_escape(teks) {
    return String(teks === undefined || teks === null ? "" : teks)
        .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
}

function SK_tampilkanTotal() {
    const hasil = SK.hitung(SK_emailAktif, SK_periode);

    totalPemasukan = hasil.pemasukan;
    totalPengeluaran = hasil.pengeluaran;
    saldoSaatIni = hasil.saldo;

    document.getElementById("total-saldo").innerText = saldoSaatIni.toLocaleString("id-ID");
    document.getElementById("total-pemasukan").innerText = totalPemasukan.toLocaleString("id-ID");
    document.getElementById("total-pengeluaran").innerText = totalPengeluaran.toLocaleString("id-ID");
}

ekspresiDompet = function () {
    const gambarDompet = document.getElementById("ikon-saldo");

    if (saldoSaatIni < batasSaldo) {
        gambarDompet.src = "../assets/dompet sedih.png";
        gambarDompet.alt = "Saldo di bawah Rp100.000";
    } else {
        gambarDompet.src = "../assets/dompet senang.png";
        gambarDompet.alt = "Saldo aman";
    }
};

function SK_tampilkanRiwayatHariIni() {
    const tempat = document.getElementById("isiRiwayat");
    if (tempat === null) return;

    const tanggalHariIni =
        String(hariIni.getDate()).padStart(2, "0") + "/" +
        String(hariIni.getMonth() + 1).padStart(2, "0") + "/" +
        hariIni.getFullYear();

    const hariIniSaja = SK.semuaTransaksiUser(SK_emailAktif).filter(function (t) {
        return (t.tanggal || tanggalHariIni) === tanggalHariIni;
    });

    if (hariIniSaja.length === 0) {
        tempat.innerHTML = '<tr><td colspan="4" style="text-align: center;">Belum ada transaksi hari ini</td></tr>';
        return;
    }

    hariIniSaja.reverse();
    hariIniSaja.sort(function (a, b) {
        const jamA = a.jam || "00:00";
        const jamB = b.jam || "00:00";
        return jamA < jamB ? 1 : (jamA > jamB ? -1 : 0);
    });

    let html = "";
    for (let i = 0; i < hariIniSaja.length; i++) {
        const item = hariIniSaja[i];
        const masuk = item.jenis === "pemasukan";
        const kat = masuk ? "Pemasukan" : (item.kategori || "Lainnya");
        const ikon = masuk ? "../assets/pemasukan.png" : ambilIkonKategori(kat);
        const ket = item.keterangan || kat;
        const waktu = item.jam ? tanggalHariIni + " • " + item.jam : tanggalHariIni;
        const nom = Number(item.nominal).toLocaleString("id-ID");

        html +=
            "<tr>" +
                '<td><img src="' + ikon + '" alt="' + SK_escape(kat) + '" style="width: 22px; height: 22px; object-fit: contain; vertical-align: middle; margin-right: 8px;">' + waktu + "</td>" +
                "<td>" + SK_escape(ket) + "</td>" +
                "<td>" + SK_escape(kat) + "</td>" +
                '<td class="' + (masuk ? "nominal-masuk" : "nominal-keluar") + '">' + (masuk ? "+RP " : "-RP ") + nom + "</td>" +
            "</tr>";
    }
    tempat.innerHTML = html;
}

/* ---------- notifikasi ---------- */
function SK_statusNotif() {
    const hasil = SK.hitung(SK_emailAktif, SK_periode);
    const periodeSukses = localStorage.getItem("sakumu_notif_sukses_" + SK_emailAktif);
    const gagal = hasil.adaPemasukan && hasil.saldo <= 0;
    const gagalSudahDilihat =
        localStorage.getItem("sakumu_notif_gagal_dilihat_" + SK_emailAktif) === SK_periode;

    return {
        periodeSukses: periodeSukses,
        gagal: gagal,
        gagalBelumDilihat: gagal && !gagalSudahDilihat
    };
}

function SK_perbaruiBadge() {
    const badge = document.getElementById("badge-notif");
    if (badge === null) return;

    const status = SK_statusNotif();
    badge.style.display = (status.periodeSukses !== null || status.gagalBelumDilihat) ? "flex" : "none";
}

function SK_isiPeriodeNotif(idKartu, periode) {
    const kartu = document.getElementById(idKartu);
    let penanda = kartu.querySelector(".notif-periode");

    if (penanda === null) {
        penanda = document.createElement("p");
        penanda.className = "notif-periode";
        penanda.style.fontWeight = "bold";
        kartu.appendChild(penanda);
    }
    penanda.innerText = "Periode " + periode;
}

function SK_bukaModalNotif() {
    const status = SK_statusNotif();

    if (status.periodeSukses === null && !status.gagal) {
        return false;
    }

    const kartuSukses = document.getElementById("notif-sukses");
    const kartuGagal = document.getElementById("notif-gagal");

    SK_notifTampil.sukses = status.periodeSukses !== null;
    SK_notifTampil.gagal = status.gagal;

    kartuSukses.style.display = SK_notifTampil.sukses ? "flex" : "none";
    kartuGagal.style.display = SK_notifTampil.gagal ? "flex" : "none";

    if (SK_notifTampil.sukses) SK_isiPeriodeNotif("notif-sukses", status.periodeSukses);
    if (SK_notifTampil.gagal) SK_isiPeriodeNotif("notif-gagal", SK_periode);

    document.getElementById("modalNotifikasi").style.display = "flex";
    return true;
}

bukaNotifikasi = function () {
    if (!SK_bukaModalNotif()) {
        alert("Belum ada notifikasi baru.");
    }
};

tutupNotifikasi = function () {
    document.getElementById("modalNotifikasi").style.display = "none";

    if (SK_notifTampil.sukses) {
        localStorage.removeItem("sakumu_notif_sukses_" + SK_emailAktif);
    }
    if (SK_notifTampil.gagal) {
        localStorage.setItem("sakumu_notif_gagal_dilihat_" + SK_emailAktif, SK_periode);
    }
    SK_notifTampil = { sukses: false, gagal: false };
    SK_perbaruiBadge();
};

/* ---------- jalankan ---------- */
SK_aturPeriode();

if (SK_periode !== null) {
    SK_tampilkanTotal();
    ekspresiDompet();
    SK_tampilkanRiwayatHariIni();
    SK_perbaruiBadge();

    const statusAwal = SK_statusNotif();
    if (statusAwal.periodeSukses !== null || statusAwal.gagalBelumDilihat) {
        SK_bukaModalNotif();
    }
}
