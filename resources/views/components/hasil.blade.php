@props([
    'hasil' => null,
    'tabelRi' => [],
])

@php
    $fmt = static fn (float|int $angka): string => number_format((float) $angka, 4, ',', '.');
@endphp

<section id="bagian-hasil" class="scroll-mt-6 space-y-8">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="nb-badge bg-[#FFDE59] text-[#111111] mb-2">Langkah 5</span>
            <h2 class="font-display text-2xl sm:text-3xl text-[#111111]">
                Hasil Perhitungan &amp; Dokumentasi AHP
            </h2>
        </div>

        {{-- Pengulangan tombol Hitung di dekat Hasil bila halaman panjang (DESIGN §4) --}}
        <button
            type="submit"
            form="form-ahp"
            :disabled="sedangMenghitung"
            class="nb-btn nb-btn-primary px-5 py-2.5 text-sm sm:text-base w-full sm:w-auto"
        >
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

    {{-- Pemberitahuan bila form diubah sesudah hasil dihitung --}}
    <div
        x-cloak
        x-show="tampilkanHasilServer && sudahDiubahSejakHitung"
        class="nb-card bg-[#FFF3B0] p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
        role="status"
    >
        <p class="font-grotesk text-sm font-bold text-[#111111]">
            Isian kriteria, alternatif, atau perbandingan di atas telah diubah. Tekan tombol <strong>Hitung AHP</strong> untuk memperbarui hasil di bawah ini.
        </p>
    </div>

    {{-- State Kosong (Belum Dihitung / Setelah Reset) --}}
    <div
        @if ($hasil !== null) x-cloak x-show="!tampilkanHasilServer" @endif
        class="nb-card p-6 sm:p-8 bg-white"
    >
        <div class="flex flex-col sm:flex-row items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg border-2 border-[#111111] bg-[#FFDE59]">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 17v-6"></path>
                    <path d="M13 17V7"></path>
                    <path d="M17 17v-4"></path>
                    <path d="M3 3v18h18"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-grotesk text-lg font-bold text-[#111111]">
                    Belum Ada Hasil yang Ditampilkan
                </h3>
                <p class="font-inter mt-1 text-sm sm:text-base text-[#44403C]">
                    Data contoh pemilihan lokasi rumah makan sudah siap di atas. Tekan tombol <strong>Hitung AHP</strong> untuk menampilkan bobot kriteria, status konsistensi (CR), skor akhir, peringkat lokasi, serta dokumentasi perhitungan ringkas dan detail.
                </p>
            </div>
        </div>
    </div>

    @if ($hasil !== null)
        <div x-show="tampilkanHasilServer" class="nb-animate-result space-y-8">
            @if (! $hasil['lolos'])
                {{-- KF-06: Blokir Hasil bila ada CR > 0,10 --}}
                <div
                    class="nb-card-hero bg-[#FFC7D1] p-6 sm:p-8"
                    role="alert"
                    aria-live="assertive"
                >
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg border-2 border-[#111111] bg-[#FECACA]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span class="nb-badge bg-[#FECACA] text-[#7F1D1D] mb-2">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                Skor Akhir &amp; Peringkat Diblokir (CR &gt; 0,1000)
                            </span>
                            <h3 class="font-display text-xl sm:text-2xl text-[#111111]">
                                Penilaian Perbandingan Berpasangan Belum Konsisten
                            </h3>
                            <p class="font-inter mt-2 text-sm sm:text-base text-[#111111]">
                                Sesuai kaidah AHP Saaty, skor akhir dan peringkat lokasi <strong>tidak ditampilkan</strong> apabila terdapat satu atau lebih matriks dengan <em>Consistency Ratio</em> (CR) melebihi batas <strong>0,1000</strong>. Perbaiki perbandingan yang saling bertentangan pada matriks berikut, lalu tekan <strong>Hitung AHP</strong> kembali:
                            </p>

                            <ul class="mt-4 space-y-2.5">
                                @foreach ($hasil['matriks_tidak_konsisten'] as $itemGagal)
                                    <li class="rounded-lg border-2 border-[#111111] bg-white px-4 py-3 font-grotesk text-sm sm:text-base flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <span class="font-bold text-[#111111]">
                                            {{ $itemGagal['nama'] }}
                                        </span>
                                        <span class="nb-badge bg-[#FECACA] text-[#7F1D1D] tabular-nums self-start sm:self-auto">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                            CR = {{ $fmt($itemGagal['cr']) }} (&gt; 0,1000)
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @else
                {{-- KF-05 & KF-07: Kartu Hasil Utama — Skor Akhir & Peringkat --}}
                @php
                    $rekomendasiUtama = $hasil['peringkat'][0];
                @endphp
                <div class="nb-card-hero overflow-hidden bg-white">
                    <div class="border-b-[3px] border-[#111111] bg-[#FFDE59] p-6 sm:p-7">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <span class="nb-badge bg-white text-[#111111] mb-2">
                                    <svg class="h-4 w-4 text-[#16A34A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    Seluruh Matriks Konsisten (CR &le; 0,1000)
                                </span>
                                <h3 class="font-display text-2xl sm:text-3xl text-[#111111]">
                                    Rekomendasi Utama: {{ $rekomendasiUtama['kode'] }} — {{ $rekomendasiUtama['nama'] }}
                                </h3>
                            </div>
                            <div class="rounded-lg border-2 border-[#111111] bg-white px-4 py-3 text-left sm:text-right">
                                <div class="font-grotesk text-xs font-bold uppercase tracking-wide text-[#44403C]">
                                    Skor Preferensi Tertinggi
                                </div>
                                <div class="font-grotesk text-2xl font-bold tabular-nums text-[#111111]">
                                    {{ $fmt($rekomendasiUtama['skor']) }}
                                </div>
                            </div>
                        </div>

                        <p class="font-inter mt-3 text-xs sm:text-sm text-[#111111] border-t-2 border-[#111111]/20 pt-3">
                            <strong>Catatan penting:</strong> Skor akhir ini menunjukkan <strong>tingkat preferensi lokasi relatif</strong> berdasarkan perbandingan berpasangan yang Anda isi — bukan ramalan atau jaminan keuntungan dalam nilai rupiah, serta tidak menggantikan survei/observasi lapangan.
                        </p>
                    </div>

                    <div class="p-6 sm:p-7 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <h4 class="font-grotesk text-lg font-bold text-[#111111]">
                                Tabel Skor Akhir dan Peringkat Alternatif Lokasi
                            </h4>
                            <span class="font-inter text-xs text-[#44403C]">
                                Skor = &Sigma; (bobot kriteria &times; bobot lokal alternatif)
                            </span>
                        </div>

                        @if ($hasil['ada_seri'] && $hasil['keterangan_seri'])
                            <div class="rounded-lg border-2 border-[#111111] bg-[#FFF3B0] px-4 py-3 font-inter text-sm text-[#111111]">
                                <strong>Keterangan peringkat seri:</strong> {{ $hasil['keterangan_seri'] }}
                            </div>
                        @endif

                        <div class="nb-table-wrap">
                            <table class="nb-table text-sm sm:text-base">
                                <thead>
                                    <tr class="bg-[#FDF0D5]">
                                        <th scope="col" class="px-4 py-3 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] w-28">
                                            Peringkat
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] w-24">
                                            Kode
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                            Nama Alternatif Lokasi
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] w-40">
                                            Skor Akhir
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] w-48">
                                            Keterangan
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hasil['peringkat'] as $baris)
                                        @php
                                            $adalahJuara = $baris['peringkat'] === 1;
                                        @endphp
                                        <tr class="{{ $adalahJuara ? 'nb-row-rank1 font-bold' : 'bg-white' }}">
                                            <td class="px-4 py-3.5 font-grotesk font-bold text-[#111111] {{ $adalahJuara ? 'nb-row-rank1' : '' }}">
                                                <span class="inline-flex items-center justify-center rounded-md border-2 border-[#111111] {{ $adalahJuara ? 'bg-white' : 'bg-[#FDF0D5]' }} px-2.5 py-0.5 text-sm font-bold">
                                                    #{{ $baris['peringkat'] }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 font-grotesk font-bold text-[#111111] {{ $adalahJuara ? 'nb-row-rank1' : '' }}">
                                                {{ $baris['kode'] }}
                                            </td>
                                            <td class="px-4 py-3.5 font-grotesk text-[#111111] {{ $adalahJuara ? 'nb-row-rank1 font-bold' : 'font-medium' }}">
                                                {{ $baris['nama'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-right font-grotesk font-bold tabular-nums text-[#111111] {{ $adalahJuara ? 'nb-row-rank1 text-lg' : '' }}">
                                                {{ $fmt($baris['skor']) }}
                                            </td>
                                            <td class="px-4 py-3.5 font-grotesk text-sm {{ $adalahJuara ? 'nb-row-rank1' : '' }}">
                                                @if ($adalahJuara)
                                                    <span class="nb-badge bg-[#BBF7D0] text-[#111111]">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <polyline points="20 6 9 17 4 12"></polyline>
                                                        </svg>
                                                        Rekomendasi Utama
                                                    </span>
                                                @elseif ($baris['seri'])
                                                    <span class="nb-badge bg-[#FFF3B0] text-[#111111]">Peringkat Seri</span>
                                                @else
                                                    <span class="text-[#44403C]">Alternatif ke-{{ $baris['peringkat'] }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Rincian Bobot Kriteria Terurut & Ringkasan Uji Konsistensi (Tampil baik saat lolos maupun saat diblokir sesuai KF-06) --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Kartu Bobot Prioritas Kriteria (Terurut dari Terbesar) --}}
                <div class="nb-card p-5 sm:p-6">
                    <div class="mb-4">
                        <h3 class="font-grotesk text-lg font-bold text-[#111111]">
                            Bobot Prioritas Kriteria (Terurut)
                        </h3>
                        <p class="font-inter mt-1 text-sm text-[#44403C]">
                            Diurutkan dari bobot terbesar agar kontribusi tiap kriteria terhadap peringkat langsung terbaca.
                        </p>
                    </div>

                    <div class="nb-table-wrap">
                        <table class="nb-table text-sm">
                            <thead>
                                <tr class="bg-[#FFDE59]">
                                    <th scope="col" class="px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Kode
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Kriteria
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Jenis
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Bobot
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hasil['bobot_kriteria_terurut'] as $bk)
                                    <tr>
                                        <td class="px-3 py-2.5 font-grotesk font-bold text-[#111111]">
                                            {{ $bk['kode'] }}
                                        </td>
                                        <td class="px-3 py-2.5 font-grotesk font-medium text-[#111111]">
                                            {{ $bk['nama'] }}
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <span class="nb-badge {{ $bk['jenis'] === 'cost' ? 'bg-[#FFC7D1]' : 'bg-[#2DD4BF]' }} text-[#111111]">
                                                {{ $bk['jenis'] === 'cost' ? 'Cost' : 'Benefit' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111]">
                                            {{ $fmt($bk['bobot']) }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="bg-[#FDF0D5] font-bold">
                                    <td colspan="3" class="px-3 py-2.5 font-grotesk font-bold text-[#111111]">
                                        Total Bobot
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111]">
                                        {{ $fmt($hasil['kriteria']['jumlah_bobot']) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Kartu Ringkasan Uji Konsistensi Seluruh Matriks --}}
                <div class="nb-card p-5 sm:p-6">
                    <div class="mb-4">
                        <h3 class="font-grotesk text-lg font-bold text-[#111111]">
                            Uji Konsistensi Seluruh Matriks (CR)
                        </h3>
                        <p class="font-inter mt-1 text-sm text-[#44403C]">
                            Batas konsistensi AHP Saaty adalah <strong>CR &le; 0,1000</strong>. Matriks berukuran 2&times;2 selalu konsisten (RI = 0,0000).
                        </p>
                    </div>

                    <div class="nb-table-wrap">
                        <table class="nb-table text-sm">
                            <thead>
                                <tr class="bg-[#FFDE59]">
                                    <th scope="col" class="px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Matriks
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        &lambda; maks
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        CI
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        CR
                                    </th>
                                    <th scope="col" class="px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hasil['ringkasan_konsistensi'] as $rk)
                                    <tr>
                                        <td class="px-3 py-2.5 font-grotesk font-bold text-[#111111]">
                                            <div>{{ $rk['nama'] }}</div>
                                            @if ($rk['selalu_konsisten'])
                                                <div class="font-inter text-xs font-medium text-[#44403C] mt-0.5">
                                                    {{ $rk['keterangan'] }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111]">
                                            {{ $fmt($rk['lambda_maks']) }}
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111]">
                                            {{ $fmt($rk['ci']) }}
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111]">
                                            {{ $fmt($rk['cr']) }}
                                        </td>
                                        <td class="px-3 py-2.5">
                                            @if ($rk['konsisten'])
                                                <span class="nb-badge bg-[#BBF7D0] text-[#111111]">
                                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                    Konsisten
                                                </span>
                                            @else
                                                <span class="nb-badge bg-[#FECACA] text-[#7F1D1D]">
                                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                                    </svg>
                                                    Tidak konsisten
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- KF-08 & KF-09: Dokumentasi Perhitungan Ringkas + Detail (Spill) --}}
            <x-dokumentasi :hasil="$hasil" :tabel-ri="$tabelRi" />
        </div>
    @endif
</section>
