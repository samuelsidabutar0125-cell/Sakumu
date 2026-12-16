/* =====================================================================
   FILE BARU (tambahan): logika periode bulanan Sakumu.
   Dipakai bersama oleh dashboard, isi saldo, riwayat, kategori, login.
   Semua nama diawali "SK" agar tidak bentrok dengan kode lama.
   ===================================================================== */
const SK_NAMA_BULAN = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
];

const SK = {
    namaBulan: SK_NAMA_BULAN,

    email: function () {
        const e = localStorage.getItem("sakumu_user_aktif");
        return e ? e.toLowerCase() : null;
    },

    /* "Bulan : Desember 2026" atau "Desember 2026" -> "Desember 2026" */
    bersihkan: function (teks) {
        return (teks || "").replace("Bulan : ", "").trim();
    },

    /* "Desember 2026" -> angka urut (tahun*12 + bulan) agar mudah dibandingkan */
    indeks: function (teks) {
        const bagian = SK.bersihkan(teks).split(" ");
        const bln = SK_NAMA_BULAN.indexOf(bagian[0]);
        const thn = Number(bagian[1]);
        if (bln < 0 || isNaN(thn)) return null;
        return thn * 12 + bln;
    },

    dariIndeks: function (idx) {
        return SK_NAMA_BULAN[idx % 12] + " " + Math.floor(idx / 12);
    },

    indeksSekarang: function () {
        const d = new Date();
        return d.getFullYear() * 12 + d.getMonth();
    },

    semuaTransaksiUser: function (email) {
        const data = localStorage.getItem("sakumu_transaksi");
        const hasil = [];
        if (data === null || !email) return hasil;
        const semua = JSON.parse(data);
        for (let i = 0; i < semua.length; i++) {
            if ((semua[i].email || "").toLowerCase() === email) hasil.push(semua[i]);
        }
        return hasil;
    },

    /* Periode aktif milik user: dari penyimpanan, atau (data lama) dari pemasukan terbaru */
    periodeAktif: function (email) {
        if (!email) return null;
        const tersimpan = localStorage.getItem("sakumu_periode_aktif_" + email);
        if (tersimpan) return SK.bersihkan(tersimpan);

        const trx = SK.semuaTransaksiUser(email);
        let terbesar = null;
        for (let i = 0; i < trx.length; i++) {
            if (trx[i].jenis === "pemasukan" && trx[i].bulan) {
                const idx = SK.indeks(trx[i].bulan);
                if (idx !== null && (terbesar === null || idx > terbesar)) terbesar = idx;
            }
        }
        return terbesar === null ? null : SK.dariIndeks(terbesar);
    },

    setPeriodeAktif: function (email, teksBulan) {
        const bersih = SK.bersihkan(teksBulan);
        localStorage.setItem("sakumu_periode_aktif_" + email, bersih);
        /* kategori.js membaca kunci ini saat menyimpan pengeluaran */
        localStorage.setItem("sakumu_bulan_aktif", "Bulan : " + bersih);
    },

    /* true = user perlu mengisi uang saku (pertama daftar / login di bulan baru) */
    butuhIsiSaldo: function (email) {
        const periode = SK.periodeAktif(email);
        if (periode === null) return true;
        const idx = SK.indeks(periode);
        return idx === null || SK.indeksSekarang() > idx;
    },

    /* total pemasukan, pengeluaran, saldo untuk satu periode */
    hitung: function (email, periode) {
        const trx = SK.semuaTransaksiUser(email);
        let masuk = 0, keluar = 0, adaPemasukan = false;
        for (let i = 0; i < trx.length; i++) {
            const bulanItem = SK.bersihkan(trx[i].bulan || periode);
            if (bulanItem !== SK.bersihkan(periode)) continue;
            if (trx[i].jenis === "pemasukan") { masuk += Number(trx[i].nominal); adaPemasukan = true; }
            else if (trx[i].jenis === "pengeluaran") { keluar += Number(trx[i].nominal); }
        }
        return { pemasukan: masuk, pengeluaran: keluar, saldo: masuk - keluar, adaPemasukan: adaPemasukan };
    },

    /* bulan & tahun mulai daftar/mencatat (untuk pilihan di halaman riwayat) */
    indeksMulai: function (email) {
        let terkecil = SK.indeksSekarang();
        const data = localStorage.getItem("sakumu_pengguna_terdaftar");
        if (data !== null) {
            const daftar = JSON.parse(data);
            for (let i = 0; i < daftar.length; i++) {
                if (daftar[i].email.toLowerCase() === email && daftar[i].bulanDaftar) {
                    const idx = SK.indeks(daftar[i].bulanDaftar);
                    if (idx !== null && idx < terkecil) terkecil = idx;
                }
            }
        }
        const trx = SK.semuaTransaksiUser(email);
        for (let i = 0; i < trx.length; i++) {
            const idx = SK.indeks(trx[i].bulan || "");
            if (idx !== null && idx < terkecil) terkecil = idx;
        }
        return terkecil;
    }
};
