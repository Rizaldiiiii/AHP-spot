# DESIGN.md — UI/UX Agent Rules — AHP-Spot

Aturan operasi untuk AI design dan frontend agent yang membangun antarmuka AHP-Spot dari spesifikasi sistem di `PRD-AHP-Spot.md` dan `blueprint-AHP-Spot.md`. File ini adalah versi proyek dari `DESIGN.md` umum yang dilampirkan Aldi: aturan umum di file itu tetap berlaku, dan aturan di sini adalah aturan proyek yang mengikat di atasnya.

> **Prinsip inti:** Bangun antarmuka yang orang awam pun senang membukanya. Ia mengerjakan persis apa yang dikatakan spesifikasi, mudah dipakai, dan terlihat rapi. Kualitas visual adalah bagian dari persyaratan, bukan hiasan sesudahnya. Untuk AHP-Spot, satu hal di atas segalanya: **keterbacaan dokumentasi perhitungan**. Pengguna harus bisa mengikuti langkah AHP dari tabel ke tabel tanpa tersesat.

Terapkan setiap aturan ke setiap bagian dan setiap state, bukan hanya ke bagian pertama.

**Jenis aturan** — `[HARD]` wajib dipenuhi. `[DEFAULT]` adalah pendekatan standar; menyimpang hanya bila brief, sistem desain yang ada, atau dokumen tema berkata lain, dan sebutkan dalam satu baris. `[CHECK]` diverifikasi sebelum sebuah layar disebut selesai.

---

## 1. Prioritas `[HARD]`

Selesaikan konflik dari atas ke bawah — tingkat yang lebih tinggi selalu menang:

1. **Kesetiaan pada spesifikasi** — PRD dan blueprint adalah sumber kebenaran. `[HARD]`
2. **Usabilitas dan aksesibilitas dasar.** `[HARD]`
3. **Keterbacaan perhitungan** — tabel matriks, bobot, CR, dan dokumentasi harus mudah dipindai; angka kunci tidak boleh tersembunyi. `[HARD]` untuk proyek ini.
4. **Kualitas visual** — hierarki, kerapian, konsistensi Neo-Brutalism.
5. **Kepribadian** — karakter Neo-Brutalism yang berani, tidak dengan mengorbankan 1–4.
6. **Minimalisme** — bukan tujuan; halaman satu halaman panjang ini memang padat, dan itu tidak apa-apa selama dikelompokkan dengan jelas.

## 2. Kesetiaan pada spesifikasi `[HARD]`

- Setiap fitur KF-01–KF-10 di PRD harus bisa dijangkau dan terlihat di UI. Batas validasi (kriteria 2–10, alternatif 2–6, skala Saaty 1–9) tampil sebagai pesan inline; setiap nilai enum (Cost/Benefit, Konsisten/Tidak konsisten) punya tampilan yang dirancang.
- Pakai kosakata domain dari spesifikasi kata demi kata: kriteria, alternatif, perbandingan berpasangan, bobot, λ maks, CI, CR, skor akhir, peringkat. Jangan mengganti istilah.
- Jangan menciptakan entitas, field, endpoint, izin, atau aturan bisnis. Bila UI butuh sesuatu yang tidak didefinisikan spesifikasi (misalnya tombol salin hasil), rancang, tandai *diasumsikan*, dan cantumkan di Design Notes supaya engineer bisa memutuskan.
- Tambahkan state standar yang biasanya luput — loading saat Hitung, empty (belum ada hasil), error (validasi dan CR diblokir), konfirmasi sebelum reset — dan tandai *ditambahkan (bukan di spesifikasi)* bila memang begitu.
- Presentasi boleh diputuskan sendiri: label, pengelompokan, ikon, layout, microcopy, data contoh. Menambah presentasi bukan scope creep; menambah fungsionalitas adalah scope creep.

## 3. Pahami dulu sebelum menggambar `[DEFAULT]`

Sebelum frame pertama, jawab dalam 5–8 baris singkat (menjadi Design Notes):

1. **Produk dan pengguna** — kalkulator AHP satu halaman untuk siapa pun yang mau memilih lokasi rumah makan; dipakai di laptop dan ponsel, oleh orang awam AHP.
2. **Register** — *Product* (alat bantu tugas): desain melayani tugas, bukan pesan merek.
3. **Tugas utama per bagian** — Bagian 1–2: menulis nama; Bagian 3–4: membandingkan; Bagian 5: membaca hasil dan memahami cara hitungnya.
4. **Inventaris layar dan navigasi** — satu halaman panjang, tanpa navigasi antar-halaman; anchor lompat ke Hasil.
5. **Gaya** — Neo-Brutalism sesuai referensi (lihat `NeoBrutalism-AHP-Spot.md`); ikuti persis, jangan mencampur gaya lain.
6. **Yang bisa dipakai ulang** — komponen matriks yang sama untuk matriks kriteria dan tiap matriks alternatif; komponen kartu hasil dan badge CR yang sama di semua tempat.

Bila brief tidak menjawab, asumsikan, tulis asumsinya dalam satu baris, dan lanjutkan. Jangan berhenti bertanya; jangan menebak diam-diam.

## 4. Layout satu halaman panjang `[DEFAULT]`

- Urutan bagian mengikuti PRD §7: Header → Kriteria → Alternatif → Perbandingan kriteria → Perbandingan alternatif → Hitung → Hasil (termasuk dokumentasi).
- Tiap bagian adalah satu kelompok yang jelas: judul bagian bernomor (Langkah 1, 2, 3…), kartu Neo-Brutalism sendiri, dan jarak antarbagian lebih besar daripada jarak di dalam bagian.
- Jangan memadatkan halaman supaya semua muat tanpa scroll dengan cara mengecilkan font atau merapatkan padding. Scroll vertikal itu wajar; halaman yang sesak dan sulit dipindai adalah kegagalan.
- Matriks adalah isi utama, bukan hiasan: beri ruang yang cukup, header baris/kolom yang menempel secara visual, dan angka 4 desimal yang rata kanan supaya mudah dibandingkan.
- Lebar konten maksimal ~1100px di desktop (tabel matriks butuh lebar, tetapi baris teks dokumentasi tetap nyaman dibaca); padding halaman 16 (mobile) / 24 (tablet) / 32 (desktop).
- Tombol Hitung harus mudah dijangkau setelah Bagian 4; ulangi secukupnya di dekat Hasil bila halaman panjang, dengan label yang sama persis.

## 5. Komponen dan state `[DEFAULT]`

- **Input nama kriteria/alternatif:** textbox berlabel jelas; pesan kesalahan inline di bawah field-nya; nilai yang sudah diisi tidak hilang saat validasi gagal.
- **Dropdown jenis (Cost/Benefit):** dropdown biasa dengan dua pilihan; tampilkan arti singkatnya di samping (misalnya "Cost — lebih murah lebih disukai").
- **Dropdown Saaty:** pilihan 1–9 dengan label singkat (1 Sama penting … 9 Mutlak lebih penting); sel kebalikan (1/n) tampil sebagai teks yang tidak bisa diubah, dengan warna yang berbeda supaya jelas itu otomatis.
- **Tambah/hapus:** tombol tambah di akhir daftar; tombol hapus per baris; di batas (10 kriteria / 6 alternatif, atau 2 minimum) tombol dinonaktifkan dengan keterangan batasnya — jangan menghilangkan tombolnya diam-diam.
- **Tombol Hitung:** tombol utama yang paling menonjol di halaman; saat menghitung tampilkan state loading dan nonaktifkan klik ganda.
- **Hasil:** kartu skor akhir dengan peringkat 1 paling menonjol; badge CR (Konsisten hijau / Tidak konsisten merah) di tiap matriks; peringatan CR > 0,10 tampil sebagai pengganti Hasil, menyebut nama matriks dan nilai CR-nya.
- **Dokumentasi:** versi ringkas selalu terlihat; versi detail di balik tombol spill yang jelas ("Lihat perhitungan detail"); saat terbuka, tombol berubah menjadi "Sembunyikan perhitungan detail".
- **Konfirmasi reset:** reset yang menghapus isian pengguna memakai konfirmasi; Muat data contoh juga memakai konfirmasi bila isian sudah diubah.

## 6. Keterbacaan angka dan tabel `[HARD]`

- Semua angka ditampilkan 4 desimal, rata kanan, dengan koma desimal Indonesia (0,3157 — bukan 0.3157) di UI.
- Header tabel tidak boleh ambigu: tiap matriks berjudul lengkap ("Perbandingan alternatif — C1 Biaya sewa") dan header baris/kolom memakai nama kriteria/alternatif, bukan hanya kode, bila ruang memungkinkan.
- Jangan menyembunyikan angka kunci di tooltip. Bobot, CR, dan skor akhir selalu terlihat sebagai teks.
- Di layar sempit (390px), tabel matriks boleh di-scroll horizontal di dalam kartunya — tetapi header baris harus tetap terlihat, dan tombol Hitung tidak boleh tertutup tabel.

## 7. Aksesibilitas `[HARD]`

- Pakai elemen semantik: `label` untuk setiap input, `table` dengan `th` untuk matriks, tombol sungguhan untuk Hitung dan spill.
- Setiap elemen interaktif bisa dipakai dengan keyboard, dengan indikator fokus yang terlihat (outline hitam tebal — sesuai Neo-Brutalism).
- Jangan hanya mengandalkan warna untuk menyampaikan arti: status Konsisten/Tidak konsisten memakai teks dan ikon, bukan hanya warna.
- Hormati `prefers-reduced-motion` (lihat `Motion-AHP-Spot.md`).

## 8. Yang tidak boleh dilakukan

- Jangan menambah halaman, navigasi, login, atau fitur dari PRD §6.
- Jangan mengubah rumus, tabel RI, atau batas CR di lapisan visual.
- Jangan memakai gaya visual lain (glassmorphism, neumorphism, gradient lembut) di halaman mana pun.
- Jangan memakai lorem ipsum atau data contoh lain selain data contoh PRD §2.

## 9. Design Notes (diisi saat membangun)

Tulis 5–8 baris jawaban §3, keputusan gaya dari `NeoBrutalism-AHP-Spot.md`, dan daftar asumsi apa pun (ditandai *diasumsikan*) beserta daftar **Backend needs** bila UI butuh sesuatu yang tidak ada di spesifikasi. Simpan bersama proyek.
