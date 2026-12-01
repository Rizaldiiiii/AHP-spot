import './bootstrap';
import Alpine from 'alpinejs';

/**
 * Kamus tampilan sel kebalikan (1/n) untuk matriks perbandingan berpasangan.
 * Catatan arsitektur (AGENTS-AHP-Spot.md §3):
 * TIDAK ADA rumus bobot, lambda maks, CI, CR, atau skor akhir di JavaScript.
 * Seluruh perhitungan AHP dijalankan semata-mata oleh AhpCalculator di server.
 */
const PETA_KEBALIKAN = {
    '1': { pecahan: '1', desimal: '1,0000' },
    '2': { pecahan: '1/2', desimal: '0,5000' },
    '3': { pecahan: '1/3', desimal: '0,3333' },
    '4': { pecahan: '1/4', desimal: '0,2500' },
    '5': { pecahan: '1/5', desimal: '0,2000' },
    '6': { pecahan: '1/6', desimal: '0,1667' },
    '7': { pecahan: '1/7', desimal: '0,1429' },
    '8': { pecahan: '1/8', desimal: '0,1250' },
    '9': { pecahan: '1/9', desimal: '0,1111' },
    '1/2': { pecahan: '2', desimal: '2,0000' },
    '1/3': { pecahan: '3', desimal: '3,0000' },
    '1/4': { pecahan: '4', desimal: '4,0000' },
    '1/5': { pecahan: '5', desimal: '5,0000' },
    '1/6': { pecahan: '6', desimal: '6,0000' },
    '1/7': { pecahan: '7', desimal: '7,0000' },
    '1/8': { pecahan: '8', desimal: '8,0000' },
    '1/9': { pecahan: '9', desimal: '9,0000' },
};

function klonData(obj) {
    return JSON.parse(JSON.stringify(obj));
}

function normalisasiMatriksSegitigaAtas(ukuran, sumber) {
    const hasil = [];
    for (let i = 0; i < ukuran; i++) {
        hasil[i] = [];
        for (let j = 0; j < ukuran; j++) {
            if (j > i) {
                const nilaiMentah = sumber && sumber[i] && sumber[i][j] !== undefined && sumber[i][j] !== null
                    ? String(sumber[i][j]).trim()
                    : '1';
                hasil[i][j] = PETA_KEBALIKAN[nilaiMentah] ? nilaiMentah : '1';
            } else {
                hasil[i][j] = '';
            }
        }
    }
    return hasil;
}

Alpine.data('ahpSpotApp', (konfigurasi) => ({
    uidCounter: 1,
    kriteria: [],
    alternatif: [],
    matriksKriteria: [],
    matriksAlternatif: [],

    dataContoh: konfigurasi.dataContoh,
    dataReset: konfigurasi.dataReset,
    pilihanSaaty: konfigurasi.pilihanSaaty || [],
    adaHasilAwal: Boolean(konfigurasi.adaHasil),
    tampilkanHasilServer: Boolean(konfigurasi.adaHasil),
    sudahDiubah: false,
    sudahDiubahSejakHitung: false,
    sedangMenghitung: false,
    bukaDetail: false,
    pesanBatasKriteria: '',
    pesanBatasAlternatif: '',
    galatKlien: {},
    galatServer: konfigurasi.galatServer || {},

    modalKonfirmasi: {
        terbuka: false,
        jenis: null, // 'reset' | 'contoh'
        judul: '',
        pesan: '',
        labelKonfirmasi: '',
    },

    init() {
        this.terapkanData(konfigurasi.isianAwal, false);

        // Bila halaman dirender setelah POST /hitung, gulir halus ke bagian Hasil
        if (this.adaHasilAwal) {
            this.$nextTick(() => {
                const target = document.getElementById('bagian-hasil');
                if (target) {
                    const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    target.scrollIntoView({ behavior: kurangiGerak ? 'auto' : 'smooth', block: 'start' });
                }
            });
        }
    },

    buatUid() {
        return 'item_' + (this.uidCounter++);
    },

    terapkanData(paket, tandaiDiubah = true) {
        const sumber = klonData(paket);
        const daftarKrit = Array.isArray(sumber.kriteria) ? sumber.kriteria : [];
        const daftarAlt = Array.isArray(sumber.alternatif) ? sumber.alternatif : [];

        this.kriteria = daftarKrit.map((k) => ({
            uid: this.buatUid(),
            nama: k.nama ?? '',
            jenis: k.jenis === 'cost' ? 'cost' : 'benefit',
        }));

        this.alternatif = daftarAlt.map((a) => ({
            uid: this.buatUid(),
            nama: a.nama ?? '',
        }));

        const n = this.kriteria.length;
        const m = this.alternatif.length;

        this.matriksKriteria = normalisasiMatriksSegitigaAtas(n, sumber.matriks_kriteria || {});
        this.matriksAlternatif = [];
        for (let k = 0; k < n; k++) {
            const sumberAlt = sumber.matriks_alternatif && sumber.matriks_alternatif[k]
                ? sumber.matriks_alternatif[k]
                : {};
            this.matriksAlternatif[k] = normalisasiMatriksSegitigaAtas(m, sumberAlt);
        }

        this.pesanBatasKriteria = '';
        this.pesanBatasAlternatif = '';
        this.galatKlien = {};

        if (tandaiDiubah) {
            this.tandaiPerubahan();
        }
    },

    tandaiPerubahan(kunciGalatServer = null) {
        this.sudahDiubah = true;
        if (this.tampilkanHasilServer) {
            this.sudahDiubahSejakHitung = true;
        }
        if (kunciGalatServer && this.galatServer[kunciGalatServer]) {
            delete this.galatServer[kunciGalatServer];
        }
    },

    pesanGalatServer(kunci) {
        const daftar = this.galatServer?.[kunci];
        return Array.isArray(daftar) && daftar.length > 0 ? daftar[0] : '';
    },

    kodeKriteria(idx) {
        return 'C' + (idx + 1);
    },

    kodeAlternatif(idx) {
        return 'A' + (idx + 1);
    },

    labelLengkapKriteria(idx) {
        const k = this.kriteria[idx];
        if (!k) return 'C' + (idx + 1);
        const nama = (k.nama || '').trim();
        return nama ? `C${idx + 1} ${nama}` : `C${idx + 1} (Belum diberi nama)`;
    },

    labelLengkapAlternatif(idx) {
        const a = this.alternatif[idx];
        if (!a) return 'A' + (idx + 1);
        const nama = (a.nama || '').trim();
        return nama ? `A${idx + 1} ${nama}` : `A${idx + 1} (Belum diberi nama)`;
    },

    keteranganJenis(jenis) {
        return jenis === 'cost'
            ? 'Cost — beban/biaya lebih rendah lebih disukai'
            : 'Benefit — nilai/manfaat lebih tinggi lebih disukai';
    },

    infoKebalikanKriteria(baris, kolom) {
        const nilaiAtas = this.matriksKriteria[kolom]?.[baris] || '1';
        return PETA_KEBALIKAN[nilaiAtas] || { pecahan: '1', desimal: '1,0000' };
    },

    infoKebalikanAlternatif(kIdx, baris, kolom) {
        const nilaiAtas = this.matriksAlternatif[kIdx]?.[kolom]?.[baris] || '1';
        return PETA_KEBALIKAN[nilaiAtas] || { pecahan: '1', desimal: '1,0000' };
    },

    tambahKriteria() {
        if (this.kriteria.length >= 10) {
            this.pesanBatasKriteria = 'Batas maksimal 10 kriteria telah tercapai.';
            return;
        }
        this.pesanBatasKriteria = '';

        const nLama = this.kriteria.length;
        const m = this.alternatif.length;

        this.kriteria.push({
            uid: this.buatUid(),
            nama: '',
            jenis: 'benefit',
        });

        for (let i = 0; i < nLama; i++) {
            this.matriksKriteria[i].push('1');
        }
        const barisBaru = new Array(nLama + 1).fill('');
        this.matriksKriteria.push(barisBaru);

        this.matriksAlternatif.push(normalisasiMatriksSegitigaAtas(m, {}));
        this.tandaiPerubahan();
    },

    hapusKriteria(idx) {
        if (this.kriteria.length <= 2) {
            this.pesanBatasKriteria = 'Jumlah kriteria minimal 2, tidak dapat dikurangi lagi.';
            return;
        }
        this.pesanBatasKriteria = '';

        this.kriteria.splice(idx, 1);
        this.matriksAlternatif.splice(idx, 1);

        this.matriksKriteria.splice(idx, 1);
        for (let i = 0; i < this.matriksKriteria.length; i++) {
            this.matriksKriteria[i].splice(idx, 1);
        }

        this.tandaiPerubahan();
    },

    tambahAlternatif() {
        if (this.alternatif.length >= 6) {
            this.pesanBatasAlternatif = 'Batas maksimal 6 alternatif telah tercapai.';
            return;
        }
        this.pesanBatasAlternatif = '';

        const mLama = this.alternatif.length;
        this.alternatif.push({
            uid: this.buatUid(),
            nama: '',
        });

        for (let k = 0; k < this.matriksAlternatif.length; k++) {
            for (let i = 0; i < mLama; i++) {
                this.matriksAlternatif[k][i].push('1');
            }
            this.matriksAlternatif[k].push(new Array(mLama + 1).fill(''));
        }

        this.tandaiPerubahan();
    },

    hapusAlternatif(idx) {
        if (this.alternatif.length <= 2) {
            this.pesanBatasAlternatif = 'Jumlah alternatif minimal 2, tidak dapat dikurangi lagi.';
            return;
        }
        this.pesanBatasAlternatif = '';

        this.alternatif.splice(idx, 1);
        for (let k = 0; k < this.matriksAlternatif.length; k++) {
            this.matriksAlternatif[k].splice(idx, 1);
            for (let i = 0; i < this.matriksAlternatif[k].length; i++) {
                this.matriksAlternatif[k][i].splice(idx, 1);
            }
        }

        this.tandaiPerubahan();
    },

    cekDuplikatAlternatif(idx) {
        const namaSaatIni = (this.alternatif[idx]?.nama || '').trim().toLowerCase();
        if (!namaSaatIni) return '';
        for (let i = 0; i < this.alternatif.length; i++) {
            if (i !== idx && (this.alternatif[i]?.nama || '').trim().toLowerCase() === namaSaatIni) {
                return `Nama alternatif A${idx + 1} sama dengan A${i + 1}. Gunakan nama yang unik.`;
            }
        }
        return '';
    },

    mintaKonfirmasiContoh() {
        if (!this.sudahDiubah && !this.adaHasilAwal) {
            this.terapkanData(this.dataContoh, false);
            return;
        }

        this.modalKonfirmasi = {
            terbuka: true,
            jenis: 'contoh',
            judul: 'Muat Ulang Data Contoh?',
            pesan: 'Seluruh kriteria, alternatif, dan perbandingan yang sedang Anda isi akan digantikan dengan data contoh 6 kriteria dan 4 alternatif lokasi rumah makan.',
            labelKonfirmasi: 'Ya, Muat Data Contoh',
        };
    },

    mintaKonfirmasiReset() {
        this.modalKonfirmasi = {
            terbuka: true,
            jenis: 'reset',
            judul: 'Reset Seluruh Isian?',
            pesan: 'Seluruh isian akan dikosongkan kembali ke jumlah minimum (2 kriteria dan 2 alternatif kosong). Anda tetap dapat menekan "Muat data contoh" kapan saja.',
            labelKonfirmasi: 'Ya, Reset Form',
        };
    },

    jalankanKonfirmasi() {
        const jenis = this.modalKonfirmasi.jenis;
        this.tutupModal();

        if (jenis === 'reset') {
            this.terapkanData(this.dataReset, false);
            this.tampilkanHasilServer = false;
            this.sudahDiubah = true;
            this.sudahDiubahSejakHitung = false;
        } else if (jenis === 'contoh') {
            this.terapkanData(this.dataContoh, false);
            this.tampilkanHasilServer = false;
            this.sudahDiubah = false;
            this.sudahDiubahSejakHitung = false;
        }
    },

    tutupModal() {
        this.modalKonfirmasi.terbuka = false;
    },

    saatSubmitForm(event) {
        // Validasi umpan balik cepat di klien sebagai pelengkap; validasi otoritatif tetap di HitungRequest server.
        const galat = {};
        let fokusPertama = null;

        this.kriteria.forEach((k, idx) => {
            if (!(k.nama || '').trim()) {
                galat[`kriteria_${idx}`] = `Nama kriteria C${idx + 1} wajib diisi dan tidak boleh kosong.`;
                if (!fokusPertama) fokusPertama = `kriteria-nama-${idx}`;
            }
        });

        const terlihat = {};
        this.alternatif.forEach((a, idx) => {
            const bersih = (a.nama || '').trim();
            if (!bersih) {
                galat[`alternatif_${idx}`] = `Nama alternatif A${idx + 1} wajib diisi dan tidak boleh kosong.`;
                if (!fokusPertama) fokusPertama = `alternatif-nama-${idx}`;
            } else {
                const kunci = bersih.toLowerCase();
                if (terlihat[kunci] !== undefined) {
                    galat[`alternatif_${idx}`] = `Nama alternatif A${idx + 1} ("${bersih}") sama dengan A${terlihat[kunci] + 1}. Nama harus unik.`;
                    if (!fokusPertama) fokusPertama = `alternatif-nama-${idx}`;
                } else {
                    terlihat[kunci] = idx;
                }
            }
        });

        this.galatKlien = galat;

        if (Object.keys(galat).length > 0) {
            event.preventDefault();
            if (fokusPertama) {
                const el = document.getElementById(fokusPertama);
                if (el) el.focus();
            }
            return;
        }

        this.sedangMenghitung = true;
    },
}));

window.Alpine = Alpine;
Alpine.start();
