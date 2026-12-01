@props([
    'tipe' => 'kriteria', // 'kriteria' | 'alternatif'
    'pilihanSaaty' => [],
])

@php
    $adalahKriteria = $tipe === 'kriteria';
    $grupAtas = array_values(array_filter($pilihanSaaty, fn ($p) => ! str_starts_with($p['nilai'], '1/')));
    $grupBawah = array_values(array_filter($pilihanSaaty, fn ($p) => str_starts_with($p['nilai'], '1/')));
@endphp

<div class="nb-card p-5 sm:p-6">
    {{-- Header Kartu Matriks --}}
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div>
            @if ($adalahKriteria)
                <h3 class="font-grotesk text-lg font-bold text-[#111111]">
                    Matriks Perbandingan Kriteria
                </h3>
                <p class="font-inter mt-1 text-sm text-[#44403C]">
                    Bandingkan tingkat kepentingan kriteria pada <strong>baris</strong> terhadap kriteria pada <strong>kolom</strong> menggunakan skala Saaty 1–9.
                </p>
            @else
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-grotesk text-lg font-bold text-[#111111]">
                        <span>Perbandingan Alternatif — </span>
                        <span x-text="labelLengkapKriteria(kIdx)"></span>
                    </h3>
                    <span
                        class="nb-badge"
                        :class="krit.jenis === 'cost' ? 'bg-[#FFC7D1] text-[#111111]' : 'bg-[#2DD4BF] text-[#111111]'"
                    >
                        <span x-text="krit.jenis === 'cost' ? 'Cost' : 'Benefit'"></span>
                    </span>
                </div>
                <p class="font-inter mt-1 text-sm text-[#44403C]">
                    <span x-show="krit.jenis === 'cost'">
                        Kriteria <strong>Cost</strong>: beri nilai lebih tinggi pada alternatif lokasi yang memiliki beban/biaya <strong>lebih rendah atau lebih menguntungkan</strong>.
                    </span>
                    <span x-show="krit.jenis !== 'cost'">
                        Kriteria <strong>Benefit</strong>: beri nilai lebih tinggi pada alternatif lokasi yang memiliki manfaat/nilai <strong>lebih tinggi atau lebih unggul</strong>.
                    </span>
                </p>
            @endif
        </div>

        <div class="shrink-0">
            <span class="nb-badge bg-[#FFF3B0] text-[#111111]">
                @if ($adalahKriteria)
                    <span x-text="kriteria.length + ' × ' + kriteria.length"></span>
                @else
                    <span x-text="alternatif.length + ' × ' + alternatif.length"></span>
                @endif
            </span>
        </div>
    </div>

    {{-- Pembungkus Tabel Responsif (Scroll horizontal di layar sempit, header baris tetap menempel) --}}
    <div class="nb-table-wrap">
        <table class="nb-table text-sm">
            <thead>
                <tr class="bg-[#FFDE59]">
                    <th
                        scope="col"
                        class="nb-sticky-col bg-[#FFDE59] px-3 py-3 text-left font-grotesk text-xs font-bold uppercase tracking-wide text-[#111111] min-w-[135px] sm:min-w-[175px]"
                    >
                        Baris \ Kolom
                    </th>
                    @if ($adalahKriteria)
                        <template x-for="(kolItem, j) in kriteria" :key="'th_k_' + kolItem.uid">
                            <th
                                scope="col"
                                class="min-w-[148px] px-3 py-3 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]"
                            >
                                <div class="text-xs font-bold uppercase text-[#44403C]" x-text="kodeKriteria(j)"></div>
                                <div class="truncate max-w-[160px] text-sm font-bold text-[#111111]" x-text="kolItem.nama || '(Belum diisi)'" :title="kolItem.nama"></div>
                            </th>
                        </template>
                    @else
                        <template x-for="(kolItem, j) in alternatif" :key="'th_a_' + krit.uid + '_' + kolItem.uid">
                            <th
                                scope="col"
                                class="min-w-[148px] px-3 py-3 text-left font-grotesk font-bold text-[#111111] border-b-2 border-[#111111]"
                            >
                                <div class="text-xs font-bold uppercase text-[#44403C]" x-text="kodeAlternatif(j)"></div>
                                <div class="truncate max-w-[160px] text-sm font-bold text-[#111111]" x-text="kolItem.nama || '(Belum diisi)'" :title="kolItem.nama"></div>
                            </th>
                        </template>
                    @endif
                </tr>
            </thead>
            <tbody>
                @if ($adalahKriteria)
                    <template x-for="(barisItem, i) in kriteria" :key="'tr_k_' + barisItem.uid">
                        <tr>
                            <th
                                scope="row"
                                class="nb-sticky-col bg-[#FDF0D5] px-3 py-3 text-left font-grotesk font-bold text-[#111111]"
                            >
                                <div class="text-xs font-bold uppercase text-[#44403C]" x-text="kodeKriteria(i)"></div>
                                <div class="max-w-[155px] break-words text-sm font-bold text-[#111111]" x-text="barisItem.nama || '(Belum diisi)'"></div>
                            </th>

                            <template x-for="(kolItem, j) in kriteria" :key="'td_k_' + barisItem.uid + '_' + kolItem.uid">
                                <td
                                    class="px-2.5 py-2.5 align-middle"
                                    :class="{
                                        'nb-cell-diag': i === j,
                                        'nb-cell-recip': i > j,
                                        'bg-white': i < j
                                    }"
                                >
                                    {{-- Diagonal selalu 1 --}}
                                    <template x-if="i === j">
                                        <div class="text-right font-grotesk tabular-nums">
                                            <span class="text-base font-bold text-[#111111]">1</span>
                                            <div class="text-[11px] font-medium text-[#44403C]">1,0000</div>
                                        </div>
                                    </template>

                                    {{-- Segitiga atas: Dropdown Skala Saaty 1–9 --}}
                                    <template x-if="i < j">
                                        <div>
                                            <label
                                                class="sr-only"
                                                :for="'mk_' + i + '_' + j"
                                                x-text="'Perbandingan ' + labelLengkapKriteria(i) + ' terhadap ' + labelLengkapKriteria(j)"
                                            ></label>
                                            <select
                                                :id="'mk_' + i + '_' + j"
                                                :name="'matriks_kriteria[' + i + '][' + j + ']'"
                                                x-model="matriksKriteria[i][j]"
                                                @change="tandaiPerubahan()"
                                                class="nb-select w-full py-2 px-2.5 text-sm font-bold tabular-nums"
                                            >
                                                <optgroup label="Baris sama / lebih penting (1–9)">
                                                    @foreach ($grupAtas as $opsi)
                                                        <option value="{{ $opsi['nilai'] }}">{{ $opsi['label'] }}</option>
                                                    @endforeach
                                                </optgroup>
                                                <optgroup label="Kolom lebih penting (kebalikan 1/2–1/9)">
                                                    @foreach ($grupBawah as $opsi)
                                                        <option value="{{ $opsi['nilai'] }}">{{ $opsi['label'] }}</option>
                                                    @endforeach
                                                </optgroup>
                                            </select>
                                        </div>
                                    </template>

                                    {{-- Segitiga bawah: Kebalikan otomatis 1/n --}}
                                    <template x-if="i > j">
                                        <div class="text-right font-grotesk tabular-nums">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <span class="rounded border border-[#111111] bg-white px-1.5 py-0.5 text-[11px] font-bold text-[#44403C]">
                                                    otomatis
                                                </span>
                                                <span class="text-sm font-bold text-[#111111]" x-text="infoKebalikanKriteria(i, j).pecahan"></span>
                                            </div>
                                            <div class="mt-0.5 text-xs font-bold text-[#44403C]" x-text="infoKebalikanKriteria(i, j).desimal"></div>
                                        </div>
                                    </template>
                                </td>
                            </template>
                        </tr>
                    </template>
                @else
                    <template x-for="(barisItem, i) in alternatif" :key="'tr_a_' + krit.uid + '_' + barisItem.uid">
                        <tr>
                            <th
                                scope="row"
                                class="nb-sticky-col bg-[#FDF0D5] px-3 py-3 text-left font-grotesk font-bold text-[#111111]"
                            >
                                <div class="text-xs font-bold uppercase text-[#44403C]" x-text="kodeAlternatif(i)"></div>
                                <div class="max-w-[155px] break-words text-sm font-bold text-[#111111]" x-text="barisItem.nama || '(Belum diisi)'"></div>
                            </th>

                            <template x-for="(kolItem, j) in alternatif" :key="'td_a_' + krit.uid + '_' + barisItem.uid + '_' + kolItem.uid">
                                <td
                                    class="px-2.5 py-2.5 align-middle"
                                    :class="{
                                        'nb-cell-diag': i === j,
                                        'nb-cell-recip': i > j,
                                        'bg-white': i < j
                                    }"
                                >
                                    {{-- Diagonal selalu 1 --}}
                                    <template x-if="i === j">
                                        <div class="text-right font-grotesk tabular-nums">
                                            <span class="text-base font-bold text-[#111111]">1</span>
                                            <div class="text-[11px] font-medium text-[#44403C]">1,0000</div>
                                        </div>
                                    </template>

                                    {{-- Segitiga atas: Dropdown Skala Saaty 1–9 --}}
                                    <template x-if="i < j">
                                        <div>
                                            <label
                                                class="sr-only"
                                                :for="'ma_' + kIdx + '_' + i + '_' + j"
                                                x-text="'Perbandingan ' + labelLengkapAlternatif(i) + ' terhadap ' + labelLengkapAlternatif(j) + ' pada ' + labelLengkapKriteria(kIdx)"
                                            ></label>
                                            <select
                                                :id="'ma_' + kIdx + '_' + i + '_' + j"
                                                :name="'matriks_alternatif[' + kIdx + '][' + i + '][' + j + ']'"
                                                x-model="matriksAlternatif[kIdx][i][j]"
                                                @change="tandaiPerubahan()"
                                                class="nb-select w-full py-2 px-2.5 text-sm font-bold tabular-nums"
                                            >
                                                <optgroup label="Baris sama / lebih diutamakan (1–9)">
                                                    @foreach ($grupAtas as $opsi)
                                                        <option value="{{ $opsi['nilai'] }}">{{ $opsi['label'] }}</option>
                                                    @endforeach
                                                </optgroup>
                                                <optgroup label="Kolom lebih diutamakan (kebalikan 1/2–1/9)">
                                                    @foreach ($grupBawah as $opsi)
                                                        <option value="{{ $opsi['nilai'] }}">{{ $opsi['label'] }}</option>
                                                    @endforeach
                                                </optgroup>
                                            </select>
                                        </div>
                                    </template>

                                    {{-- Segitiga bawah: Kebalikan otomatis 1/n --}}
                                    <template x-if="i > j">
                                        <div class="text-right font-grotesk tabular-nums">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <span class="rounded border border-[#111111] bg-white px-1.5 py-0.5 text-[11px] font-bold text-[#44403C]">
                                                    otomatis
                                                </span>
                                                <span class="text-sm font-bold text-[#111111]" x-text="infoKebalikanAlternatif(kIdx, i, j).pecahan"></span>
                                            </div>
                                            <div class="mt-0.5 text-xs font-bold text-[#44403C]" x-text="infoKebalikanAlternatif(kIdx, i, j).desimal"></div>
                                        </div>
                                    </template>
                                </td>
                            </template>
                        </tr>
                    </template>
                @endif
            </tbody>
        </table>
    </div>
</div>
