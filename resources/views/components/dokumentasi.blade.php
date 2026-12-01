@props([
    'hasil',
    'tabelRi' => [],
])

@php
    $fmt = static fn (float|int $angka): string => number_format((float) $angka, 4, ',', '.');
    $semuaMatriks = array_merge([$hasil['kriteria']], $hasil['alternatif_per_kriteria']);
@endphp

<div class="space-y-6">
    {{-- KF-08: Dokumentasi Perhitungan Versi Ringkas (Selalu Terlihat) --}}
    <div class="nb-card p-6 sm:p-7 bg-white">
        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="nb-badge bg-[#A78BFA] text-[#111111] mb-2">Dokumentasi Ringkas</span>
                <h3 class="font-display text-xl sm:text-2xl text-[#111111]">
                    Alur Perhitungan Metode AHP (Ringkasan)
                </h3>
                <p class="font-inter mt-1 text-sm text-[#44403C]">
                    Ringkasan 6 tahapan perhitungan AHP konvensional (Saaty 1–9) dari matriks perbandingan hingga peringkat lokasi.
                </p>
            </div>
        </div>

        <ol class="space-y-3 font-inter text-sm sm:text-base text-[#111111]">
            <li class="rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                <strong class="font-grotesk">1. Penyusunan matriks perbandingan berpasangan (skala Saaty 1–9):</strong>
                Sebanyak <strong>{{ count($hasil['bobot_kriteria']) }} kriteria</strong> dan <strong>{{ count($hasil['rekap_bobot_lokal']) }} alternatif</strong> dibandingkan berpasangan dengan diagonal bernilai <strong>1</strong> dan sel bawah diagonal bernilai kebalikan otomatis (<strong>1/n</strong>). Jenis kriteria <em>Cost</em> dan <em>Benefit</em> dicatat sebagai penjelas arah preferensi tanpa rumus inversi tambahan.
            </li>

            <li class="rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                <strong class="font-grotesk">2. Penjumlahan kolom &amp; normalisasi matriks:</strong>
                Setiap kolom matriks dijumlahkan, kemudian setiap sel dibagi jumlah kolomnya masing-masing sehingga terbentuk matriks ternormalisasi.
            </li>

            <li class="rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                <strong class="font-grotesk">3. Perhitungan bobot prioritas (rata-rata baris matriks ternormalisasi):</strong>
                Bobot prioritas kriteria yang dihasilkan (terurut):
                <span class="font-grotesk font-bold tabular-nums">
                    @foreach ($hasil['bobot_kriteria_terurut'] as $idx => $bk)
                        {{ $bk['kode'] }} {{ $bk['nama'] }} ({{ $fmt($bk['bobot']) }})@if (! $loop->last), @else.@endif
                    @endforeach
                </span>
            </li>

            <li class="rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                <strong class="font-grotesk">4. Uji konsistensi (&lambda; maks, CI, dan CR = CI / RI):</strong>
                Nilai <em>eigenvalue</em> maksimum dihitung dengan &lambda; maks = &Sigma; (jumlah kolom &times; bobot), <em>Consistency Index</em> CI = (&lambda; maks &minus; n) / (n &minus; 1), dan <em>Consistency Ratio</em> CR = CI / RI.
                Status tiap matriks:
                <span class="font-grotesk font-bold tabular-nums">
                    @foreach ($hasil['ringkasan_konsistensi'] as $rk)
                        {{ $rk['nama'] }} [CR = {{ $fmt($rk['cr']) }} — {{ $rk['konsisten'] ? 'Konsisten' : 'Tidak konsisten' }}]@if (! $loop->last); @else.@endif
                    @endforeach
                </span>
            </li>

            @if ($hasil['lolos'] && $hasil['peringkat'] !== null)
                <li class="rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4">
                    <strong class="font-grotesk">5. Agregasi skor akhir alternatif:</strong>
                    Skor akhir tiap alternatif dihitung dengan rumus &Sigma; (bobot kriteria &times; bobot lokal alternatif):
                    <span class="font-grotesk font-bold tabular-nums">
                        @foreach ($hasil['skor_akhir'] as $sa)
                            {{ $sa['kode'] }} {{ $sa['nama'] }} = {{ $fmt($sa['skor']) }}@if (! $loop->last), @else.@endif
                        @endforeach
                    </span>
                </li>

                <li class="rounded-lg border-2 border-[#111111] bg-[#FFDE59] p-4">
                    <strong class="font-grotesk">6. Penentuan peringkat preferensi lokasi:</strong>
                    Diurutkan dari skor akhir tertinggi:
                    <span class="font-grotesk font-bold tabular-nums">
                        @foreach ($hasil['peringkat'] as $pr)
                            Peringkat #{{ $pr['peringkat'] }} {{ $pr['kode'] }} {{ $pr['nama'] }} ({{ $fmt($pr['skor']) }})@if (! $loop->last), @else.@endif
                        @endforeach
                    </span>
                </li>
            @else
                <li class="rounded-lg border-2 border-[#111111] bg-[#FECACA] p-4">
                    <strong class="font-grotesk">5–6. Agregasi skor akhir &amp; peringkat dihentikan sementara:</strong>
                    Karena terdapat matriks dengan nilai <strong>CR &gt; 0,1000</strong>, tahap agregasi skor akhir dan pemeringkatan tidak dijalankan hingga perbandingan berpasangan diperbaiki menjadi konsisten.
                </li>
            @endif
        </ol>

        {{-- Tombol Spill KF-09 --}}
        <div class="mt-6 pt-5 border-t-2 border-[#111111] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="font-inter text-sm text-[#44403C]">
                Ingin memeriksa angka tiap sel matriks awal, normalisasi, &lambda; maks, CI, CR, hingga penjumlahan suku demi suku?
            </p>
            <button
                type="button"
                @click="bukaDetail = !bukaDetail"
                :aria-expanded="bukaDetail.toString()"
                aria-controls="panel-dokumentasi-detail"
                class="nb-btn nb-btn-secondary px-5 py-3 text-sm sm:text-base shrink-0"
            >
                <span x-text="bukaDetail ? 'Sembunyikan perhitungan detail' : 'Lihat perhitungan detail'">
                    Lihat perhitungan detail
                </span>
                <svg
                    class="h-5 w-5 transition-transform duration-150"
                    :class="bukaDetail ? 'rotate-180' : ''"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="#111111"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
        </div>
    </div>

    {{-- KF-09: Panel Dokumentasi Perhitungan Versi Detail (Tertutup secara default) --}}
    <div
        id="panel-dokumentasi-detail"
        x-cloak
        x-show="bukaDetail"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="space-y-6"
    >
        {{-- Referensi Tabel RI Saaty --}}
        <div class="nb-card p-5 sm:p-6 bg-white">
            <h4 class="font-grotesk text-base sm:text-lg font-bold text-[#111111] mb-2">
                Tabel Acuan Random Index (RI) Saaty
            </h4>
            <p class="font-inter text-sm text-[#44403C] mb-3">
                Nilai RI berdasarkan ukuran matriks <em>n</em> yang digunakan untuk menghitung CR = CI / RI:
            </p>
            <div class="nb-table-wrap">
                <table class="nb-table text-sm">
                    <thead>
                        <tr class="bg-[#FFDE59]">
                            <th scope="col" class="px-3 py-2 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">n</th>
                            @foreach ($tabelRi as $nRi => $nilaiRi)
                                <th scope="col" class="px-3 py-2 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">{{ $nRi }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row" class="bg-[#FDF0D5] px-3 py-2 text-left font-grotesk font-bold text-[#111111]">RI</th>
                            @foreach ($tabelRi as $nilaiRi)
                                <td class="px-3 py-2 text-right font-grotesk font-bold tabular-nums text-[#111111]">{{ $fmt($nilaiRi) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rincian Langkah demi Langkah untuk Setiap Matriks (Kriteria + Setiap Alternatif per Kriteria) --}}
        @foreach ($semuaMatriks as $nomorMatriks => $mData)
            @php
                $ukuran = $mData['ukuran'];
                $kons = $mData['konsistensi'];
                $sukuLambdaTeks = [];
                foreach ($kons['suku_lambda'] as $sl) {
                    $sukuLambdaTeks[] = '(' . $fmt($sl['jumlah_kolom']) . ' × ' . $fmt($sl['bobot']) . ')';
                }
            @endphp
            <div class="nb-card p-5 sm:p-6 bg-white space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b-2 border-[#111111] pb-3">
                    <div>
                        <span class="nb-badge bg-[#FFF3B0] text-[#111111] mb-1">
                            Matriks {{ $nomorMatriks + 1 }} dari {{ count($semuaMatriks) }} ({{ $ukuran }}&times;{{ $ukuran }})
                        </span>
                        <h4 class="font-grotesk text-lg font-bold text-[#111111]">
                            {{ $mData['judul'] }}
                        </h4>
                    </div>
                    <div>
                        @if ($kons['konsisten'])
                            <span class="nb-badge bg-[#BBF7D0] text-[#111111]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#111111" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                CR = {{ $fmt($kons['cr']) }} (Konsisten)
                            </span>
                        @else
                            <span class="nb-badge bg-[#FECACA] text-[#7F1D11]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                CR = {{ $fmt($kons['cr']) }} (Tidak konsisten)
                            </span>
                        @endif
                    </div>
                </div>

                {{-- A. Matriks Perbandingan Awal + Jumlah Kolom --}}
                <div>
                    <h5 class="font-grotesk text-sm font-bold text-[#111111] mb-2">
                        A. Matriks Perbandingan Awal &amp; Jumlah Kolom
                    </h5>
                    <div class="nb-table-wrap">
                        <table class="nb-table text-sm">
                            <thead>
                                <tr class="bg-[#FDF0D5]">
                                    <th scope="col" class="nb-sticky-col bg-[#FDF0D5] px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Baris \ Kolom
                                    </th>
                                    @foreach ($mData['label'] as $lbl)
                                        <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] min-w-[110px]">
                                            <div>{{ $lbl['kode'] }}</div>
                                            <div class="text-xs font-medium text-[#44403C] truncate max-w-[130px] ml-auto" title="{{ $lbl['nama'] }}">{{ $lbl['nama'] }}</div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mData['label'] as $i => $lblBaris)
                                    <tr>
                                        <th scope="row" class="nb-sticky-col bg-[#FDF0D5] px-3 py-2 text-left font-grotesk font-bold text-[#111111]">
                                            {{ $lblBaris['kode'] }} {{ $lblBaris['nama'] }}
                                        </th>
                                        @foreach ($mData['label'] as $j => $lblKol)
                                            <td class="px-3 py-2 text-right font-grotesk tabular-nums text-[#111111] {{ $i === $j ? 'nb-cell-diag font-bold' : '' }}">
                                                <div class="font-bold">{{ $fmt($mData['matriks'][$i][$j]) }}</div>
                                                @if (str_contains($mData['pecahan'][$i][$j], '/'))
                                                    <div class="text-[11px] text-[#44403C]">({{ $mData['pecahan'][$i][$j] }})</div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                <tr class="bg-[#FFDE59] font-bold">
                                    <th scope="row" class="nb-sticky-col bg-[#FFDE59] px-3 py-2.5 text-left font-grotesk font-bold text-[#111111]">
                                        Jumlah Kolom
                                    </th>
                                    @foreach ($mData['jumlah_kolom'] as $jk)
                                        <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111] bg-[#FFDE59]">
                                            {{ $fmt($jk) }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- B. Matriks Ternormalisasi & Rata-Rata Baris (Bobot Prioritas) --}}
                <div>
                    <h5 class="font-grotesk text-sm font-bold text-[#111111] mb-2">
                        B. Matriks Ternormalisasi (Sel &divide; Jumlah Kolom) &amp; Bobot Prioritas (Rata-Rata Baris)
                    </h5>
                    <div class="nb-table-wrap">
                        <table class="nb-table text-sm">
                            <thead>
                                <tr class="bg-[#FDF0D5]">
                                    <th scope="col" class="nb-sticky-col bg-[#FDF0D5] px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                        Item
                                    </th>
                                    @foreach ($mData['label'] as $lbl)
                                        <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] min-w-[100px]">
                                            {{ $lbl['kode'] }}
                                        </th>
                                    @endforeach
                                    <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] bg-[#FFDE59] min-w-[120px]">
                                        Bobot
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mData['label'] as $i => $lblBaris)
                                    <tr>
                                        <th scope="row" class="nb-sticky-col bg-[#FDF0D5] px-3 py-2 text-left font-grotesk font-bold text-[#111111]">
                                            {{ $lblBaris['kode'] }} {{ $lblBaris['nama'] }}
                                        </th>
                                        @foreach ($mData['label'] as $j => $lblKol)
                                            <td class="px-3 py-2 text-right font-grotesk tabular-nums text-[#111111]">
                                                {{ $fmt($mData['normalisasi'][$i][$j]) }}
                                            </td>
                                        @endforeach
                                        <td class="px-3 py-2 text-right font-grotesk font-bold tabular-nums text-[#111111] bg-[#FFF3B0]">
                                            {{ $fmt($mData['bobot'][$i]) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- C. Perhitungan Uji Konsistensi Langkah demi Langkah --}}
                <div class="rounded-lg border-2 border-[#111111] bg-[#FFF6E9] p-4 space-y-2 font-grotesk text-sm text-[#111111] tabular-nums">
                    <div class="font-bold text-base mb-1">C. Perhitungan Uji Konsistensi (n = {{ $ukuran }})</div>
                    <div>
                        <span class="font-bold">&lambda; maks</span>
                        = &Sigma; (Jumlah Kolom &times; Bobot)
                        = {{ implode(' + ', $sukuLambdaTeks) }}
                        = <strong>{{ $fmt($kons['lambda_maks']) }}</strong>
                    </div>
                    <div>
                        <span class="font-bold">CI</span>
                        = (&lambda; maks &minus; n) / (n &minus; 1)
                        = ({{ $fmt($kons['lambda_maks']) }} &minus; {{ $ukuran }}) / {{ $ukuran - 1 }}
                        = <strong>{{ $fmt($kons['ci']) }}</strong>
                    </div>
                    <div>
                        <span class="font-bold">CR</span>
                        @if ($kons['selalu_konsisten'])
                            = <strong>0,0000</strong> — <em>{{ $kons['keterangan'] }} (tidak dilakukan pembagian dengan nol)</em>
                        @else
                            = CI / RI
                            = {{ $fmt($kons['ci']) }} / {{ $fmt($kons['ri']) }}
                            = <strong>{{ $fmt($kons['cr']) }}</strong>
                            &rarr; <strong>{{ $kons['keterangan'] }}</strong>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Rekap Bobot Lokal Alternatif terhadap Seluruh Kriteria --}}
        <div class="nb-card p-5 sm:p-6 bg-white space-y-4">
            <div>
                <h4 class="font-grotesk text-lg font-bold text-[#111111]">
                    Rekapitulasi Bobot Lokal Alternatif pada Setiap Kriteria
                </h4>
                <p class="font-inter mt-1 text-sm text-[#44403C]">
                    Rangkuman bobot lokal masing-masing alternatif lokasi terhadap setiap kriteria sebelum dikalikan bobot kriteria.
                </p>
            </div>

            <div class="nb-table-wrap">
                <table class="nb-table text-sm">
                    <thead>
                        <tr class="bg-[#FFDE59]">
                            <th scope="col" class="nb-sticky-col bg-[#FFDE59] px-3 py-2.5 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]">
                                Alternatif
                            </th>
                            @foreach ($hasil['bobot_kriteria'] as $bk)
                                <th scope="col" class="px-3 py-2.5 text-right font-grotesk font-bold text-[#111111] border-b-2 border-[#111111] min-w-[115px]">
                                    <div>{{ $bk['kode'] }} {{ $bk['nama'] }}</div>
                                    <div class="text-xs font-medium text-[#44403C] tabular-nums">Bobot: {{ $fmt($bk['bobot']) }}</div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hasil['rekap_bobot_lokal'] as $rbl)
                            <tr>
                                <th scope="row" class="nb-sticky-col bg-[#FDF0D5] px-3 py-2.5 text-left font-grotesk font-bold text-[#111111]">
                                    {{ $rbl['kode'] }} {{ $rbl['nama'] }}
                                </th>
                                @foreach ($rbl['bobot_per_kriteria'] as $nilaiLokal)
                                    <td class="px-3 py-2.5 text-right font-grotesk font-bold tabular-nums text-[#111111]">
                                        {{ $fmt($nilaiLokal) }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Agregasi Skor Akhir Suku demi Suku (Hanya bila CR semua matriks <= 0,10) --}}
        @if ($hasil['lolos'] && $hasil['skor_akhir'] !== null)
            <div class="nb-card p-5 sm:p-6 bg-white space-y-4">
                <div>
                    <h4 class="font-grotesk text-lg font-bold text-[#111111]">
                        Perhitungan Agregasi Skor Akhir Suku demi Suku
                    </h4>
                    <p class="font-inter mt-1 text-sm text-[#44403C]">
                        Rumus: Skor Alternatif = &Sigma; (Bobot Kriteria &times; Bobot Lokal Alternatif), dihitung dengan presisi penuh lalu ditampilkan 4 desimal.
                    </p>
                </div>

                <div class="space-y-3">
                    @foreach ($hasil['skor_akhir'] as $itemSkor)
                        @php
                            $perkalianSuku = [];
                            $hasilSuku = [];
                            foreach ($itemSkor['suku'] as $sk) {
                                $perkalianSuku[] = '(' . $fmt($sk['bobot_kriteria']) . ' × ' . $fmt($sk['bobot_lokal']) . ')';
                                $hasilSuku[] = $fmt($sk['hasil_kali']);
                            }
                        @endphp
                        <div class="rounded-lg border-2 border-[#111111] {{ $itemSkor['peringkat'] === 1 ? 'bg-[#FFDE59]' : 'bg-[#FFF6E9]' }} p-4 font-grotesk text-sm text-[#111111] tabular-nums space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-base font-bold">
                                    {{ $itemSkor['kode'] }} — {{ $itemSkor['nama'] }}
                                </span>
                                <span class="nb-badge bg-white text-[#111111]">
                                    Peringkat #{{ $itemSkor['peringkat'] }} &middot; Skor = {{ $fmt($itemSkor['skor']) }}
                                </span>
                            </div>
                            <div class="text-xs sm:text-sm text-[#44403C]">
                                = {{ implode(' + ', $perkalianSuku) }}
                            </div>
                            <div class="text-xs sm:text-sm font-bold text-[#111111]">
                                = {{ implode(' + ', $hasilSuku) }} = <span class="underline">{{ $fmt($itemSkor['skor']) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
