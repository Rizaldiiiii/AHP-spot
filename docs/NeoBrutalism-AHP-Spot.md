# Neo-Brutalism UI Design System — AHP-Spot

Color Palette, Typography & Visual Guidelines

**Untuk:** AHP-Spot — Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode AHP
**Pengguna:** siapa pun yang ingin menentukan lokasi usaha rumah makan — tanpa login
**Tema:** Light saja (tidak ada dark mode)
**Stack:** Laravel + Blade + Tailwind CSS + Alpine.js
**Dokumen pendamping:** `Motion-AHP-Spot.md` (aturan animasi; ringkasannya ada di Bagian 9 dokumen ini)
**Referensi visual:** `Neo_Brutalism_UI_Library.jpeg` yang dilampirkan Aldi — kanvas krem, panel kuning, kartu warna blok, border hitam tebal, hard shadow tanpa blur.

**Arah visual:** Neo-Brutalism yang berani, sederhana, dan tegas — permukaan solid, border hitam tebal, bayangan keras yang bergeser, warna blok yang cerah. Bukan kaca, bukan neumorphism, bukan gradient lembut.

**Cara memakai dokumen ini:** Dokumen ini berdiri sendiri untuk urusan desain visual. File yang menyertainya adalah `AGENTS-AHP-Spot.md`, `DESIGN-AHP-Spot.md`, `Motion-AHP-Spot.md`, `PRD-AHP-Spot.md`, dan `blueprint-AHP-Spot.md`. Bila ada hal yang tidak diatur di sini atau di file penyerta tersebut, ikuti spesifikasi sistem yang diberikan bersama tugas — jangan mencari sumber desain lain di luar daftar itu. Contoh status, menu, dan data di dokumen ini adalah contoh; sesuaikan dengan spesifikasi sistem tersebut sebelum dipakai produksi.

**Aturan migrasi yang tidak berlaku di sini:** Proyek ini tidak menggantikan Glassmorphism atau Neumorphism — dokumen tema SPPK (`Glassmorphism.md`) dan Ayiriz (`Minimalism-Ayiriz.md`) tidak dipakai untuk AHP-Spot. Jangan membaca dokumen tema itu sebagai acuan proyek ini, dan jangan mencampur efek kaca, backdrop-blur, atau shadow ganda neumorphism dengan Neo-Brutalism dalam satu halaman. Bila ada konflik antara dokumen ini dan dokumen tema proyek lain, dokumen ini yang menang untuk AHP-Spot.

## 1. Design Philosophy

Desain menggunakan pendekatan Neo-Brutalism: kejujuran visual — apa yang terlihat adalah apa adanya. Kartu adalah bidang warna solid dengan border hitam tebal dan bayangan keras; tombol terlihat seperti tombol yang bisa ditekan; tabel terlihat seperti tabel.

Karakteristik utama:

- Permukaan solid, bukan transparan dan bukan kaca. Tidak ada `backdrop-blur` di mana pun.
- Border hitam tebal di semua kartu, tombol, input, dan tabel (lihat §3).
- Hard shadow: bayangan solid yang bergeser ke kanan-bawah, tanpa blur (lihat §3). Bayangan adalah bagian dari identitas, bukan efek lembut.
- Warna blok yang cerah dan berani, dipakai secukupnya: satu warna dominan per bagian, bukan semua warna di satu kartu.
- Sudut sedikit membulat (bukan tajam penuh, bukan sangat membulat) — lihat §3.
- Tipografi yang sangat tegas untuk judul dan mudah dibaca untuk isi.
- Ruang yang lega: jarak antarbagian lebih besar daripada jarak di dalam bagian.
- Dekorasi secukupnya: bentuk geometris kecil (kotak, lingkaran, bintang) boleh dipakai sebagai aksen, tetapi tidak boleh mengalahkan isi — terutama tidak boleh mengalahkan tabel perhitungan.

Prinsip utama: **tegas dilihat, mudah dibaca, jelas ditekan.** Warna dan bayangan tidak boleh mengalahkan angka.

### 1.1 Aturan anti-ramai

Satu halaman tidak boleh dipadatkan sampai semua informasi muat tanpa scroll dengan cara mengecilkan font, merapatkan padding, atau menumpuk kartu.

Bila konten terasa penuh, lakukan ini sesuai urutan:

1. Tentukan satu tugas utama bagian itu, dan letakkan di posisi paling dominan.
2. Pindahkan konten sekunder ke accordion/spill, tab, atau di bawah lipatan (scroll vertikal itu wajar).
3. Gunakan scroll horizontal di dalam kartu untuk tabel matriks di layar sempit, bukan menampilkan semuanya dengan mengecilkan font.
4. Sembunyikan kolom sekunder di layar sempit, bukan mengecilkan semuanya.
5. Terakhir, kurangi dekorasi — bukan kurangi keterbacaan. Bila warna membuat halaman terasa ramai, kurangi jumlah warna blok dulu, jangan kurangi ukuran teks.

Scroll vertikal bukan kegagalan desain. Halaman yang sesak dan sulit dipindai adalah kegagalan desain.

### 1.2 Aturan yang tidak boleh dilanggar

1. Teks tidak pernah diletakkan langsung di atas warna blok yang kontrasnya tidak cukup — periksa kontras tiap kombinasi di §2.
2. Teks kecil (12–13px) hanya boleh ada di atas permukaan solid yang kontrasnya cukup, bukan di atas warna cerah yang pucat.
3. Tabel, pesan error, dan peringatan CR memakai panel solid (bukan transparan). Angka di tabel tidak boleh berada di atas dekorasi.
4. Tombol utama tidak dibuat transparan atau bergaris tipis. Ia tetap solid dengan border hitam tebal (lihat §5.2).
5. Satu halaman memakai maksimal satu ukuran hard shadow untuk kartu biasa, ditambah satu ukuran untuk tombol saat ditekan (lihat §3). Jangan membuat tiap kartu punya bayangan yang berbeda-beda.
6. Dekorasi geometris tidak boleh bergerak, berkedip, atau berubah warna saat scroll.

## 2. Color Palette

Palet diambil dari referensi `Neo_Brutalism_UI_Library.jpeg`: kanvas krem hangat, panel kuning, dan warna blok cerah (merah, ungu, teal, hijau, pink, oranye) dengan teks dan border hitam.

| Token | Nilai | Dipakai untuk |
|---|---|---|
| Kanvas / Background | `#FFF6E9` | Background halaman |
| Kanvas alternatif | `#FDF0D5` | Latar bagian selingan (bila perlu membedakan bagian) |
| Kuning panel | `#FFDE59` | Panel header Hasil, aksen bagian, highlight |
| Kuning lembut | `#FFF3B0` | Latar sel yang ditandai ringan |
| Merah | `#FF6B5E` | Tombol utama / Hitung, aksen peringatan |
| Merah gelap (teks di atas merah) | `#7F1D1D` | Teks kecil di atas merah bila perlu (atau pakai hitam) |
| Ungu | `#A78BFA` | Kartu / badge sekunder, aksen |
| Ungu gelap | `#6D28D9` | Teks/ikon di atas ungu muda bila perlu |
| Teal | `#2DD4BF` | Kartu / badge, aksen |
| Hijau sukses | `#22C55E` | Badge Konsisten, status berhasil |
| Hijau muda | `#BBF7D0` | Latar badge Konsisten |
| Pink | `#FFC7D1` | Kartu / aksen, latar peringatan ringan |
| Oranye | `#FB923C` | Aksen, badge |
| Putih kartu | `#FFFFFF` | Kartu utama, permukaan tabel |
| Hitam border / teks | `#111111` | Border, teks utama, hard shadow |
| Teks sekunder | `#44403C` | Teks penjelas, label sekunder |
| Abu garis tabel | `#E7E5E4` | Garis dalam tabel (border luar tetap hitam tebal) |
| Merah error | `#DC2626` | Teks dan badge Tidak konsisten / error |
| Merah muda error | `#FECACA` | Latar badge Tidak konsisten |

**Aturan pemakaian warna:**

- Roughly 60% netral (kanvas krem + putih), 30% warna blok sekunder, 10% aksen merah/kuning. Jangan memakai semua warna blok di satu bagian.
- Satu bagian memakai maksimal dua warna blok (selain hitam/putih/krem). Misalnya Bagian Hasil memakai kuning, Bagian Perbandingan memakai putih + satu aksen.
- Peringkat 1 memakai kuning (`#FFDE59`) sebagai latar yang paling menonjol; peringkat lain memakai putih.
- Badge Konsisten memakai hijau muda + teks hijau gelap/hitam + ikon centang; badge Tidak konsisten memakai merah muda + teks merah gelap + ikon silang. Jangan hanya mengandalkan warna — selalu ada teks dan ikon.
- Tombol utama (Hitung) memakai merah (`#FF6B5E`) dengan teks hitam tebal; tombol sekunder memakai putih dengan border hitam; tombol bahaya (Reset) memakai putih dengan border hitam dan teks merah — bukan tombol merah penuh, supaya tidak tertukar dengan Hitung.

## 3. Border, Radius, dan Hard Shadow

Ini adalah identitas Neo-Brutalism di proyek ini — pakai nilai yang sama di semua tempat.

| Token | Nilai | Dipakai untuk |
|---|---|---|
| Border kartu / input / tabel | `2px solid #111111` | Kartu, input, select, tabel |
| Border tombol | `2px solid #111111` | Semua tombol |
| Border tebal (header / penekanan) | `3px solid #111111` | Header halaman, kartu Hasil utama |
| Radius kartu | `12px` | Kartu, panel |
| Radius tombol / input / badge | `8px` | Tombol, input, dropdown, badge |
| Radius tabel | `12px` (luar) | Tabel (sudut luar membulat, sel dalam tetap siku) |
| Hard shadow kartu | `4px 4px 0 #111111` | Kartu, panel |
| Hard shadow tombol | `3px 3px 0 #111111` | Tombol (normal) |
| Hard shadow tombol ditekan | `1px 1px 0 #111111` + geser `translate(2px, 2px)` | Tombol saat `:active` |
| Hard shadow besar | `6px 6px 0 #111111` | Kartu Hasil utama saja |

- **Tidak ada blur di mana pun.** Nilai shadow tidak memakai blur radius — selalu `0` di posisi blur. Bila sebuah komponen terlihat memakai bayangan lembut, itu salah.
- **Tidak ada gradient.** Warna selalu solid.
- **Tidak ada backdrop-blur.**

## 4. Typography

| Token | Nilai | Dipakai untuk |
|---|---|---|
| Display / judul halaman | Archivo Black, 32–40px (desktop), 28px (mobile), hitam | Judul "AHP-Spot" dan judul halaman |
| Judul bagian | Archivo Black, 20–24px, hitam | "Langkah 1: Kriteria", "Hasil", dan sejenisnya |
| Judul kartu / tabel | Space Grotesk Bold, 16–18px, hitam | Judul matriks, judul kartu hasil |
| Isi | Space Grotesk / Inter, 15–16px, `#111111` | Teks isi, label, isi tabel |
| Angka | Space Grotesk Bold, 15–16px, rata kanan, 4 desimal | Angka di tabel matriks, bobot, skor |
| Teks kecil / keterangan | Inter, 13–14px, `#44403C` | Keterangan, catatan, teks bantuan |
| Label form | Space Grotesk Bold, 14px, hitam | Label di atas input/dropdown |

**Font loading:** Archivo Black dan Space Grotesk dari Google Fonts; fallback `Arial Black, sans-serif` untuk display dan `system-ui, sans-serif` untuk isi bila font tidak termuat. Jangan mengarang file font lokal; jangan memakai font lain tanpa memperbarui dokumen ini.

**Aturan tipografi:**

- Judul memakai huruf kapital seperlunya saja (bukan semua huruf besar di semua tempat). Judul halaman boleh memakai huruf besar tebal; judul bagian memakai kapital di awal kata saja.
- Angka desimal memakai koma Indonesia (0,3157) di UI.
- Jangan memakai font tipis (light) untuk teks isi.

## 5. Komponen

### 5.1 Kartu

Kartu putih (`#FFFFFF`), border 2px hitam, radius 12px, hard shadow 4px. Judul kartu tebal, isi dengan padding 20–24px. Kartu Hasil utama memakai border 3px dan hard shadow 6px, dengan panel kuning di header-nya.

### 5.2 Tombol

- **Utama (Hitung):** merah `#FF6B5E`, teks hitam tebal, border 2px hitam, radius 8px, hard shadow 3px. Saat hover: geser sedikit ke atas / bayangan tetap; saat ditekan: `translate(2px, 2px)` + shadow 1px (lihat `Motion-AHP-Spot.md`).
- **Sekunder:** putih, teks hitam, border 2px hitam, hard shadow 3px.
- **Tambah:** teal atau hijau solid dengan teks hitam; **Hapus:** putih dengan teks merah dan ikon tempat sampah.
- Tombol yang dinonaktifkan (di batas jumlah): latar abu muda, teks abu, tanpa hard shadow, dan tidak bisa diklik — dengan keterangan batasnya di samping.

### 5.3 Input, select, dan dropdown Saaty

Input dan select: putih, border 2px hitam, radius 8px, padding 10–12px, teks hitam. Fokus: outline hitam tebal 3px + hard shadow 3px (jangan memakai outline biru bawaan browser). Sel kebalikan (1/n) di matriks: latar kuning lembut (`#FFF3B0`), teks hitam, tidak bisa diubah, dengan keterangan "otomatis".

### 5.4 Tabel matriks

Tabel putih, border luar 2px hitam, radius 12px, header baris/kolom dengan latar kuning lembut atau warna blok bagian itu, teks hitam tebal. Garis dalam tabel memakai abu (`#E7E5E4`) 1px. Angka rata kanan, 4 desimal. Sel diagonal memakai latar krem dan teks "1" yang tebal. Di layar sempit, tabel di-scroll horizontal di dalam kartunya.

### 5.5 Badge dan peringatan

- Badge Konsisten: latar hijau muda, border 2px hitam, teks hitam + ikon centang.
- Badge Tidak konsisten: latar merah muda, border 2px hitam, teks merah gelap + ikon silang.
- Peringatan CR diblokir: kartu pink/merah muda dengan border 2px hitam dan hard shadow, judul tebal, isi menyebut nama matriks dan nilai CR-nya.

### 5.6 Dokumentasi perhitungan

Versi ringkas: kartu putih dengan daftar langkah bernomor, angka kunci tebal. Versi detail: kartu yang sama, dibuka lewat tombol spill; tiap matriks ditampilkan sebagai tabel kecil yang sama gayanya dengan §5.4, dengan judul matriks yang jelas. Tombol spill adalah tombol sekunder yang jelas (bukan teks kecil yang tersembunyi).

## 6. Layout dan Spacing

- Lebar konten maksimal ~1100px, di tengah halaman.
- Padding halaman 16 (mobile) / 24 (tablet) / 32 (desktop). Padding kartu 20–24px.
- Jarak di dalam kelompok 8–16px; jarak antarkelompok 24–32px; jarak antarbagian 48px.
- Header halaman: panel kuning dengan border hitam tebal di bawahnya, atau kartu kuning dengan hard shadow besar — pilih satu dan pakai konsisten.

## 7. Ikon

Ikon garis tebal hitam (stroke 2px) yang sederhana: tambah (+), hapus (tempat sampah), centang, silang, panah bawah untuk spill, kalkulator untuk Hitung. Jangan memakai emoji sebagai ikon UI. Jangan memakai ikon yang warnanya saja yang membedakan arti.

## 8. Responsif

- 390px: satu kolom, tabel di-scroll horizontal di dalam kartu, tombol Hitung lebar penuh.
- 768px: satu kolom, padding lebih besar, matriks tetap terbaca.
- 1280px: lebar konten maksimal 1100px, dua kolom hanya bila masuk akal (misalnya daftar kriteria dan alternatif berdampingan) — matriks tetap satu kolom penuh supaya tidak sempit.

## 9. Ringkasan Motion (lengkapnya di Motion-AHP-Spot.md)

Animasi Neo-Brutalism di proyek ini: umpan balik tombol (tekan dan geser), hover kartu yang mengangkat sedikit, dan spill dokumentasi yang membuka dengan halus. Durasi singkat (150–250ms), easing yang tegas, tanpa parallax dan tanpa gerakan berulang. Hormati `prefers-reduced-motion`.
