<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AHP-Spot — Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan</title>
    <meta name="description" content="Kalkulator Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode Analytical Hierarchy Process (AHP) konvensional Saaty 1–9.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF6E9] text-[#111111] antialiased selection:bg-[#FFDE59] selection:text-[#111111]">
    @php
        $konfigurasiAlpine = [
            'isianAwal' => $isian,
            'dataContoh' => $dataContoh,
            'dataReset' => $dataReset,
            'pilihanSaaty' => $pilihanSaaty,
            'adaHasil' => $hasil !== null,
            'galatServer' => $errors->toArray(),
        ];
    @endphp

    <div
        x-data="ahpSpotApp(@js($konfigurasiAlpine))"
        @keydown.escape.window="if (modalKonfirmasi.terbuka) tutupModal()"
        class="mx-auto max-w-[1100px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10 space-y-12"
    >
        {{-- HEADER HALAMAN --}}
        <header class="nb-header-panel nb-animate-entrance p-6 sm:p-8 relative overflow-hidden">
            {{-- Dekorasi geometris statis sederhana (Neo-Brutalism §1 & Motion §4: tidak bergerak) --}}
            <div class="pointer-events-none hidden md:block absolute right-6 top-6 h-5 w-5 rounded-full border-2 border-[#111111] bg-[#2DD4BF]" aria-hidden="true"></div>
            <div class="pointer-events-none hidden md:block absolute right-14 top-6 h-5 w-5 border-2 border-[#111111] bg-[#A78BFA]" aria-hidden="true"></div>

            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="nb-badge bg-white text-[#111111]">
                        Metode AHP Konvensional &middot; Skala Saaty 1–9
                    </span>
                    <span class="nb-badge bg-[#2DD4BF] text-[#111111]">
                        Publik &middot; Tanpa Login
                    </span>
                </div>

                <div class="max-w-3xl">
                    <h1 class="font-display text-[28px] sm:text-[36px] lg:text-[40px] leading-tight text-[#111111]">
                        AHP-Spot
                    </h1>
                    <p class="font-grotesk mt-1 text-base sm:text-lg font-bold text-[#111111]">
                        Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan Menggunakan Metode Analytical Hierarchy Process (AHP)
                    </p>
                    <p class="font-inter mt-2 text-sm sm:text-base text-[#111111]">
                        Tentukan kriteria dan alternatif lokasi usaha rumah makan Anda sendiri, bandingkan berpasangan dengan skala Saaty 1–9, lalu lihat bobot prioritas, uji konsistensi (CR), skor akhir, peringkat, serta dokumentasi perhitungannya secara transparan.
                    </p>
                </div>

                <div class="rounded-lg border-2 border-[#111111] bg-white px-4 py-3 font-inter text-xs sm:text-sm text-[#111111]">
                    <strong>Penting untuk dipahami:</strong> Sistem ini menghitung <strong>peringkat preferensi lokasi</strong> dari penilaian perbandingan berpasangan yang Anda isi — <strong>bukan</strong> penentu atau jaminan keuntungan rupiah secara langsung. Data awal yang terisi adalah data contoh (dummy) untuk memperagakan cara kerja metode AHP.
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button
                        type="button"
                        @click="mintaKonfirmasiContoh()"
                        class="nb-btn nb-btn-secondary px-4 py-2.5 text-sm sm:text-base"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                            <path d="M3 3v5h5"></path>
                        </svg>
                        Muat data contoh
                    </button>

                    <button
                        type="button"
                        @click="mintaKonfirmasiReset()"
                        class="nb-btn nb-btn-danger-outline px-4 py-2.5 text-sm sm:text-base"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        Reset
                    </button>

                    <a
                        href="#bagian-hasil"
                        class="nb-btn nb-btn-secondary px-4 py-2.5 text-sm sm:text-base sm:ml-auto"
                    >
                        Lompat ke Hasil
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- RINGKASAN KESALAHAN VALIDASI SERVER (BILA ADA) --}}
        @if ($errors->any())
            <div
                class="nb-card bg-[#FECACA] p-5 sm:p-6"
                role="alert"
                aria-live="assertive"
            >
                <div class="flex items-start gap-3">
                    <svg class="h-6 w-6 shrink-0 text-[#DC2626] mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div>
                        <h2 class="font-grotesk text-base sm:text-lg font-bold text-[#111111]">
                            Perhitungan belum dapat dijalankan karena ada isian yang perlu diperbaiki:
                        </h2>
                        <ul class="mt-2 list-disc pl-5 space-y-1 font-inter text-sm text-[#111111]">
                            @foreach ($errors->all() as $pesanError)
                                <li>{{ $pesanError }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- FORM UTAMA SATU HALAMAN --}}
        <form
            id="form-ahp"
            method="POST"
            action="{{ route('ahp.hitung') }}"
            @submit="saatSubmitForm($event)"
            class="space-y-12"
            novalidate
        >
            @csrf

            {{-- BAGIAN 1: KRITERIA (KF-01) --}}
            <section aria-labelledby="judul-langkah-1" class="space-y-4">
                <div>
                    <span class="nb-badge bg-[#2DD4BF] text-[#111111] mb-2">Langkah 1</span>
                    <h2 id="judul-langkah-1" class="font-display text-xl sm:text-2xl text-[#111111]">
                        Kelola Kriteria Penilaian
                    </h2>
                    <p class="font-inter mt-1 text-sm sm:text-base text-[#44403C]">
                        Tentukan <strong>2 hingga 10 kriteria</strong> yang menjadi dasar pemilihan lokasi rumah makan beserta jenisnya (<em>Cost</em> atau <em>Benefit</em>).
                    </p>
                </div>

                <div class="nb-card p-5 sm:p-6 space-y-4">
                    <div class="space-y-3">
                        <template x-for="(krit, idx) in kriteria" :key="krit.uid">
                            <div class="nb-animate-row rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-start">
                                    {{-- Kode Kriteria --}}
                                    <div class="md:col-span-1 flex items-center justify-between md:block">
                                        <span class="font-grotesk text-xs font-bold uppercase text-[#44403C] block mb-1">Kode</span>
                                        <span
                                            class="inline-flex items-center justify-center rounded-lg border-2 border-[#111111] bg-[#FFDE59] px-3 py-2 font-grotesk text-sm font-bold text-[#111111]"
                                            x-text="kodeKriteria(idx)"
                                        ></span>
                                    </div>

                                    {{-- Input Nama Kriteria --}}
                                    <div class="md:col-span-5">
                                        <label
                                            class="block font-grotesk text-sm font-bold text-[#111111] mb-1"
                                            :for="'kriteria-nama-' + idx"
                                            x-text="'Nama Kriteria ' + kodeKriteria(idx)"
                                        ></label>
                                        <input
                                            type="text"
                                            maxlength="100"
                                            :id="'kriteria-nama-' + idx"
                                            :name="'kriteria[' + idx + '][nama]'"
                                            x-model="krit.nama"
                                            @input="delete galatKlien['kriteria_' + idx]; tandaiPerubahan('kriteria.' + idx + '.nama')"
                                            placeholder="Contoh: Biaya sewa"
                                            class="nb-input w-full"
                                            :class="(galatKlien['kriteria_' + idx] || pesanGalatServer('kriteria.' + idx + '.nama')) ? 'nb-input-error' : ''"
                                            required
                                        >
                                        <p
                                            x-show="galatKlien['kriteria_' + idx] || pesanGalatServer('kriteria.' + idx + '.nama')"
                                            x-text="galatKlien['kriteria_' + idx] || pesanGalatServer('kriteria.' + idx + '.nama')"
                                            class="font-inter mt-1.5 text-xs font-semibold text-[#DC2626]"
                                        ></p>
                                    </div>

                                    {{-- Dropdown Jenis Cost / Benefit --}}
                                    <div class="md:col-span-4">
                                        <label
                                            class="block font-grotesk text-sm font-bold text-[#111111] mb-1"
                                            :for="'kriteria-jenis-' + idx"
                                            x-text="'Jenis Kriteria ' + kodeKriteria(idx)"
                                        ></label>
                                        <select
                                            :id="'kriteria-jenis-' + idx"
                                            :name="'kriteria[' + idx + '][jenis]'"
                                            x-model="krit.jenis"
                                            @change="tandaiPerubahan('kriteria.' + idx + '.jenis')"
                                            class="nb-select w-full"
                                        >
                                            <option value="cost">Cost (Biaya / Beban)</option>
                                            <option value="benefit">Benefit (Manfaat / Keuntungan)</option>
                                        </select>
                                        <p
                                            class="font-inter mt-1.5 text-xs text-[#44403C]"
                                            x-text="keteranganJenis(krit.jenis)"
                                        ></p>
                                    </div>

                                    {{-- Tombol Hapus Kriteria --}}
                                    <div class="md:col-span-2 md:pt-6 flex flex-col items-stretch">
                                        <button
                                            type="button"
                                            @click="hapusKriteria(idx)"
                                            :disabled="kriteria.length <= 2"
                                            :aria-label="'Hapus kriteria ' + kodeKriteria(idx)"
                                            class="nb-btn nb-btn-danger-outline px-3 py-2.5 text-sm w-full"
                                        >
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                        <span
                                            x-show="kriteria.length <= 2"
                                            class="font-inter mt-1 text-[11px] text-center text-[#44403C]"
                                        >
                                            Min. 2 kriteria
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Footer Tambah Kriteria & Info Batas --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2 border-t-2 border-[#E7E5E4]">
                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                @click="tambahKriteria()"
                                :disabled="kriteria.length >= 10"
                                class="nb-btn nb-btn-add px-4 py-2.5 text-sm sm:text-base"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                Tambah kriteria
                            </button>

                            <span
                                x-show="kriteria.length >= 10"
                                class="font-inter text-xs sm:text-sm font-semibold text-[#44403C]"
                            >
                                Batas maksimal 10 kriteria telah tercapai.
                            </span>
                            <span
                                x-show="kriteria.length <= 2"
                                class="font-inter text-xs sm:text-sm font-semibold text-[#44403C]"
                            >
                                Batas minimal 2 kriteria aktif.
                            </span>
                        </div>

                        <div class="font-grotesk text-sm font-bold text-[#111111]">
                            Jumlah kriteria: <span x-text="kriteria.length"></span> / 10
                        </div>
                    </div>
                </div>
            </section>

            {{-- BAGIAN 2: ALTERNATIF (KF-02) --}}
            <section aria-labelledby="judul-langkah-2" class="space-y-4">
                <div>
                    <span class="nb-badge bg-[#A78BFA] text-[#111111] mb-2">Langkah 2</span>
                    <h2 id="judul-langkah-2" class="font-display text-xl sm:text-2xl text-[#111111]">
                        Kelola Alternatif Lokasi Rumah Makan
                    </h2>
                    <p class="font-inter mt-1 text-sm sm:text-base text-[#44403C]">
                        Masukkan <strong>2 hingga 6 kandidat lokasi</strong> yang akan dibandingkan. Setiap nama alternatif wajib unik agar label matriks tidak membingungkan.
                    </p>
                </div>

                <div class="nb-card p-5 sm:p-6 space-y-4">
                    <div class="space-y-3">
                        <template x-for="(alt, idx) in alternatif" :key="alt.uid">
                            <div class="nb-animate-row rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-start">
                                    {{-- Kode Alternatif --}}
                                    <div class="md:col-span-1 flex items-center justify-between md:block">
                                        <span class="font-grotesk text-xs font-bold uppercase text-[#44403C] block mb-1">Kode</span>
                                        <span
                                            class="inline-flex items-center justify-center rounded-lg border-2 border-[#111111] bg-[#A78BFA] px-3 py-2 font-grotesk text-sm font-bold text-[#111111]"
                                            x-text="kodeAlternatif(idx)"
                                        ></span>
                                    </div>

                                    {{-- Input Nama Alternatif --}}
                                    <div class="md:col-span-9">
                                        <label
                                            class="block font-grotesk text-sm font-bold text-[#111111] mb-1"
                                            :for="'alternatif-nama-' + idx"
                                            x-text="'Nama Alternatif Lokasi ' + kodeAlternatif(idx)"
                                        ></label>
                                        <input
                                            type="text"
                                            maxlength="100"
                                            :id="'alternatif-nama-' + idx"
                                            :name="'alternatif[' + idx + '][nama]'"
                                            x-model="alt.nama"
                                            @input="delete galatKlien['alternatif_' + idx]; tandaiPerubahan('alternatif.' + idx + '.nama')"
                                            placeholder="Contoh: Dekat perkantoran"
                                            class="nb-input w-full"
                                            :class="(galatKlien['alternatif_' + idx] || cekDuplikatAlternatif(idx) || pesanGalatServer('alternatif.' + idx + '.nama')) ? 'nb-input-error' : ''"
                                            required
                                        >
                                        <p
                                            x-show="galatKlien['alternatif_' + idx] || cekDuplikatAlternatif(idx) || pesanGalatServer('alternatif.' + idx + '.nama')"
                                            x-text="galatKlien['alternatif_' + idx] || cekDuplikatAlternatif(idx) || pesanGalatServer('alternatif.' + idx + '.nama')"
                                            class="font-inter mt-1.5 text-xs font-semibold text-[#DC2626]"
                                        ></p>
                                    </div>

                                    {{-- Tombol Hapus Alternatif --}}
                                    <div class="md:col-span-2 md:pt-6 flex flex-col items-stretch">
                                        <button
                                            type="button"
                                            @click="hapusAlternatif(idx)"
                                            :disabled="alternatif.length <= 2"
                                            :aria-label="'Hapus alternatif ' + kodeAlternatif(idx)"
                                            class="nb-btn nb-btn-danger-outline px-3 py-2.5 text-sm w-full"
                                        >
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                        <span
                                            x-show="alternatif.length <= 2"
                                            class="font-inter mt-1 text-[11px] text-center text-[#44403C]"
                                        >
                                            Min. 2 alternatif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Footer Tambah Alternatif & Info Batas --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2 border-t-2 border-[#E7E5E4]">
                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                @click="tambahAlternatif()"
                                :disabled="alternatif.length >= 6"
                                class="nb-btn nb-btn-add px-4 py-2.5 text-sm sm:text-base"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                Tambah alternatif
                            </button>

                            <span
                                x-show="alternatif.length >= 6"
                                class="font-inter text-xs sm:text-sm font-semibold text-[#44403C]"
                            >
                                Batas maksimal 6 alternatif telah tercapai.
                            </span>
                            <span
                                x-show="alternatif.length <= 2"
                                class="font-inter text-xs sm:text-sm font-semibold text-[#44403C]"
                            >
                                Batas minimal 2 alternatif aktif.
                            </span>
                        </div>

                        <div class="font-grotesk text-sm font-bold text-[#111111]">
                            Jumlah alternatif: <span x-text="alternatif.length"></span> / 6
                        </div>
                    </div>
                </div>
            </section>

            {{-- BAGIAN 3: PERBANDINGAN KRITERIA (KF-03) --}}
            <section aria-labelledby="judul-langkah-3" class="space-y-4">
                <div>
                    <span class="nb-badge bg-[#FFDE59] text-[#111111] mb-2">Langkah 3</span>
                    <h2 id="judul-langkah-3" class="font-display text-xl sm:text-2xl text-[#111111]">
                        Perbandingan Berpasangan Antar-Kriteria
                    </h2>
                    <p class="font-inter mt-1 text-sm sm:text-base text-[#44403C]">
                        Isi sel di atas diagonal (putih) menggunakan skala Saaty 1–9. Diagonal selalu <strong>1</strong>, sedangkan sel di bawah diagonal (kuning lembut) terisi otomatis sebagai nilai kebalikan <strong>1/n</strong>.
                    </p>
                </div>

                {{-- Panduan Ringkas Skala Saaty 1–9 --}}
                <div class="rounded-xl border-2 border-[#111111] bg-[#FDF0D5] px-4 py-3 font-inter text-xs sm:text-sm text-[#111111]">
                    <span class="font-grotesk font-bold">Panduan Skala Saaty 1–9:</span>
                    <strong>1</strong> Sama penting &middot;
                    <strong>3</strong> Sedikit lebih penting &middot;
                    <strong>5</strong> Lebih penting &middot;
                    <strong>7</strong> Sangat penting &middot;
                    <strong>9</strong> Mutlak lebih penting &middot;
                    <strong>2, 4, 6, 8</strong> Nilai antara &middot;
                    <strong>1/2–1/9</strong> Kebalikan bila kriteria/alternatif pada kolom lebih diutamakan daripada baris.
                </div>

                <x-matrix tipe="kriteria" :pilihan-saaty="$pilihanSaaty" />
            </section>

            {{-- BAGIAN 4: PERBANDINGAN ALTERNATIF PER KRITERIA (KF-04) --}}
            <section aria-labelledby="judul-langkah-4" class="space-y-5">
                <div>
                    <span class="nb-badge bg-[#FB923C] text-[#111111] mb-2">Langkah 4</span>
                    <h2 id="judul-langkah-4" class="font-display text-xl sm:text-2xl text-[#111111]">
                        Perbandingan Berpasangan Alternatif per Kriteria
                    </h2>
                    <p class="font-inter mt-1 text-sm sm:text-base text-[#44403C]">
                        Bandingkan setiap pasang lokasi rumah makan untuk masing-masing kriteria (<span x-text="kriteria.length"></span> matriks berukuran <span x-text="alternatif.length + '×' + alternatif.length"></span>).
                    </p>
                </div>

                <div class="space-y-6">
                    <template x-for="(krit, kIdx) in kriteria" :key="'panel_alt_' + krit.uid">
                        <div>
                            <x-matrix tipe="alternatif" :pilihan-saaty="$pilihanSaaty" />
                        </div>
                    </template>
                </div>
            </section>

            {{-- PANEL TOMBOL HITUNG UTAMA (Setelah Bagian 4, mudah dijangkau) --}}
            <div class="nb-card bg-[#FFDE59] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="font-display text-lg sm:text-xl text-[#111111]">
                        Siap Menghitung Prioritas Lokasi?
                    </h2>
                    <p class="font-inter text-sm text-[#111111] mt-0.5">
                        Seluruh perhitungan bobot, &lambda; maks, CI, CR, skor akhir, dan peringkat dijalankan di server dengan metode AHP konvensional.
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="sedangMenghitung"
                    class="nb-btn nb-btn-primary px-7 py-3.5 text-base sm:text-lg w-full sm:w-auto shrink-0"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                        <line x1="8" y1="6" x2="16" y2="6"></line>
                        <line x1="8" y1="10" x2="10" y2="10"></line>
                        <line x1="14" y1="10" x2="16" y2="10"></line>
                        <line x1="8" y1="14" x2="10" y2="14"></line>
                        <line x1="14" y1="14" x2="16" y2="14"></line>
                        <line x1="8" y1="18" x2="16" y2="18"></line>
                    </svg>
                    <span x-text="sedangMenghitung ? 'Menghitung…' : 'Hitung AHP'">Hitung AHP</span>
                </button>
            </div>
        </form>

        {{-- BAGIAN 5: HASIL & DOKUMENTASI PERHITUNGAN (KF-05 s.d. KF-09) --}}
        <x-hasil :hasil="$hasil" :tabel-ri="$tabelRi" />

        {{-- FOOTER RINGKAS --}}
        <footer class="border-t-2 border-[#111111] pt-6 pb-4 font-inter text-xs sm:text-sm text-[#44403C] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <strong class="font-grotesk text-[#111111]">AHP-Spot v1</strong> &mdash; Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Rumah Makan (Metode AHP Saaty 1–9).
            </div>
            <div>
                Hasil perhitungan merupakan rekomendasi preferensi lokasi, bukan jaminan keuntungan rupiah.
            </div>
        </footer>

        {{-- MODAL KONFIRMASI NEO-BRUTALISM (Reset & Muat Data Contoh — KF-10 & DESIGN §5) --}}
        <div
            x-cloak
            x-show="modalKonfirmasi.terbuka"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#111111]/60 p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-modal-konfirmasi"
        >
            <div
                @click.outside="tutupModal()"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="nb-card-hero max-w-md w-full bg-white p-6 space-y-4"
            >
                <div class="flex items-start justify-between gap-3">
                    <h3
                        id="judul-modal-konfirmasi"
                        class="font-display text-xl text-[#111111]"
                        x-text="modalKonfirmasi.judul"
                    ></h3>
                </div>
                <p
                    class="font-inter text-sm sm:text-base text-[#44403C]"
                    x-text="modalKonfirmasi.pesan"
                ></p>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                    <button
                        type="button"
                        @click="tutupModal()"
                        class="nb-btn nb-btn-secondary px-4 py-2.5 text-sm"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        @click="jalankanKonfirmasi()"
                        class="nb-btn px-4 py-2.5 text-sm"
                        :class="modalKonfirmasi.jenis === 'reset' ? 'nb-btn-primary' : 'nb-btn-add'"
                        x-text="modalKonfirmasi.labelKonfirmasi"
                    ></button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
