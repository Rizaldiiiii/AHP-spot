# PRD — Product Requirements Document

## AHP-Spot

**Nama aplikasi:** AHP-Spot
**Produk:** Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode Analytical Hierarchy Process (AHP), berbasis web
**Judul formal:** Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode Analytical Hierarchy Process (AHP)
**Pengguna:** siapa pun yang ingin menentukan lokasi usaha rumah makan terbaik — tanpa login, tanpa akun
**Stack yang ditetapkan:** Laravel + Blade + Tailwind CSS + Alpine.js
**Database:** MySQL via Laragon (dikonfigurasi seperti proyek Laravel Aldi yang lain; lihat §9 — v1 tidak memakai tabel domain)
**Desain yang ditetapkan:** Neo-Brutalism (lihat `NeoBrutalism-AHP-Spot.md` dan `Motion-AHP-Spot.md`)
**Status dokumen:** Draf v1.0 untuk pembangunan v1 (satu tahap, tidak ada Tahap 1–3)
**Bahasa dokumen dan UI:** Bahasa Indonesia
**Versi Laravel:** 12.74.0 — terverifikasi dengan `php artisan --version` di root `AHP-spot` pada 2026-11-30 (Laravel Installer terpisah: 5.25.3).

**Cara memakai dokumen ini:** Dokumen ini berdiri sendiri untuk urusan *apa* yang dibangun dan *mengapa*. Angka-angka acuan sudah ditulis lengkap di sini, sehingga pembaca tidak perlu membuka file Excel aslinya untuk memahami alasan tiap fungsi. File yang menyertainya adalah `blueprint-AHP-Spot.md` (cara membangunnya), `NeoBrutalism-AHP-Spot.md`, `Motion-AHP-Spot.md`, `AGENTS-AHP-Spot.md`, `DESIGN-AHP-Spot.md`, dan `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md` (bukti hitung manual). Bila ada hal yang tidak diatur di sini atau di file penyerta tersebut, ikuti spesifikasi yang diberikan bersama tugas — jangan mencari sumber produk lain di luar daftar itu.

> **Peringatan paling penting di dokumen ini, dibaca dulu sebelum membangun apa pun:** Sistem ini **bukan** penentu keuntungan rupiah. Tidak ada kriteria yang mengukur keuntungan rupiah secara langsung — keuntungan hanya diproksi lewat kriteria seperti biaya sewa yang lebih rendah, arus pengunjung, dan seterusnya. Sistem ini menghitung **preferensi lokasi** dari perbandingan berpasangan yang diisi pengguna, lalu memberi peringkat. Hasilnya adalah rekomendasi berdasarkan penilaian pengguna itu sendiri, bukan ramalan keuntungan dan bukan keputusan resmi siapa pun. Jangan pernah menampilkan skor seolah-olah itu jaminan keuntungan.

---

## 1. Ringkasan Produk

### 1.1 Masalah yang diselesaikan

Orang yang mau membuka usaha rumah makan harus memilih lokasi dari beberapa pilihan, dengan pertimbangan yang saling bertentangan: sewa murah tapi pengunjung sepi, ramai tapi pesaing banyak, mudah dijangkau tapi kurang terlihat. Tanpa cara yang terstruktur, pilihan itu hanya mengandalkan perasaan, dan alasannya tidak bisa dijelaskan ulang ke orang lain.

### 1.2 Solusi dalam satu kalimat

Satu halaman web tempat pengguna menulis kriteria dan alternatifnya sendiri, membandingkan semuanya berpasangan dengan skala Saaty 1–9, lalu langsung melihat bobot, uji konsistensi, skor akhir, peringkat, dan dokumentasi langkah perhitungannya — dalam versi ringkas dan versi detail.

### 1.3 Tujuan produk

1. Pengguna bisa menentukan lokasi terbaik dengan cara yang bisa dijelaskan, bukan hanya ditebak.
2. Pengguna memahami cara AHP bekerja dari dokumentasi perhitungannya, bukan hanya angka akhirnya.
3. Pengguna tahu kapan penilaiannya tidak konsisten (CR > 0,10) dan apa yang harus diperbaiki.
4. Siapa pun bisa memakai sistem ini tanpa login dan tanpa belajar dulu.

### 1.4 Bukan tujuan produk

- Bukan sistem ramalan keuntungan rupiah.
- Bukan sistem pemesanan, kasir, atau pengelolaan rumah makan.
- Bukan sistem penyimpanan riwayat perhitungan (v1 tidak menyimpan apa pun — lihat §9).
- Bukan sistem multi-pengguna, login, atau hak akses.
- Bukan pengganti survei lapangan, wawancara, atau observasi. Data contoh di sistem ini adalah data dummy (lihat §2).

---

## 2. Bukti Kebutuhan — dari Mana Setiap Fungsi Berasal

Sumber bukti utama adalah file Excel `Pemilihan_Rumah_Makan_Menggunakan_Perhitungan_AHP.xlsx` yang diunggah Aldi pada 2026-11-27, beserta audit dan perbaikan atas file itu.

**Isi Excel (data contoh, sudah diperbaiki):**

| Kode | Kriteria | Jenis |
|---|---|---|
| C1 | Biaya sewa | Cost |
| C2 | Arus pengunjung | Benefit |
| C3 | Aksesibilitas | Benefit |
| C4 | Tingkat persaingan | Cost |
| C5 | Visibilitas lokasi | Benefit |
| C6 | Fasilitas pendukung | Benefit |

| Kode | Alternatif |
|---|---|
| A1 | Tepi jalan raya kota |
| A2 | Dekat perkantoran |
| A3 | Dekat kampus |
| A4 | Dekat rumah sakit |

**Batasan bukti ini, ditulis jujur agar tidak dibesar-besarkan:**

- Semua angka awal di Excel adalah **data dummy** (tertulis di sheet Petunjuk) dan wajib diganti hasil wawancara/observasi bila dipakai untuk keputusan nyata. Sistem ini memakai data itu hanya sebagai **data contoh yang sudah terisi saat pertama dibuka**, supaya pengguna langsung melihat cara kerjanya.
- Audit Muse 2026-11-27 menemukan 7 matriks perbandingan di Excel semuanya resiprokal, diagonal 1, dan konsisten (CR kriteria 0,0332; CR alternatif 0,0045–0,0364), tetapi sheet Hasil-nya rusak dan sudah diperbaiki Aldi pada 2026-11-28 (terverifikasi: skor akhir benar). Bukti hitung manual lengkap ada di `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md`.
- **Skor akhir yang benar dari data contoh** (metode normalisasi kolom + rata-rata baris, sama dengan Excel): A2 Dekat perkantoran **0,3157** (peringkat 1), A3 Dekat kampus **0,2725** (2), A1 Tepi jalan raya kota **0,2494** (3), A4 Dekat rumah sakit **0,1623** (4). Bobot kriteria: C1 0,3655, C2 0,2116, C3 0,1678, C5 0,1151, C4 0,0823, C6 0,0577. Sistem yang dibangun **wajib** menghasilkan angka yang sama bila diisi data contoh ini — ini adalah uji penerimaan paling penting (lihat KF-05 dan §10).
- Untuk kriteria cost (C1, C4), perbandingan dibuat berdasarkan preferensi: lokasi yang lebih murah / lebih sedikit pesaing mendapat nilai preferensi lebih tinggi. Jangan memasukkan angka biaya mentah langsung sebagai bobot AHP.

---

## 3. Pengguna dan Cara Pakai

Satu peran saja: **Pengguna (publik, tanpa login)**. Semua orang bisa membuka, mengisi, menghitung, dan membaca dokumentasi. Tidak ada peran lain, tidak ada halaman admin, tidak ada pembatasan berdasarkan siapa yang membuka.

Cara pakai normal (alur bahagia): buka satu halaman → lihat data contoh sudah terisi → ubah nama/jenis kriteria dan nama alternatif bila perlu, tambah/kurangi sampai jumlah yang diinginkan → isi perbandingan berpasangan skala 1–9 → tekan Hitung → lihat bobot, CR, skor akhir, dan peringkat → buka dokumentasi perhitungan (ringkas dulu, detail bila mau) → ubah perbandingan bila CR tidak konsisten dan hitung ulang.

---

## 4. Metode AHP yang Dipakai — Konvensional, Saaty 1–9

Sistem ini memakai **AHP konvensional** (Analytical Hierarchy Process, Saaty), tanpa varian lain. Tidak ada Fuzzy AHP, tidak ada SAW, tidak ada TOPSIS.

- **Skala perbandingan:** Saaty 1–9. Nilai 1 = sama penting, 9 = mutlak lebih penting. Nilai kebalikannya diisi otomatis sebagai 1/n (misalnya bila A dibanding B = 3, maka B dibanding A = 1/3). Diagonal matriks selalu 1.
- **Bobot prioritas:** pendekatan normalisasi kolom lalu rata-rata baris (aproksimasi vektor eigen) — sama seperti Excel dan dokumen hitung manual. Bobot dihitung dengan cara yang sama untuk matriks kriteria dan matriks alternatif.
- **Uji konsistensi:** λ maks = Σ (jumlah kolom × bobot); CI = (λ maks − n) / (n − 1); CR = CI / RI. Konsisten bila **CR ≤ 0,10**. Bila CR > 0,10, pengguna **diblokir** lanjut ke hasil dan diberi peringatan (lihat KF-06).
- **Tabel RI (Saaty) yang dipakai sistem** — wajib sama persis di PRD, blueprint, dan kode:

| n | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 |
|---|---|---|---|---|---|---|---|---|---|---|
| RI | 0 | 0 | 0,58 | 0,90 | 1,12 | 1,24 | 1,32 | 1,41 | 1,45 | 1,49 |

- **Kasus khusus n = 2:** RI = 0 sehingga CR tidak terdefinisi. Sistem menganggap matriks 2×2 **selalu konsisten** (CR ditampilkan 0,0000) dan tidak memblokir. Ini bukan pengecualian diam-diam — tampilkan keterangan itu di samping nilai CR bila n = 2.
- **Agregasi skor akhir:** skor alternatif = Σ (bobot kriteria × bobot lokal alternatif pada kriteria itu). Peringkat diurutkan dari skor tertinggi. Tidak ada pembulatan yang mengubah peringkat: tampilkan 4 desimal, hitung dengan presisi penuh di balik layar.
- **Jenis kriteria (Cost/Benefit):** jenis hanya dicatat sebagai informasi dan dipakai di dokumentasi perhitungan (menjelaskan arah preferensi). Perbandingan berpasangan sendiri sudah dibuat berdasarkan preferensi (lebih murah / lebih sedikit pesaing = lebih diprioritaskan), jadi tidak ada rumus inversi tambahan di dalam perhitungan. Jangan menambahkan rumus cost/benefit lain di luar yang tertulis di sini.

---

## 5. Daftar Fitur (KF)

### KF-01 — Kelola kriteria (nama + jenis Cost/Benefit)

Pengguna menulis nama kriteria di textbox dan memilih jenisnya dari dropdown **Cost** atau **Benefit**. Jumlah kriteria **minimal 2, maksimal 10**. Default saat pertama dibuka: 6 kriteria dari data contoh (§2). Menambah kriteria menambah satu kolom di matriks kriteria dan satu matriks alternatif baru (satu per kriteria). Menghapus kriteria menghapus kolom dan matriksnya, dan menghapus perbandingan yang terkait.

Kriteria penerimaan: nama kriteria tidak boleh kosong; jenis wajib dipilih; jumlah di luar 2–10 ditolak dengan pesan yang jelas; perubahan nama langsung tercermin di semua label matriks dan hasil tanpa perlu muat ulang halaman secara manual (bila memakai Alpine.js, perbarui state-nya).

### KF-02 — Kelola alternatif (nama)

Pengguna menulis nama alternatif di textbox. Jumlah alternatif **minimal 2, maksimal 6**. Default saat pertama dibuka: 4 alternatif dari data contoh (§2). Menambah alternatif menambah satu baris/kolom di setiap matriks alternatif. Menghapus alternatif menghapus baris/kolomnya di semua matriks alternatif.

Kriteria penerimaan: nama alternatif tidak boleh kosong; jumlah di luar 2–6 ditolak dengan pesan yang jelas; nama yang sama persis dengan alternatif lain ditolak (supaya label matriks tidak ambigu).

### KF-03 — Perbandingan berpasangan kriteria (Saaty 1–9)

Matriks n×n untuk kriteria, n = jumlah kriteria saat itu. Sel di atas diagonal diisi pengguna lewat dropdown skala Saaty 1–9 (pilihan: 1, 2, 3, 4, 5, 6, 7, 8, 9). Sel di bawah diagonal terisi otomatis sebagai kebalikan (1/n) dan tidak bisa diubah langsung. Diagonal selalu 1 dan tidak bisa diubah.

Kriteria penerimaan: semua sel atas diagonal wajib terisi sebelum Hitung; nilai di luar 1–9 tidak bisa dimasukkan; perubahan satu sel langsung memperbarui kebalikannya.

### KF-04 — Perbandingan berpasangan alternatif per kriteria

Untuk setiap kriteria, satu matriks m×m untuk alternatif, m = jumlah alternatif saat itu. Aturannya sama seperti KF-03: dropdown Saaty 1–9 di atas diagonal, kebalikan otomatis, diagonal 1. Judul tiap matriks menyebut nama kriterianya, supaya pengguna tidak tertukar.

Kriteria penerimaan: sama seperti KF-03, berlaku untuk setiap matriks; matriks yang belum lengkap membuat tombol Hitung menampilkan pesan matriks mana yang belum lengkap.

### KF-05 — Hitung bobot, konsistensi, skor akhir, dan peringkat

Satu tombol **Hitung** menghitung semuanya dengan metode §4: bobot kriteria, bobot lokal alternatif per kriteria, λ maks, CI, CR tiap matriks, skor akhir, dan peringkat. Hasil ditampilkan di bagian Hasil di halaman yang sama.

Kriteria penerimaan (paling penting): bila diisi data contoh §2 tanpa diubah, hasilnya **harus persis** A2 0,3157 (1), A3 0,2725 (2), A1 0,2494 (3), A4 0,1623 (4), dengan bobot kriteria dan CR yang sama seperti §2. Selisih pembulatan tampilan maksimal 0,0001. Bila tidak sama, itu bug — bukan perbedaan metode.

### KF-06 — Blokir bila CR > 0,10 + peringatan

Setelah Hitung, sistem memeriksa CR matriks kriteria dan semua matriks alternatif. Bila **satu saja** CR > 0,10, bagian Hasil (skor akhir dan peringkat) **tidak ditampilkan** dan diganti peringatan yang menyebut matriks mana yang tidak konsisten dan nilai CR-nya. Bobot dan rincian konsistensi tetap boleh ditampilkan supaya pengguna bisa melihat letak masalahnya. Pengguna memperbaiki perbandingan yang bersangkutan lalu menekan Hitung lagi.

Kriteria penerimaan: CR = 0,10 persis masih lolos (batasnya ≤ 0,10); CR = 0,1001 sudah diblokir; peringatan menyebut nama matriks dan nilai CR-nya, bukan hanya "tidak konsisten" secara umum. Pengecualian n = 2 di §4 berlaku di sini.

### KF-07 — Tampilkan skor akhir dan peringkat

Bila semua CR ≤ 0,10, tampilkan tabel skor akhir (alternatif, skor 4 desimal, peringkat) dengan peringkat 1 ditandai paling jelas sebagai rekomendasi. Tampilkan juga bobot kriteria terurut dari terbesar, supaya alasan peringkatnya terbaca.

Kriteria penerimaan: peringkat tidak ada yang seri kecuali skornya benar-benar sama sampai 4 desimal; bila seri, tampilkan peringkat yang sama dan beri keterangan.

### KF-08 — Dokumentasi perhitungan versi ringkas

Di halaman Hasil, tampilkan versi ringkas: langkah-langkah dalam 5–7 baris (matriks → normalisasi → bobot → λ maks/CI/CR → agregasi → peringkat), beserta bobot kriteria, status konsistensi tiap matriks, skor akhir, dan peringkat. Versi ini harus bisa dipahami sekali baca tanpa membuka versi detail.

Kriteria penerimaan: versi ringkas tidak memangkas angka kunci (bobot, CR, skor akhir semua ada); bahasa Indonesia yang sederhana; tidak ada istilah yang dipakai tanpa dijelaskan singkat.

### KF-09 — Dokumentasi perhitungan versi detail (tombol spill)

Di halaman Hasil yang sama, sediakan tombol untuk membuka (spill/expand) versi detail. Versi detail menampilkan, untuk setiap matriks: matriks awal, jumlah kolom, matriks ternormalisasi, bobot (rata-rata baris), dan perhitungan λ maks, CI, CR langkah demi langkah — lalu agregasi skor akhir per alternatif suku demi suku, persis seperti `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md`.

Kriteria penerimaan: tombolnya jelas (misalnya "Lihat perhitungan detail"), versi detail tertutup secara default supaya halaman tidak penuh; angka di versi detail sama persis dengan angka di versi ringkas dan di tabel hasil; bila pengguna mengubah input dan menghitung ulang, versi detail ikut berubah.

### KF-10 — Muat data contoh dan reset

Sediakan tombol **Muat data contoh** (mengembalikan semua isian ke data contoh §2) dan **Reset** (mengosongkan ke jumlah minimum: 2 kriteria dan 2 alternatif kosong, atau kembali ke data contoh — pilih satu dan tulis pilihannya di blueprint; jangan menyediakan dua tombol reset yang membingungkan). Sebelum reset yang menghapus isian pengguna, minta konfirmasi.

Kriteria penerimaan: setelah Muat data contoh dan Hitung, hasilnya sama seperti KF-05; reset tidak menghapus data contoh itu sendiri (tombol Muat data contoh selalu bisa mengembalikannya).

---

## 6. Bukan Fitur (di Luar Lingkup v1)

- Login, akun, peran, dan hak akses.
- Menyimpan riwayat perhitungan, membagikan tautan hasil, atau mengekspor PDF/Excel.
- Mengimpor file Excel.
- Membandingkan dua skenario (what-if) berdampingan.
- Kriteria atau alternatif dari data eksternal (API, peta, dan sejenisnya).
- Notifikasi, email, dan pengingat.
- Mode gelap (dark mode). Tema hanya light neo-brutalism.

Bila salah satu di atas diminta nanti, itu versi berikutnya — jangan diselipkan diam-diam ke v1.

---

## 7. Alur Halaman — Satu Halaman Panjang

Satu halaman saja (`/`), dibaca dari atas ke bawah:

1. **Header** — nama AHP-Spot, satu kalimat tujuan, dan tombol Muat data contoh / Reset.
2. **Bagian 1: Kriteria** — daftar kriteria (KF-01) dengan tombol tambah/hapus.
3. **Bagian 2: Alternatif** — daftar alternatif (KF-02) dengan tombol tambah/hapus.
4. **Bagian 3: Perbandingan kriteria** — matriks KF-03.
5. **Bagian 4: Perbandingan alternatif** — matriks KF-04, satu per kriteria.
6. **Tombol Hitung** — menempel di posisi yang mudah dijangkau setelah Bagian 4 (dan diulang secukupnya di dekat Hasil bila halaman panjang).
7. **Bagian 5: Hasil** — bobot, status konsistensi, skor akhir dan peringkat (KF-05, KF-06, KF-07), lalu dokumentasi ringkas (KF-08) dan tombol spill ke dokumentasi detail (KF-09).

Tidak ada halaman lain. Tidak ada navigasi antar-halaman. Anchor/jangkar di dalam halaman boleh dipakai untuk lompat ke bagian Hasil.

---

## 8. Validasi dan Pesan Kesalahan

- Nama kriteria/alternatif kosong → pesan inline di field-nya, Hitung tidak jalan.
- Nama alternatif sama persis → pesan inline, Hitung tidak jalan.
- Jumlah kriteria di luar 2–10 atau alternatif di luar 2–6 → tombol tambah/hapus dinonaktifkan di batasnya, dengan keterangan batasnya.
- Matriks belum lengkap → Hitung menampilkan pesan matriks mana yang belum lengkap.
- CR > 0,10 → peringatan KF-06, Hasil diblokir.
- Semua pesan dalam Bahasa Indonesia, menyebut nama field/matriks yang bermasalah, dan tidak memakai kode kesalahan teknis.

---

## 9. Data dan Penyimpanan

**Keputusan (dari jawaban Aldi):** database boleh diadakan bila perlu, tetapi jangan menambah fitur yang ribet. Keputusan untuk v1: **MySQL via Laragon dikonfigurasi** (`.env` seperti proyek Laravel Aldi yang lain), tetapi **tidak ada tabel domain di v1** — tidak ada tabel kriteria, alternatif, atau riwayat perhitungan, dan tidak ada migrasi domain.

Alasannya: perhitungan ini sekali jalan dan sekali pakai — pengguna mengisi, menghitung, membaca, lalu selesai. Menyimpan isian ke database tidak menambah nilai di v1, hanya menambah migrasi, model, dan pengujian. Data isian hidup di form/session selama halaman dipakai; menutup atau memuat ulang halaman berarti memulai dari data contoh lagi (atau dari isian yang masih ada di session bila itu yang dipilih di blueprint — tulis pilihannya di sana).

Bila versi berikutnya butuh riwayat, barulah ditambah satu tabel riwayat — itu di luar v1 dan tidak boleh diselipkan sekarang.

---

## 10. Kriteria Penerimaan Keseluruhan (Uji Akhir)

1. Buka halaman, tanpa mengubah apa pun, tekan Hitung → hasil persis KF-05.
2. Ubah satu perbandingan sampai CR salah satu matriks > 0,10 → Hasil diblokir dan peringatan menyebut matriks dan CR-nya.
3. Perbaiki perbandingan itu, Hitung lagi → Hasil muncul kembali.
4. Tambah kriteria sampai 10 dan alternatif sampai 6 → matriks bertambah sesuai, Hitung tetap jalan; tambah satu lagi → ditolak dengan pesan batas.
5. Kurangi sampai 2 kriteria dan 2 alternatif → Hitung tetap jalan; CR untuk n = 2 ditampilkan 0,0000 dengan keterangan selalu konsisten.
6. Buka dokumentasi detail → angka-angkanya sama dengan tabel hasil dan dengan dokumen hitung manual.
7. Cek di lebar 390, 768, dan 1280 — semua tabel dan tombol tetap terbaca dan bisa dipakai, tanpa teks yang terpotong.
8. Tidak ada login, tidak ada halaman lain, dan tidak ada fitur dari §6 yang muncul diam-diam.

---

## 11. Keputusan yang Sudah Dikunci

1. Nama aplikasi: **AHP-Spot** (ditetapkan Aldi 2026-11-27).
2. Metode: AHP konvensional, Saaty 1–9 (jawaban Aldi).
3. Data awal: data contoh Excel yang sudah diperbaiki (jawaban Aldi).
4. CR > 0,10 diblokir + peringatan (jawaban Aldi; "1,10" di pesannya dibaca sebagai 0,10 — batas AHP yang berlaku).
5. Alur: satu halaman panjang (jawaban Aldi).
6. Dokumentasi perhitungan ringkas + detail di halaman Hasil, detail dibuka lewat tombol spill (jawaban Aldi).
7. UI tanpa login, Bahasa Indonesia (jawaban Aldi).
8. Tema: Neo-Brutalism sesuai referensi yang dilampirkan (jawaban Aldi).
9. Database: MySQL Laragon dikonfigurasi, tanpa tabel domain di v1 (keputusan dari jawaban Aldi poin 5 — "cukup kalau butuh aja").
10. Versi Laravel terverifikasi 12.74.0 (2026-11-30) — lihat kepala dokumen.
