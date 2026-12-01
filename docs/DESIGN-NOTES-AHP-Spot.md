# Design Notes — AHP-Spot v1

Catatan desain antarmuka sesuai `DESIGN-AHP-Spot.md` §3 dan §9 (disimpan di file terpisah agar dokumen spesifikasi asli tidak diubah sesuai `AGENTS-AHP-Spot.md` §2).

## 1. Jawaban Ringkas Pemahaman Produk (`DESIGN-AHP-Spot.md` §3)

1. **Produk dan pengguna:** Kalkulator SPK satu halaman berbahasa Indonesia untuk membantu siapa pun membandingkan dan memberi peringkat lokasi usaha rumah makan secara terstruktur dengan metode AHP konvensional (Saaty 1–9), tanpa login, nyaman di ponsel (390px) hingga desktop (1280px).
2. **Register:** *Product* (alat bantu tugas) — antarmuka memprioritaskan kejelasan pengisian matriks dan keterbacaan tabel perhitungan di atas hiasan merek.
3. **Tugas utama per bagian:** Header (memahami batasan & memuat data contoh/reset) → Langkah 1–2 (menulis nama kriteria + jenis Cost/Benefit dan nama alternatif unik) → Langkah 3–4 (membandingkan berpasangan pada segitiga atas skala Saaty) → Langkah 5 (membaca bobot, uji konsistensi CR, peringkat akhir, serta dokumentasi ringkas & detail).
4. **Inventaris layar dan navigasi:** Satu halaman panjang (`GET /` dan `POST /hitung`) tanpa halaman lain; dilengkapi tombol anchor *Lompat ke Hasil* (`#bagian-hasil`).
5. **Gaya:** Light Neo-Brutalism murni (`#FFF6E9` kanvas, `#FFDE59` panel kuning, `#FF6B5E` tombol utama, `#2DD4BF` teal, `#A78BFA` ungu, `#22C55E`/`#BBF7D0` status konsisten, border hitam `#111111` 2px–3px, hard shadow tanpa blur, tanpa kaca/neumorphism/gradient).
6. **Komponen pakai ulang:** `<x-matrix>` dipakai seragam untuk matriks kriteria dan seluruh matriks alternatif per kriteria; `<x-hasil>` dan `<x-dokumentasi>` memakai badge konsistensi dan gaya tabel yang seragam.

## 2. Keputusan & Asumsi yang Dicatat

- **Pilihan perilaku tombol Reset (PRD §5 KF-10):** Tombol **Reset** mengosongkan formulir ke jumlah minimum (**2 kriteria kosong dan 2 alternatif kosong** dengan nilai awal perbandingan `1`), didahului dialog konfirmasi. Tombol **Muat data contoh** mengembalikan 6 kriteria, 4 alternatif, dan 7 matriks data contoh PRD §2 (juga meminta konfirmasi apabila isian sudah diubah).
- **Representasi arah perbandingan pada dropdown segitiga atas (*diasumsikan* agar selaras dengan `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md`):** Pada data contoh resmi, beberapa sel di atas diagonal bernilai kebalikan (`1/2`, `1/3`, `1/4`, `1/5`) karena elemen kolom lebih diutamakan daripada elemen baris (misalnya C1 terhadap C2 pada alternatif A1 vs A2 = `1/3`). Dropdown segitiga atas menyediakan skala Saaty 1–9 untuk kedua arah (`1–9` bila baris sama/lebih diutamakan, dan `1/2–1/9` bila kolom lebih diutamakan), sedangkan sel di bawah diagonal dihitung otomatis sebagai kebalikannya (`1/n` atau `n`).
- **State tambahan UI (*ditambahkan, bukan di spesifikasi*):** Empty state pada Bagian Hasil sebelum pengguna menekan Hitung, pemberitahuan saat isian diubah sesudah perhitungan sebelumnya, state loading *"Menghitung…"* yang mencegah klik ganda saat submit, serta dialog konfirmasi Neo-Brutalism untuk Reset dan Muat data contoh.
- **Backend needs di luar spesifikasi:** Tidak ada. Seluruh kebutuhan terpenuhi oleh `GET /`, `POST /hitung`, `HitungRequest`, `AhpCalculator`, dan `AhpDataContoh` tanpa tabel database domain.
