# Perhitungan Manual AHP — Pemilihan Lokasi Usaha Rumah Makan

**Sistem:** Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode Analytical Hierarchy Process (AHP)
**Tujuan:** lokasi terbaik untuk mencapai keuntungan terbanyak
**Sumber data:** `Pemilihan_Rumah_Makan_Menggunakan_Perhitungan_AHP.xlsx` (diunggah Aldi, 2026-11-27)
**Pembaruan 2026-11-27 malam:** di file Excel Aldi, sheet alternatif sudah diganti nama dari A1–A6 menjadi **C1–C6** (terlihat di screenshot 27 Nov); semua rujukan sheet di dokumen ini sudah disesuaikan ke C1–C6. Rumus lama yang masih menulis `'A1'!…` akan `#REF!` di file yang sudah diganti nama itu. Salinan Excel di workspace masih versi unggahan awal (sheet A1–A6) — jangan jadikan patokan untuk nama sheet.
**Metode:** normalisasi kolom lalu rata-rata baris (aproksimasi vektor eigen) — sama seperti Excel, supaya hasil web dan Excel identik.
**Catatan penting:** semua angka awal adalah **data dummy** (tertulis di sheet Petunjuk) dan wajib diganti hasil wawancara/observasi. Tidak ada kriteria yang mengukur keuntungan rupiah secara langsung — keuntungan hanya diproksi lewat sewa murah, arus pengunjung, dan seterusnya.

## Kriteria dan alternatif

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

Untuk kriteria cost (C1, C4), perbandingan sudah dibuat berdasarkan preferensi: lokasi yang lebih murah / lebih sedikit pesaing mendapat nilai preferensi lebih tinggi. Jangan memasukkan angka biaya mentah langsung sebagai bobot AHP.

Rumus yang dipakai di setiap matriks: bobot = rata-rata baris matriks ternormalisasi; λ maks = Σ (jumlah kolom × bobot); CI = (λ maks − n) / (n − 1); CR = CI / RI. Konsisten bila CR ≤ 0,10. RI n=6 adalah 1,24; RI n=4 adalah 0,90. Selisih 0,0001–0,0003 pada penjumlahan akhir wajar karena angka di bawah sudah dibulatkan 4 desimal.

---

## 1. Matriks kriteria dan bobotnya

Matriks awal (baris dibaca terhadap kolom):

|  | C1 | C2 | C3 | C4 | C5 | C6 |
|---|---|---|---|---|---|---|
| C1 | 1 | 3 | 2 | 4 | 3 | 5 |
| C2 | 1/3 | 1 | 2 | 3 | 2 | 3 |
| C3 | 1/2 | 1/2 | 1 | 2 | 2 | 3 |
| C4 | 1/4 | 1/3 | 1/2 | 1 | 1/2 | 2 |
| C5 | 1/3 | 1/2 | 1/2 | 2 | 1 | 2 |
| C6 | 1/5 | 1/3 | 1/3 | 1/2 | 1/2 | 1 |
| **Jumlah kolom** | **2,6167** | **5,6667** | **6,3333** | **12,5000** | **9,0000** | **16,0000** |

Normalisasi: tiap sel dibagi jumlah kolomnya, lalu bobot = rata-rata baris.

|  | C1 | C2 | C3 | C4 | C5 | C6 | **Bobot** |
|---|---|---|---|---|---|---|---|
| C1 | 0,3822 | 0,5294 | 0,3158 | 0,3200 | 0,3333 | 0,3125 | **0,3655** |
| C2 | 0,1274 | 0,1765 | 0,3158 | 0,2400 | 0,2222 | 0,1875 | **0,2116** |
| C3 | 0,1911 | 0,0882 | 0,1579 | 0,1600 | 0,2222 | 0,1875 | **0,1678** |
| C4 | 0,0955 | 0,0588 | 0,0789 | 0,0800 | 0,0556 | 0,1250 | **0,0823** |
| C5 | 0,1274 | 0,0882 | 0,0789 | 0,1600 | 0,1111 | 0,1250 | **0,1151** |
| C6 | 0,0764 | 0,0588 | 0,0526 | 0,0400 | 0,0556 | 0,0625 | **0,0577** |

Uji konsistensi kriteria:
λ maks = (2,6167×0,3655) + (5,6667×0,2116) + (6,3333×0,1678) + (12,5×0,0823) + (9×0,1151) + (16×0,0577) = **6,2056**
CI = (6,2056 − 6) / 5 = **0,0411**
CR = 0,0411 / 1,24 = **0,0332 ≤ 0,10 → konsisten**

---

## 2. Bobot lokal alternatif — dihitung manual satu per satu

### 2.1 C1 — Biaya sewa (sheet C1)

Matriks awal:

|  | A1 | A2 | A3 | A4 |
|---|---|---|---|---|
| A1 | 1 | 1/3 | 1/2 | 2 |
| A2 | 3 | 1 | 2 | 4 |
| A3 | 2 | 1/2 | 1 | 3 |
| A4 | 1/2 | 1/4 | 1/3 | 1 |
| **Jumlah kolom** | **6,5000** | **2,0833** | **3,8333** | **10,0000** |

Matriks ternormalisasi:

|  | A1 | A2 | A3 | A4 | **Bobot** |
|---|---|---|---|---|---|
| A1 | 0,1538 | 0,1600 | 0,1304 | 0,2000 | **0,1611** |
| A2 | 0,4615 | 0,4800 | 0,5217 | 0,4000 | **0,4658** |
| A3 | 0,3077 | 0,2400 | 0,2609 | 0,3000 | **0,2771** |
| A4 | 0,0769 | 0,1200 | 0,0870 | 0,1000 | **0,0960** |

Uji konsistensi: λ maks = (6,5000×0,1611) + (2,0833×0,4658) + (3,8333×0,2771) + (10,0000×0,0960) = **4,0395**; CI = (4,0395 − 4) / 3 = **0,0132**; CR = 0,0132 / 0,90 = **0,0146 → konsisten**.

### 2.2 C2 — Arus pengunjung (sheet C2)

Matriks awal:

|  | A1 | A2 | A3 | A4 |
|---|---|---|---|---|
| A1 | 1 | 1/2 | 1/4 | 3 |
| A2 | 2 | 1 | 1/2 | 4 |
| A3 | 4 | 2 | 1 | 5 |
| A4 | 1/3 | 1/4 | 1/5 | 1 |
| **Jumlah kolom** | **7,3333** | **3,7500** | **1,9500** | **13,0000** |

Matriks ternormalisasi:

|  | A1 | A2 | A3 | A4 | **Bobot** |
|---|---|---|---|---|---|
| A1 | 0,1364 | 0,1333 | 0,1282 | 0,2308 | **0,1572** |
| A2 | 0,2727 | 0,2667 | 0,2564 | 0,3077 | **0,2759** |
| A3 | 0,5455 | 0,5333 | 0,5128 | 0,3846 | **0,4941** |
| A4 | 0,0455 | 0,0667 | 0,1026 | 0,0769 | **0,0729** |

Uji konsistensi: λ maks = (7,3333×0,1572) + (3,7500×0,2759) + (1,9500×0,4941) + (13,0000×0,0729) = **4,0982**; CI = (4,0982 − 4) / 3 = **0,0327**; CR = 0,0327 / 0,90 = **0,0364 → konsisten**.

### 2.3 C3 — Aksesibilitas (sheet C3)

Matriks awal:

|  | A1 | A2 | A3 | A4 |
|---|---|---|---|---|
| A1 | 1 | 2 | 3 | 2 |
| A2 | 1/2 | 1 | 2 | 1 |
| A3 | 1/3 | 1/2 | 1 | 1/2 |
| A4 | 1/2 | 1 | 2 | 1 |
| **Jumlah kolom** | **2,3333** | **4,5000** | **8,0000** | **4,5000** |

Matriks ternormalisasi:

|  | A1 | A2 | A3 | A4 | **Bobot** |
|---|---|---|---|---|---|
| A1 | 0,4286 | 0,4444 | 0,3750 | 0,4444 | **0,4231** |
| A2 | 0,2143 | 0,2222 | 0,2500 | 0,2222 | **0,2272** |
| A3 | 0,1429 | 0,1111 | 0,1250 | 0,1111 | **0,1225** |
| A4 | 0,2143 | 0,2222 | 0,2500 | 0,2222 | **0,2272** |

Uji konsistensi: λ maks = (2,3333×0,4231) + (4,5000×0,2272) + (8,0000×0,1225) + (4,5000×0,2272) = **4,0121**; CI = (4,0121 − 4) / 3 = **0,0040**; CR = 0,0040 / 0,90 = **0,0045 → konsisten**.

### 2.4 C4 — Tingkat persaingan (sheet C4)

Matriks awal:

|  | A1 | A2 | A3 | A4 |
|---|---|---|---|---|
| A1 | 1 | 2 | 3 | 1/2 |
| A2 | 1/2 | 1 | 2 | 1/3 |
| A3 | 1/3 | 1/2 | 1 | 1/4 |
| A4 | 2 | 3 | 4 | 1 |
| **Jumlah kolom** | **3,8333** | **6,5000** | **10,0000** | **2,0833** |

Matriks ternormalisasi:

|  | A1 | A2 | A3 | A4 | **Bobot** |
|---|---|---|---|---|---|
| A1 | 0,2609 | 0,3077 | 0,3000 | 0,2400 | **0,2771** |
| A2 | 0,1304 | 0,1538 | 0,2000 | 0,1600 | **0,1611** |
| A3 | 0,0870 | 0,0769 | 0,1000 | 0,1200 | **0,0960** |
| A4 | 0,5217 | 0,4615 | 0,4000 | 0,4800 | **0,4658** |

Uji konsistensi: λ maks = (3,8333×0,2771) + (6,5000×0,1611) + (10,0000×0,0960) + (2,0833×0,4658) = **4,0395**; CI = (4,0395 − 4) / 3 = **0,0132**; CR = 0,0132 / 0,90 = **0,0146 → konsisten**.

### 2.5 C5 — Visibilitas lokasi (sheet C5)

Matriks awal:

|  | A1 | A2 | A3 | A4 |
|---|---|---|---|---|
| A1 | 1 | 3 | 2 | 5 |
| A2 | 1/3 | 1 | 1/2 | 3 |
| A3 | 1/2 | 2 | 1 | 4 |
| A4 | 1/5 | 1/3 | 1/4 | 1 |
| **Jumlah kolom** | **2,0333** | **6,3333** | **3,7500** | **13,0000** |

Matriks ternormalisasi:

|  | A1 | A2 | A3 | A4 | **Bobot** |
|---|---|---|---|---|---|
| A1 | 0,4918 | 0,4737 | 0,5333 | 0,3846 | **0,4709** |
| A2 | 0,1639 | 0,1579 | 0,1333 | 0,2308 | **0,1715** |
| A3 | 0,2459 | 0,3158 | 0,2667 | 0,3077 | **0,2840** |
| A4 | 0,0984 | 0,0526 | 0,0667 | 0,0769 | **0,0736** |

Uji konsistensi: λ maks = (2,0333×0,4709) + (6,3333×0,1715) + (3,7500×0,2840) + (13,0000×0,0736) = **4,0659**; CI = (4,0659 − 4) / 3 = **0,0220**; CR = 0,0220 / 0,90 = **0,0244 → konsisten**.

### 2.6 C6 — Fasilitas pendukung (sheet C6)

Matriks awal:

|  | A1 | A2 | A3 | A4 |
|---|---|---|---|---|
| A1 | 1 | 1/2 | 2 | 1/3 |
| A2 | 2 | 1 | 3 | 1/2 |
| A3 | 1/2 | 1/3 | 1 | 1/4 |
| A4 | 3 | 2 | 4 | 1 |
| **Jumlah kolom** | **6,5000** | **3,8333** | **10,0000** | **2,0833** |

Matriks ternormalisasi:

|  | A1 | A2 | A3 | A4 | **Bobot** |
|---|---|---|---|---|---|
| A1 | 0,1538 | 0,1304 | 0,2000 | 0,1600 | **0,1611** |
| A2 | 0,3077 | 0,2609 | 0,3000 | 0,2400 | **0,2771** |
| A3 | 0,0769 | 0,0870 | 0,1000 | 0,1200 | **0,0960** |
| A4 | 0,4615 | 0,5217 | 0,4000 | 0,4800 | **0,4658** |

Uji konsistensi: λ maks = (6,5000×0,1611) + (3,8333×0,2771) + (10,0000×0,0960) + (2,0833×0,4658) = **4,0395**; CI = (4,0395 − 4) / 3 = **0,0132**; CR = 0,0132 / 0,90 = **0,0146 → konsisten**.

### Rekap bobot lokal

| Alternatif | C1 | C2 | C3 | C4 | C5 | C6 |
|---|---|---|---|---|---|---|
| A1 Tepi jalan raya | 0,1611 | 0,1572 | 0,4231 | 0,2771 | 0,4709 | 0,1611 |
| A2 Dekat perkantoran | 0,4658 | 0,2759 | 0,2272 | 0,1611 | 0,1715 | 0,2771 |
| A3 Dekat kampus | 0,2771 | 0,4941 | 0,1225 | 0,0960 | 0,2840 | 0,0960 |
| A4 Dekat rumah sakit | 0,0960 | 0,0729 | 0,2272 | 0,4658 | 0,0736 | 0,4658 |

Semua CR alternatif ≤ 0,10, jadi sampai tahap ini belum ada yang salah.

---

## 3. Skor akhir yang benar — Σ (bobot kriteria × bobot lokal)

A1 = (0,3655×0,1611) + (0,2116×0,1572) + (0,1678×0,4231) + (0,0823×0,2771) + (0,1151×0,4709) + (0,0577×0,1611)
= 0,0589 + 0,0333 + 0,0710 + 0,0228 + 0,0542 + 0,0093 = **0,2494**

A2 = (0,3655×0,4658) + (0,2116×0,2759) + (0,1678×0,2272) + (0,0823×0,1611) + (0,1151×0,1715) + (0,0577×0,2771)
= 0,1703 + 0,0584 + 0,0381 + 0,0133 + 0,0197 + 0,0160 = **0,3157**

A3 = (0,3655×0,2771) + (0,2116×0,4941) + (0,1678×0,1225) + (0,0823×0,0960) + (0,1151×0,2840) + (0,0577×0,0960)
= 0,1013 + 0,1045 + 0,0206 + 0,0079 + 0,0327 + 0,0055 = **0,2725**

A4 = (0,3655×0,0960) + (0,2116×0,0729) + (0,1678×0,2272) + (0,0823×0,4658) + (0,1151×0,0736) + (0,0577×0,4658)
= 0,0351 + 0,0154 + 0,0381 + 0,0383 + 0,0085 + 0,0269 = **0,1623**

**Peringkat benar: 1. A2 Dekat perkantoran (0,3157), 2. A3 Dekat kampus (0,2725), 3. A1 Tepi jalan raya kota (0,2494), 4. A4 Dekat rumah sakit (0,1623).** Pemenangnya **Dekat perkantoran**, bukan Tepi jalan raya kota seperti yang ditampilkan Excel.

---

## 4. Di mana Excel salah — bukti manualnya

Kesalahan bukan di matriks perbandingan dan bukan di uji konsistensi, melainkan **di tahap agregasi akhir saja**.

### 4.1 Kolom E sheet Hasil salah — bukan bobot lokal A1

Di file unggahan awal, E5:E10 semuanya `='A1'!F11` (copy-paste tanpa mengubah nama sheet). Di file Aldi per screenshot 27 Nov malam, E5 dan E10 memang 0,1611, tetapi E6–E9 malah berisi bobot kriteria (0,2116 / 0,1678 / 0,0823 / 0,1151) — jadi kolom E tetap bukan bobot lokal A1. Yang benar, dengan nama sheet yang sekarang (C1–C6):

- E5 `='C1'!F11` = 0,1611
- E6 `='C2'!F11` = 0,1572
- E7 `='C3'!F11` = 0,4231
- E8 `='C4'!F11` = 0,2771
- E9 `='C5'!F11` = 0,4709
- E10 `='C6'!F11` = 0,1611

Kalau kolom E tidak diperbaiki, skor A1 tetap salah walau F–H sudah benar.

### 4.2 Kolom bobot lokal A2–A4 tertimpa tabel Ringkasan Konsistensi

(Di file unggahan awal tabel ini di F–H; di file Aldi per screenshot 27 Nov di G–I, dengan satu kolom kosong di antaranya.)

Kolom bobot lokal A2, A3, A4 baris 5–10 seharusnya berisi bobot lokal, tetapi tertimpa tabel ringkasan CR. Akibatnya tabel yang dipakai rumus skor akhir isinya:

| Baris | Kolom A1 (E) | Kolom A2 (F) | Kolom A3 (G) | Kolom A4 (H) |
|---|---|---|---|---|
| C1 | 0,1611 | teks "Kriteria" | 0,0332 (CR kriteria) | teks "Konsisten" |
| C2 | 0,1611 | teks "C1" | 0,0146 (CR C1) | teks "Konsisten" |
| C3 | 0,1611 | teks "C2" | 0,0364 (CR C2) | teks "Konsisten" |
| C4 | 0,1611 | teks "C3" | 0,0045 (CR C3) | teks "Konsisten" |
| C5 | 0,1611 | teks "C4" | 0,0146 (CR C4) | teks "Konsisten" |
| C6 | 0,1611 | teks "C5" | 0,0244 (CR C5) | teks "Konsisten" |

### 4.3 Hitung manual dengan tabel salah itu — hasilnya persis angka Excel

- Skor A1 (Excel) = (0,3655+0,2116+0,1678+0,0823+0,1151+0,0577) × 0,1611 = 1,0000 × 0,1611 = **0,1611**
- Skor A2 (Excel) = bobot × teks = **0**
- Skor A3 (Excel) = (0,3655×0,0332) + (0,2116×0,0146) + (0,1678×0,0364) + (0,0823×0,0045) + (0,1151×0,0146) + (0,0577×0,0244) = **0,0248**
- Skor A4 (Excel) = bobot × teks = **0**

Itu persis angka tersimpan di file: A1 0,1611 peringkat 1, A3 0,0248 peringkat 2, A2 dan A4 0 peringkat 3.

### 4.4 Perbaikan di Excel (langkah final, sesuai chat 27 Nov malam)

1. **Pindahkan Ringkasan Konsistensi dulu:** blok G4:I11 (di file Aldi) di-Cut (`Ctrl+X`, jangan Copy supaya rumusnya ikut pindah), lalu Paste di **J4** — jadinya J4:L11. Isinya tidak berubah (Kriteria 0,0332; C1 0,0146; C2 0,0364; C3 0,0045; C4 0,0146; C5 0,0244; C6 0,0146; semua Konsisten). Baris "Kriteria" di ringkasan memang harus ada — itu CR matriks kriteria 6×6, jadi total 7 matriks; jangan dihapus.
2. **Ubah satu kolom Bobot Prioritas jadi 4 kolom:** E4 ganti jadi **A1**, F4 isi **A2**, G4 isi **A3**, H4 isi **A4**.
3. **Isi E5:H10 dengan rumus bobot lokal** (nama sheet sekarang C1–C6; per baris, bukan copy-paste baris 5 ke bawah karena nama sheet-nya tidak ikut berubah):
   - Baris C1: E5 `='C1'!F11`, F5 `='C1'!F12`, G5 `='C1'!F13`, H5 `='C1'!F14`
   - Baris C2: E6 `='C2'!F11`, F6 `='C2'!F12`, G6 `='C2'!F13`, H6 `='C2'!F14`
   - Baris C3: E7 `='C3'!F11`, F7 `='C3'!F12`, G7 `='C3'!F13`, H7 `='C3'!F14`
   - Baris C4: E8 `='C4'!F11`, F8 `='C4'!F12`, G8 `='C4'!F13`, H8 `='C4'!F14`
   - Baris C5: E9 `='C5'!F11`, F9 `='C5'!F12`, G9 `='C5'!F13`, H9 `='C5'!F14`
   - Baris C6: E10 `='C6'!F11`, F10 `='C6'!F12`, G10 `='C6'!F13`, H10 `='C6'!F14`
4. **Periksa rumus Skor Akhir** (sudah benar, jangan diubah): C15 `=SUMPRODUCT($D$5:$D$10,E$5:E$10)`, C16 pakai kolom F, C17 kolom G, C18 kolom H.
5. **Cek hasil:** Skor Akhir harus jadi A1 0,2494 (peringkat 3), A2 0,3157 (1), A3 0,2725 (2), A4 0,1623 (4). Kalau masih 0 atau 0,0248, ada sel F–H yang masih berisi teks, atau rumus yang masih pakai nama sheet lama `A1` (muncul `#REF!`).
6. **Satu teks kecil yang ketinggalan:** sel Catatan di sheet Hasil masih menulis "sheet A1–A6" — ubah jadi **"sheet C1–C6"** supaya konsisten dengan nama sheet yang baru.

Akar masalahnya kemungkinan nama sheet A1–A6 bentrok dengan kode alternatif A1–A4 — sheet itu sudah diganti nama jadi C1–C6 di file Aldi.

---

## Yang masih menunggu

Konsep sistemnya belum dijelaskan Aldi (katanya "nanti aja"), jadi dokumen ini hanya perhitungan manualnya — belum ada rancangan sistem, struktur kriteria/alternatif di web, atau rumus agregasi web. Setelah konsep dijelaskan, samakan struktur dan rumus agregasinya dengan Excel yang sudah diperbaiki ini, supaya hasil web dan Excel identik.
