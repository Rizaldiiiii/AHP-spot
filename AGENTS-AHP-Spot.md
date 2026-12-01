# AGENTS.md — AHP-Spot

Aturan kerja untuk AI coding agent (termasuk Antigravity dan Muse) yang membangun AHP-Spot. File ini adalah versi proyek dari `AGENTS.md` umum yang dilampirkan Aldi: aturan umum di file itu tetap berlaku, dan aturan di sini adalah aturan proyek yang mengikat di atasnya. Bila keduanya bertentangan, aturan proyek di sini yang menang untuk AHP-Spot.

## 1. Proyek ini

- **Nama:** AHP-Spot — Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode AHP.
- **Root proyek:** folder Laravel bernama `AHP-spot` di laptop Aldi (bukan `C:\laragon\www` secara umum — kerjakan di folder proyek yang sedang dibuka, dan periksa dulu dengan `git remote -v` dan `git branch --show-current` bila ragu).
- **Stack:** Laravel + Blade + Tailwind CSS + Alpine.js, monolitik (tanpa Livewire/Inertia/React, tanpa SPA, tanpa API terpisah). MySQL via Laragon dikonfigurasi, tetapi **tanpa tabel domain di v1** (lihat blueprint §5).
- **Pengguna:** publik tanpa login. Satu halaman panjang (`/`), Bahasa Indonesia.
- **Versi Laravel:** 12.74.0 — terverifikasi dengan `php artisan --version` di root proyek pada 2026-11-30 (Laravel Installer terpisah: 5.25.3). Bila hasilnya berbeda di kemudian hari, perbarui PRD/blueprint, jangan diam-diam menyesuaikan kode ke versi lain.

## 2. Urutan baca sebelum membangun

Baca urut, jangan melompat:

1. `PRD-AHP-Spot.md` — *apa* yang dibangun dan *mengapa*.
2. `blueprint-AHP-Spot.md` — *bagaimana* arsitekturnya.
3. `Perhitungan-Manual-AHP-Pemilihan-Lokasi-Rumah-Makan.md` — bukti hitung manual; angka di sini adalah kebenaran yang harus dicocokkan kode.
4. `NeoBrutalism-AHP-Spot.md` lalu `Motion-AHP-Spot.md` — tema visual dan animasi.
5. `DESIGN-AHP-Spot.md` — aturan UI/UX.
6. File ini (`AGENTS-AHP-Spot.md`) — aturan kerja agent.

Jangan mengubah file-file dokumen di atas saat membangun fitur, kecuali tugasnya memang meminta mengubah dokumen. Jangan mencari sumber produk lain di luar daftar itu.

## 3. Aturan keras (tidak boleh dilanggar)

1. **Formula adalah hukum.** Rumus AHP hanya ada di satu tempat: `AhpCalculator` di server. Normalisasi kolom + rata-rata baris; λ maks = Σ (jumlah kolom × bobot); CI = (λ maks − n) / (n − 1); CR = CI / RI; skor = Σ (bobot kriteria × bobot lokal). Tabel RI harus sama persis dengan PRD §4 (n = 2–10). Jangan menghitung bobot/CR/skor di JavaScript/Alpine.js — Alpine.js hanya mengatur tampilan dan state form.
2. **Data contoh adalah uji kebenaran.** Bila diisi data contoh PRD §2 tanpa diubah, hasilnya wajib A2 0,3157 (1), A3 0,2725 (2), A1 0,2494 (3), A4 0,1623 (4). Bila tidak sama, itu bug — jangan mengubah dokumen untuk mencocokkan kode.
3. **Skala Saaty 1–9, konvensional.** Hanya AHP konvensional. Jangan menambahkan Fuzzy AHP, SAW, TOPSIS, atau rumus inversi cost/benefit di luar PRD §4. Jenis Cost/Benefit hanya dicatat dan dijelaskan; perbandingan sudah dibuat berdasarkan preferensi.
4. **Batas jumlah:** kriteria minimal 2, maksimal 10; alternatif minimal 2, maksimal 6. Di luar itu ditolak dengan pesan Bahasa Indonesia.
5. **CR > 0,10 diblokir.** Bila satu saja CR > 0,10, skor akhir dan peringkat tidak ditampilkan; tampilkan peringatan yang menyebut nama matriks dan nilai CR-nya. Batasnya ≤ 0,10 (0,10 persis masih lolos). Pengecualian: matriks 2×2 selalu konsisten, CR ditampilkan 0,0000 dengan keterangan — jangan membagi dengan nol (RI = 0).
6. **Tanpa login, tanpa fitur di luar PRD §6.** Jangan menambahkan auth, riwayat, ekspor, impor Excel, what-if, dark mode, atau API — walau terlihat "lebih bagus". Itu versi berikutnya, bukan v1.
7. **Tanpa tabel domain di v1.** Jangan membuat migrasi/model untuk kriteria, alternatif, atau riwayat. MySQL hanya dikonfigurasi; session dipakai supaya isian tidak hilang saat validasi gagal.
8. **Satu halaman.** Hanya rute `GET /` dan `POST /hitung`. Jangan menambah halaman atau rute lain.
9. **Bahasa Indonesia** untuk seluruh UI, pesan validasi, dan dokumentasi perhitungan.
10. **Tema Neo-Brutalism saja.** Jangan mencampur glassmorphism, neumorphism, atau gradient lembut. Ikuti `NeoBrutalism-AHP-Spot.md` dan `Motion-AHP-Spot.md` — border tebal hitam, hard shadow tanpa blur, warna solid.

## 4. Cara kerja

- Kerjakan di folder proyek yang sedang dibuka. Periksa `git status` dulu sebelum mengubah apa pun; jangan menimpa pekerjaan yang belum di-commit.
- Ikuti pola yang sudah ada di codebase (penamaan, struktur controller tipis + service, Form Request untuk validasi, komponen Blade untuk matriks). Jangan memperkenalkan pola baru tanpa alasan yang ditulis.
- Perubahan kecil dan bertahap, sistem tetap jalan di tiap langkah. Jangan melakukan refactor besar sebagai bagian dari penambahan fitur.
- Validasi selalu di server (`HitungRequest`); umpan balik di browser hanya pelengkap. Jangan percaya nilai yang dikirim browser.
- Escape semua output nama kriteria/alternatif di Blade (`{{ }}`); pakai `@csrf` di form Hitung.
- Jangan menghapus kode atau file yang terlihat tidak terpakai tanpa memeriksa pemakainya dulu.
- Jangan mengubah file asli di `workspace/user/files/`; semua penulisan dikerjakan pada salinan di `workspace/docs/` atau di root proyek AHP-spot.

## 5. Skrip terminal — selalu disertai penjelasan

Setiap kali memberikan skrip terminal (PowerShell/git/dll.) ke Aldi, sertakan penjelasan fungsi tiap perintah dan apa yang harus dilakukan bila muncul error. Ini kebiasaan yang diminta Aldi dan berlaku untuk proyek ini juga. Perintah yang dipakai di proyek ini:

- `php artisan --version` — memeriksa versi Laravel yang terpasang.
- `php artisan serve` — menjalankan server lokal.
- `php artisan test` — menjalankan seluruh pengujian.

## 6. Verifikasi sebelum dinyatakan selesai

1. `php artisan test` lolos, terutama uji data contoh (§3 poin 2).
2. Cek manual di browser: Hitung tanpa mengubah apa pun → hasil KF-05; ubah satu perbandingan sampai CR > 0,10 → Hasil diblokir + peringatan; perbaiki → Hasil muncul lagi.
3. Cek batas 10/6 dan 2/2; cek dokumentasi detail angkanya sama dengan tabel hasil.
4. Cek lebar 390, 768, dan 1280.
5. Laporkan hasilnya dengan jujur: apa yang lolos, apa yang belum, dan file apa yang diubah. Jangan mengklaim selesai bila ada uji yang belum dijalankan di laptop Aldi. Bila ada bagian prompt yang tidak diimplementasi, sebutkan bagian itu secara spesifik — jangan hanya mengiyakan.

## 7. Bila ragu

Selidiki dulu dari kode, konfigurasi, dan dokumen yang ada. Bila ambiguitas tetap ada dan salah tebak akan mahal atau sulit dibalik (misalnya mengubah rumus atau menambah tabel), tanyakan satu pertanyaan yang fokus. Bila salah tebak murah dan mudah dibalik, lanjutkan dengan interpretasi yang paling konservatif dan tulis asumsinya di laporan.
