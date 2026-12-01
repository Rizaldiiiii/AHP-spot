# UI Animation & Motion Design System — AHP-Spot

Design Direction: Playful but Purposeful Neo-Brutalism Motion
Primary Stack: Laravel + Blade + Tailwind CSS + Alpine.js + Vanilla JavaScript
Visual Style: Neo-Brutalism (lihat `NeoBrutalism-AHP-Spot.md`)

**Untuk:** AHP-Spot — Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode AHP
**Pengguna:** siapa pun yang ingin menentukan lokasi usaha rumah makan — tanpa login
**Tema:** Light saja

**Cara memakai dokumen ini:** Dokumen ini berdiri sendiri untuk urusan animasi. File yang menyertainya adalah `AGENTS-AHP-Spot.md`, `DESIGN-AHP-Spot.md`, `NeoBrutalism-AHP-Spot.md`, `PRD-AHP-Spot.md`, dan `blueprint-AHP-Spot.md`. Bila ada hal yang tidak diatur di sini atau di file penyerta tersebut, ikuti spesifikasi sistem yang diberikan bersama tugas — jangan mencari sumber animasi lain di luar daftar itu.

**Token yang dipakai di contoh-contoh dokumen ini** (nilai lengkapnya ada di `NeoBrutalism-AHP-Spot.md`, tetapi contoh di sini sudah bisa dibaca tanpa membuka file lain):

| Token | Nilai | Dipakai untuk |
|---|---|---|
| Hitam border / shadow | `#111111` | Hard shadow dan border |
| Hard shadow kartu | `4px 4px 0 #111111` | Kartu |
| Hard shadow tombol | `3px 3px 0 #111111` | Tombol |
| Radius kartu | `12px` | Kartu, panel |
| Radius tombol / input | `8px` | Tombol, input, dropdown |

**Intensitas:** playful tetapi bertujuan — umpan balik tombol yang terasa "ditekan", hover kartu yang mengangkat sedikit, spill dokumentasi yang membuka dengan halus, dan entrance halaman yang singkat. Bukan animasi kaya seperti parallax, gerakan berulang, atau elemen yang melompat-lompat. Bila sebuah halaman terasa terlalu ramai secara gerak, yang dikurangi pertama kali adalah entrance dan stagger, bukan umpan balik tombol (lihat Bagian 8).

## 1. Animation Philosophy

Animasi merupakan bagian dari pengalaman pengguna, bukan sekadar dekorasi.

Setiap animasi harus memiliki tujuan, seperti:

- Memberikan feedback bahwa tombol benar-benar ditekan.
- Membantu pengguna memahami perubahan keadaan komponen (misalnya dokumentasi detail terbuka, hasil baru muncul setelah Hitung).
- Menunjukkan hubungan antara elemen sebelum dan sesudah perubahan (misalnya baris kriteria baru muncul di tempatnya).
- Membuat perpindahan antarbagian terasa natural.
- Memberikan kesan aplikasi yang responsif dan hidup.

Prinsip utama

1. **Playful:** Gerakan boleh terasa hidup dan berani, sesuai Neo-Brutalism — tetapi tetap terkendali.
2. **Purposeful:** Setiap animasi memiliki alasan untuk digunakan.
3. **Snappy:** Gerakan terasa cepat dan tegas, tidak lambat dan melayang.
4. **Consistent:** Durasi dan karakter animasi memiliki standar yang seragam.
5. **Responsive:** Animasi tetap nyaman pada perangkat mobile maupun desktop.
6. **Accessible:** Pengguna yang mengurangi preferensi animasi tetap dapat menggunakan aplikasi dengan nyaman.

Design principle:

> Motion should explain, respond, and guide — never distract.

Pada AHP-Spot, prinsip ini berarti: animasi boleh menegaskan bahwa tombol Hitung sudah ditekan, bahwa dokumentasi detail sudah terbuka, atau bahwa baris kriteria baru sudah ditambahkan — tetapi tidak boleh mengalihkan perhatian dari tabel perhitungan itu sendiri.

---

## 2. Animation Tokens

Seluruh animasi harus menggunakan standar durasi dan easing yang konsisten.

### 2.1 Duration Scale

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `duration-instant` | `100ms` | Umpan balik tekan tombol |
| `duration-fast` | `150ms` | Hover, fokus, toggle kecil |
| `duration-base` | `200ms` | Spill dokumentasi, munculnya hasil |
| `duration-slow` | `300ms` | Entrance halaman (maksimal) |

Jangan memakai durasi di atas 300ms untuk animasi apa pun di proyek ini, kecuali transisi halaman yang memang tidak ada (satu halaman).

### 2.2 Easing

| Token | Nilai | Dipakai untuk |
|---|---|---|
| `ease-out` | `cubic-bezier(0.22, 1, 0.36, 1)` | Sebagian besar animasi (masuk dan membuka) |
| `ease-snap` | `cubic-bezier(0.34, 1.56, 0.64, 1)` | Tombol dan elemen yang "melenting" sedikit — pakai secukupnya |
| `ease-linear` | `linear` | Hanya untuk indikator loading yang berputar (bila ada) |

Jangan memakai easing yang lambat dan melayang (`ease-in-out` yang panjang) untuk umpan balik tombol — tombol harus terasa ditekan, bukan melayang.

### 2.3 Transform dan shadow saat interaksi

| Keadaan | Transform | Shadow |
|---|---|---|
| Tombol normal | `translate(0, 0)` | `3px 3px 0 #111111` |
| Tombol hover | `translate(-1px, -1px)` | `4px 4px 0 #111111` |
| Tombol ditekan (`:active`) | `translate(2px, 2px)` | `1px 1px 0 #111111` |
| Kartu hover | `translate(-2px, -2px)` | `6px 6px 0 #111111` |

Perubahan shadow dan transform di atas adalah animasi utama Neo-Brutalism di proyek ini. Durasi: `150ms`, easing `ease-out` (tombol ditekan boleh `100ms`).

## 3. Pola Animasi per Komponen

### 3.1 Tombol Hitung dan tombol lain

- Hover: geser -1px dan shadow membesar (lihat §2.3), durasi 150ms.
- Ditekan: geser +2px dan shadow mengecil menjadi 1px, durasi 100ms — ini yang membuat tombol terasa benar-benar ditekan.
- Loading saat Hitung: tombol nonaktif, teks berubah menjadi "Menghitung…" (tanpa animasi berputar yang mencolok; bila memakai spinner, pakai yang sederhana dan kecil).

### 3.2 Tambah / hapus kriteria dan alternatif

- Baris baru muncul dengan fade + geser ke bawah sedikit (8px → 0), durasi 200ms, `ease-out`.
- Baris yang dihapus menghilang dengan fade cepat (150ms); matriks yang terkait diperbarui tanpa animasi yang mencolok.
- Jangan menganimasikan seluruh halaman saat satu baris ditambah — hanya baris itu dan matriks yang berubah.

### 3.3 Spill dokumentasi detail (KF-09)

- Membuka: tinggi dan opacity berubah halus, durasi 200ms, `ease-out`. Ikon panah berputar 180° dalam 150ms.
- Menutup: kebalikannya, durasi 150ms.
- Isi dokumentasi tidak dianimasikan per baris (tidak ada stagger) — tabel perhitungan harus langsung terbaca begitu terbuka.

### 3.4 Hasil baru setelah Hitung

- Bagian Hasil muncul dengan fade + geser ke atas sedikit (8px → 0), durasi 200ms, `ease-out`.
- Bila ada peringatan CR diblokir, kartu peringatan muncul dengan cara yang sama, tetapi tanpa goyangan atau animasi yang menarik perhatian berlebihan.
- Angka skor dan peringkat tidak dianimasikan menghitung naik (count-up) — tampilkan langsung nilainya. Keterbacaan lebih penting daripada efek.

### 3.5 Entrance halaman

- Header dan bagian pertama muncul dengan fade + geser ke atas sedikit, durasi 300ms maksimal, sekali saat halaman dimuat.
- Bagian di bawah lipatan tidak memakai scroll reveal yang berat; bila dipakai, hanya fade singkat saat pertama terlihat, tanpa stagger per kartu.
- Jangan memakai entrance yang membuat pengguna menunggu sebelum bisa mengisi form.

### 3.6 Hover kartu dan tabel

- Kartu: hover mengangkat sedikit (lihat §2.3), durasi 150ms.
- Baris tabel: hover memakai latar kuning lembut (`#FFF3B0`) tanpa animasi transform — tabel tidak boleh bergeser saat dibaca.
- Dropdown dan input: fokus memakai outline hitam tebal + hard shadow (lihat tema), durasi 150ms.

## 4. Yang Tidak Boleh Dianimasikan

- Tabel matriks dan angka perhitungan: tidak ada animasi per sel, tidak ada count-up, tidak ada stagger.
- Dekorasi geometris: tidak bergerak, tidak berkedip, tidak berubah warna saat scroll.
- Teks: tidak ada animasi mengetik (typewriter) dan tidak ada teks yang bergerak masuk dari samping.
- Tidak ada parallax, tidak ada gerakan berulang (infinite), tidak ada elemen yang melompat-lompat sendiri.

## 5. Aksesibilitas — Reduced Motion

Hormati `prefers-reduced-motion: reduce`:

- Semua durasi menjadi `0ms` (atau mendekati 0) dan semua transform dihilangkan; perubahan state tetap terjadi, hanya tanpa gerakan.
- Tombol tetap memberi umpan balik lewat perubahan warna/shadow secara instan, bukan lewat gerakan.
- Spill dokumentasi tetap membuka/menutup, hanya tanpa transisi tinggi.

Implementasikan dengan media query di CSS dan, bila memakai Alpine.js transition, periksa preferensi yang sama. Jangan mengandalkan JavaScript saja.

## 6. Performa

- Animasikan hanya `transform` dan `opacity` (dan perubahan shadow yang kecil) — jangan menganimasikan `width`, `height` (kecuali spill yang memang perlu), `top`, atau `left` secara langsung.
- Jangan memakai animasi yang memicu layout ulang di tabel besar (matriks 10×10).

## 7. Checklist Sebelum Disebut Selesai

1. Tombol Hitung terasa ditekan (shadow mengecil + geser) dan kembali normal setelah dilepas.
2. Spill dokumentasi membuka/menutup dengan halus dan ikon panahnya berputar.
3. Baris baru muncul tanpa menggerakkan seluruh halaman.
4. Hasil baru muncul tanpa count-up dan tanpa stagger.
5. Dengan `prefers-reduced-motion` aktif, semua perubahan tetap terjadi tanpa gerakan.
6. Di lebar 390px, tidak ada animasi yang membuat layout bergeser atau teks terpotong.

## 8. Bila Halaman Terasa Terlalu Ramai

Kurangi dengan urutan ini:

1. Hilangkan entrance dan stagger dulu.
2. Kurangi hover kartu (biarkan hanya tombol yang beranimasi).
3. Persingkat durasi spill menjadi 150ms.
4. Terakhir, kurangi umpan balik tombol — tetapi jangan hilangkan sepenuhnya, karena itu identitas Neo-Brutalism di proyek ini.
