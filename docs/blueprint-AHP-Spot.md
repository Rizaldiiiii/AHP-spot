# Blueprint — Gambaran Besar Arsitektur Sistem

## AHP-Spot

**Nama aplikasi:** AHP-Spot
**Produk:** Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode AHP (definisi lengkap di `PRD-AHP-Spot.md`)
**Stack yang ditetapkan:** Laravel + Blade + Tailwind CSS + Alpine.js
**Database:** MySQL via Laragon (dikonfigurasi; tanpa tabel domain di v1 — lihat §5)
**Desain yang ditetapkan:** Neo-Brutalism (lihat `NeoBrutalism-AHP-Spot.md` dan `Motion-AHP-Spot.md`)
**Status dokumen:** Draf v1.0, pendamping `PRD-AHP-Spot.md`
**Bahasa dokumen:** Bahasa Indonesia
**Versi Laravel:** 12.74.0 — terverifikasi dengan `php artisan --version` di root `AHP-spot` pada 2026-11-30 (Laravel Installer terpisah: 5.25.3).

**Cara memakai dokumen ini:** Dokumen ini menjawab *bagaimana* sistem dibangun dan *bagaimana tiap fitur di PRD bekerja*, dari halaman yang dilihat pengguna sampai perhitungan di server. Dokumen ini berdiri sendiri untuk urusan arsitektur: definisi fungsi, alasan, dan kriteria penerimaannya ada di `PRD-AHP-Spot.md`, tetapi pemetaan fitur ke modul, halaman, dan alur di sini ditulis lengkap supaya pembaca tidak harus membuka PRD untuk memahami gambaran besarnya. File yang menyertainya adalah `PRD-AHP-Spot.md`, `NeoBrutalism-AHP-Spot.md`, `Motion-AHP-Spot.md`, `AGENTS-AHP-Spot.md`, `DESIGN-AHP-Spot.md`, dan `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md`. Bila ada hal yang tidak diatur di sini atau di file penyerta tersebut, ikuti spesifikasi sistem yang diberikan bersama tugas — jangan mencari sumber arsitektur lain di luar daftar itu.

> **Batas yang sama dengan PRD, diulang di sini supaya tidak hilang saat dokumen ini dibaca terpisah:** Sistem ini **bukan** penentu keuntungan rupiah. Tidak ada kriteria yang mengukur keuntungan rupiah secara langsung. Sistem menghitung preferensi lokasi dari perbandingan berpasangan pengguna, lalu memberi peringkat. Jangan menampilkan skor seolah-olah itu jaminan keuntungan. Tidak ada login, tidak ada riwayat perhitungan, dan tidak ada fitur dari PRD §6 di v1.

---

## 1. Gambaran Besar dalam Satu Gambar

Sistem ini adalah **satu aplikasi web monolitik Laravel** (bukan SPA, bukan microservices, bukan API terpisah). Browser meminta satu halaman, server Laravel me-render Blade dengan data contoh, interaktivitas (tambah/hapus baris-kolom, dropdown Saaty, tombol Hitung, spill dokumentasi) ditangani Alpine.js di browser, dan perhitungan AHP dijalankan oleh satu service di server supaya hasilnya sama persis dengan Excel.

```mermaid
flowchart LR
    subgraph Pengguna["Pengguna (publik, tanpa login)"]
        U["Browser\nsatu halaman panjang"]
    end

    subgraph Aplikasi_Laravel["Aplikasi Laravel (satu codebase)"]
        R["Routes\nGET / , POST /hitung"]
        C["AHPController\ntipis, validasi di Form Request"]
        S["AhpCalculator (Service)\nbobot, lambda, CI, CR,\nagregasi, peringkat"]
        V["Blade Views\n+ Tailwind + Alpine.js\nNeo-Brutalism"]
    end

    U --> R
    R --> C
    C --> S
    C --> V
    V --> U
```

Alur baca yang paling penting untuk dipahami dulu:

1. **Satu halaman, tanpa login** — `GET /` me-render halaman dengan data contoh (§2 PRD) sudah terisi.
2. **Pengguna mengubah isian di browser** — Alpine.js menjaga state kriteria, alternatif, dan matriks perbandingan tetap konsisten (tambah/hapus memperbarui semua matriks yang terkait).
3. **Hitung di server** — `POST /hitung` mengirim seluruh isian; controller memvalidasi (nama, jumlah 2–10 / 2–6, matriks lengkap, nilai Saaty 1–9), lalu `AhpCalculator` menghitung dan mengembalikan bobot, konsistensi, skor, peringkat, plus data dokumentasi ringkas dan detail.
4. **Hasil dan dokumentasi di halaman yang sama** — Blade me-render bagian Hasil; dokumentasi detail disembunyikan di balik tombol spill (Alpine.js toggle) supaya halaman tidak penuh.

**Keputusan arsitektur yang disengaja:** perhitungan **tidak** diduplikasi di JavaScript. Alpine.js hanya mengatur tampilan dan state form; satu-satunya sumber kebenaran perhitungan adalah `AhpCalculator` di server. Alasannya: hasil web harus identik dengan Excel dan dokumen hitung manual, dan duplikasi rumus di dua tempat adalah sumber selisih yang paling umum (seperti yang sudah terjadi di Excel).

---

## 2. Rute dan Halaman

Hanya dua rute:

| Method | URI | Kegunaan |
|---|---|---|
| `GET` | `/` | Satu halaman panjang AHP-Spot (semua bagian PRD §7) |
| `POST` | `/hitung` | Terima isian, validasi, hitung lewat `AhpCalculator`, kembalikan halaman yang sama dengan bagian Hasil terisi (atau peringatan CR / kesalahan validasi) |

Tidak ada rute lain di v1. Tidak ada rute auth, admin, API, atau ekspor. Bila suatu saat ditambah rute, itu versi berikutnya.

**Halaman `/` — bagian-bagiannya (urut dari atas):**

1. Header — nama AHP-Spot, satu kalimat tujuan, tombol Muat data contoh / Reset (KF-10).
2. Bagian 1: Kriteria — KF-01.
3. Bagian 2: Alternatif — KF-02.
4. Bagian 3: Perbandingan kriteria — KF-03.
5. Bagian 4: Perbandingan alternatif — KF-04, satu matriks per kriteria.
6. Tombol Hitung.
7. Bagian 5: Hasil — KF-05, KF-06, KF-07, KF-08, KF-09.

Setiap bagian memakai komponen Blade yang sama untuk matriks (lihat §4), supaya tampilan matriks kriteria dan matriks alternatif konsisten.

---

## 3. Modul dan Tanggung Jawab

| Modul | Isi | Tanggung jawab |
|---|---|---|
| `routes/web.php` | 2 rute di §2 | Hanya pemetaan URI ke controller. Tidak ada logika hitung di sini. |
| `AHPController` | `index()`, `hitung(HitungRequest)` | `index()` menyiapkan data contoh. `hitung()` memvalidasi lewat Form Request, memanggil `AhpCalculator`, lalu me-render view yang sama dengan hasil. Controller tetap tipis: tidak ada rumus AHP di sini. |
| `HitungRequest` (Form Request) | Aturan validasi | Nama kriteria/alternatif wajib dan tidak kosong; nama alternatif unik; jumlah kriteria 2–10; jumlah alternatif 2–6; setiap sel atas diagonal wajib ada dan bernilai 1–9 (integer); jenis kriteria wajib `cost` atau `benefit`. Pesan kesalahan Bahasa Indonesia, menyebut nama field/matriks. |
| `AhpCalculator` (Service) | `hitungKriteria()`, `hitungAlternatif()`, `agregasi()`, `konsistensi()` | Satu-satunya tempat rumus AHP berada. Lihat §4. |
| `AHPDataContoh` (config / class kecil) | Data contoh §2 PRD | Menyediakan 6 kriteria + 4 alternatif + seluruh matriks perbandingan data contoh, supaya `index()` dan `Muat data contoh` memakai sumber yang sama. Jangan menulis data contoh di dua tempat. |
| Blade views | `ahp/index.blade.php` + komponen `matrix.blade.php`, `hasil.blade.php`, `dokumentasi.blade.php` | Tampilan satu halaman. Komponen matriks dipakai ulang untuk matriks kriteria dan tiap matriks alternatif. |
| Alpine.js | State halaman | Tambah/hapus kriteria dan alternatif, sinkronisasi matriks, dropdown Saaty, toggle spill dokumentasi. Tidak menghitung bobot/CR/skor. |

---

## 4. Mesin Perhitungan — `AhpCalculator`

Semua rumus di sini **wajib** sama persis dengan PRD §4, Excel yang sudah diperbaiki, dan `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md`. Bila ada selisih, yang salah adalah kode — bukan dokumen.

### 4.1 Masukan

- Daftar kriteria: `[{nama, jenis: cost|benefit}]`, n = 2–10.
- Daftar alternatif: `[{nama}]`, m = 2–6.
- Matriks kriteria n×n (hanya segitiga atas yang dikirim pengguna; segitiga bawah dan diagonal dilengkapi server: kebalikan 1/n, diagonal 1).
- Matriks alternatif per kriteria, masing-masing m×m (aturan yang sama).

### 4.2 Langkah per matriks (berlaku untuk matriks kriteria dan tiap matriks alternatif)

1. **Lengkapi matriks:** diagonal = 1; `a[j][i] = 1 / a[i][j]`.
2. **Jumlah kolom:** jumlahkan tiap kolom.
3. **Normalisasi:** tiap sel dibagi jumlah kolomnya.
4. **Bobot:** rata-rata tiap baris matriks ternormalisasi. Jumlah seluruh bobot harus 1 (toleransi 0,0001 untuk pembulatan).
5. **λ maks:** Σ (jumlah kolom × bobot).
6. **CI:** (λ maks − n) / (n − 1). Untuk n = 2, penyebutnya 1 — tetap dihitung seperti biasa.
7. **CR:** CI / RI, dengan RI dari tabel PRD §4 (n = 2 → RI 0 → CR ditetapkan 0,0000 dengan keterangan "matriks 2×2 selalu konsisten"; jangan membagi dengan nol).

### 4.3 Agregasi dan peringkat

Skor alternatif = Σ (bobot kriteria × bobot lokal alternatif pada kriteria itu), dihitung dengan presisi penuh (float), baru dibulatkan ke 4 desimal **saat ditampilkan**. Peringkat diurutkan dari skor tertinggi; skor yang sama sampai 4 desimal mendapat peringkat yang sama dan diberi keterangan.

### 4.4 Blokir CR (KF-06)

Setelah semua matriks dihitung, periksa CR matriks kriteria dan semua matriks alternatif. Bila ada satu saja CR > 0,10, kembalikan hasil dengan `lolos = false`, daftar matriks yang tidak konsisten beserta CR-nya, dan **tanpa** skor akhir/peringkat. View menampilkan peringatan itu sebagai pengganti bagian Hasil. Bobot dan rincian konsistensi tetap dikembalikan supaya pengguna bisa melihat letak masalahnya.

### 4.5 Keluaran untuk dokumentasi (KF-08, KF-09)

`AhpCalculator` mengembalikan struktur yang sama untuk view dan dokumentasi, supaya angkanya tidak pernah berbeda:

- **Ringkas:** bobot kriteria terurut, status konsistensi tiap matriks (nama + CR + Konsisten/Tidak konsisten), skor akhir, peringkat.
- **Detail:** untuk tiap matriks — matriks awal, jumlah kolom, matriks ternormalisasi, bobot, dan perhitungan λ maks/CI/CR langkah demi langkah; lalu agregasi per alternatif suku demi suku.

### 4.6 Uji yang wajib ada

- **Uji data contoh:** isi data contoh §2 PRD → hasil harus A2 0,3157 (1), A3 0,2725 (2), A1 0,2494 (3), A4 0,1623 (4); bobot kriteria dan semua CR sama seperti PRD §2. Ini uji yang paling penting; bila gagal, jangan lanjut ke fitur lain.
- **Uji resiprokal:** matriks yang dilengkapi server selalu memenuhi `a[i][j] × a[j][i] = 1` dan diagonal 1.
- **Uji CR blokir:** satu matriks dibuat tidak konsisten (CR > 0,10) → `lolos = false`, skor akhir tidak dikembalikan.
- **Uji batas:** n = 2 dan m = 2 (CR = 0,0000, tidak diblokir); n = 10 dan m = 6 (hitung tetap jalan); n = 11 atau m = 7 ditolak validasi.
- **Uji RI:** tabel RI di kode sama persis dengan PRD §4 untuk n = 2–10.

---

## 5. Data dan Penyimpanan

**Tidak ada tabel domain di v1.** Tidak ada migrasi untuk kriteria, alternatif, atau riwayat. Tidak ada model Eloquent untuk domain. Ini keputusan yang disengaja (PRD §9): perhitungan sekali jalan, data isian hidup di form/session selama halaman dipakai.

Yang **ada**:

- `.env` MySQL Laragon dikonfigurasi seperti proyek Laravel Aldi yang lain (host 127.0.0.1, port 3306, username root, tanpa password — lokal saja, jangan dipakai di production). Database-nya dibuat dulu sebelum `php artisan serve` bila driver session/cache memakai database; bila memakai driver file (default Laravel), database tidak dipakai apa pun di v1 dan itu tidak apa-apa — jangan membuat tabel hanya supaya database "terpakai".
- **Session:** isian terakhir pengguna boleh disimpan di session supaya bila validasi gagal, isian tidak hilang (prinsip dari `AGENTS.md` — jangan menghilangkan input pengguna saat error). Session bukan riwayat: menutup browser / memulai perhitungan baru berarti mulai dari data contoh lagi.

Bila versi berikutnya butuh riwayat, tambahkan **satu** tabel riwayat saat itu — jangan sekarang.

---

## 6. Validasi dan Penanganan Kesalahan

Validasi dilakukan di `HitungRequest` (server), bukan hanya di browser. Alpine.js boleh memberi umpan balik lebih awal, tetapi keputusan akhirnya tetap di server.

- Nama kosong, nama alternatif duplikat, jumlah di luar batas, sel matriks kosong, nilai di luar 1–9 → kembali ke halaman yang sama dengan pesan Bahasa Indonesia yang menyebut nama field/matriks, dan isian pengguna tetap terisi (jangan dikosongkan).
- CR > 0,10 → bukan kesalahan validasi, melainkan hasil perhitungan yang diblokir (KF-06): tampilkan peringatan dengan nama matriks dan nilai CR-nya.
- Kesalahan server yang tidak terduga → halaman kesalahan sederhana dengan pesan yang bisa dipahami pengguna, tanpa jejak stack trace.

---

## 7. Keamanan (Seperlunya, Sesuai Sistem Tanpa Login)

Sistem ini tanpa login dan tanpa data pribadi, jadi permukaannya kecil — tetapi tetap:

- Semua input pengguna divalidasi di server (lihat §6); jangan percaya nilai yang dikirim browser.
- Semua output nama kriteria/alternatif di-escape Blade (`{{ }}`) supaya tidak bisa menyuntikkan HTML.
- CSRF token Laravel dipakai di form Hitung (`@csrf`).
- Jangan menerima angka biaya mentah atau file upload — v1 tidak punya keduanya, jangan ditambahkan diam-diam.

---

## 8. Pengujian dan Verifikasi

1. `php artisan test` — semua uji §4.6 lolos, terutama uji data contoh.
2. Cek manual di browser: buka `/`, tekan Hitung tanpa mengubah apa pun → hasil KF-05.
3. Ubah satu perbandingan sampai CR > 0,10 → Hasil diblokir + peringatan menyebut matriks dan CR-nya; perbaiki, Hitung lagi → Hasil muncul.
4. Tambah/kurangi kriteria dan alternatif sampai batas (10/6 dan 2/2) → matriks berubah sesuai, Hitung tetap jalan.
5. Buka dokumentasi detail → angka sama dengan tabel hasil dan dokumen hitung manual.
6. Cek lebar 390, 768, dan 1280 — tabel matriks dan tombol tetap terbaca dan bisa dipakai.
7. Perintah yang dipakai (di root `AHP-spot`, dengan penjelasan tiap perintah dan penanganan error menyertai skrip terminal apa pun yang diberikan ke Aldi — sesuai kebiasaannya):
   - `php artisan serve` — menjalankan server lokal.
   - `php artisan test` — menjalankan seluruh pengujian.
   - `php artisan --version` — memeriksa versi Laravel yang terpasang (untuk mengklarifikasi PRD §kepala dokumen).

---

## 9. Yang Sengaja Tidak Dibangun

Lihat PRD §6. Di blueprint ini ditegaskan lagi supaya tidak muncul diam-diam saat implementasi: tidak ada auth, tidak ada tabel domain, tidak ada riwayat, tidak ada ekspor, tidak ada impor Excel, tidak ada what-if, tidak ada dark mode, tidak ada API terpisah. Bila ada yang meminta salah satunya, itu tugas baru — bukan bagian dari v1 ini.
