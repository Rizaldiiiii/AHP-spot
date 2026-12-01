<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

final class AhpCalculator
{
    /**
     * Tabel Random Index (RI) Saaty untuk n = 1..10 sesuai PRD §4.
     *
     * @var array<int, float>
     */
    public const TABEL_RI = [
        1 => 0.0,
        2 => 0.0,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    public const BATAS_CR = 0.10;

    /**
     * Toleransi IEEE-754 kecil agar CR tepat 0,10 (mis. 0,112 / 1,12) tetap lolos,
     * sedangkan 0,1001 tetap diblokir.
     */
    private const EPSILON_CR = 1e-9;

    /**
     * @return array<int, float>
     */
    public function tabelRi(): array
    {
        return self::TABEL_RI;
    }

    /**
     * Menjalankan seluruh tahapan perhitungan AHP konvensional (PRD §4 & Blueprint §4).
     *
     * @param  array<int, array{nama: string, jenis: string}>  $kriteria
     * @param  array<int, array{nama: string}>  $alternatif
     * @param  array<int, array<int, string|int|float>>  $matriksKriteriaAtas
     * @param  array<int, array<int, array<int, string|int|float>>>  $matriksAlternatifAtas
     * @return array<string, mixed>
     */
    public function hitung(
        array $kriteria,
        array $alternatif,
        array $matriksKriteriaAtas,
        array $matriksAlternatifAtas
    ): array {
        $kriteria = array_values($kriteria);
        $alternatif = array_values($alternatif);

        $jumlahKriteria = count($kriteria);
        $jumlahAlternatif = count($alternatif);

        if ($jumlahKriteria < 2 || $jumlahKriteria > 10) {
            throw new InvalidArgumentException('Jumlah kriteria harus antara 2 sampai 10.');
        }

        if ($jumlahAlternatif < 2 || $jumlahAlternatif > 6) {
            throw new InvalidArgumentException('Jumlah alternatif harus antara 2 sampai 6.');
        }

        $hasilKriteria = $this->hitungKriteria($kriteria, $matriksKriteriaAtas);
        $hasilAlternatif = $this->hitungAlternatif($kriteria, $alternatif, $matriksAlternatifAtas);

        $ringkasanKonsistensi = [];
        $matriksTidakKonsisten = [];

        $itemKriteria = [
            'kunci' => 'kriteria',
            'nama' => $hasilKriteria['judul'],
            'ukuran' => $hasilKriteria['ukuran'],
            'lambda_maks' => $hasilKriteria['konsistensi']['lambda_maks'],
            'ci' => $hasilKriteria['konsistensi']['ci'],
            'ri' => $hasilKriteria['konsistensi']['ri'],
            'cr' => $hasilKriteria['konsistensi']['cr'],
            'konsisten' => $hasilKriteria['konsistensi']['konsisten'],
            'selalu_konsisten' => $hasilKriteria['konsistensi']['selalu_konsisten'],
            'keterangan' => $hasilKriteria['konsistensi']['keterangan'],
        ];
        $ringkasanKonsistensi[] = $itemKriteria;

        if (! $itemKriteria['konsisten']) {
            $matriksTidakKonsisten[] = $itemKriteria;
        }

        foreach ($hasilAlternatif as $idx => $matriksAlt) {
            $itemAlt = [
                'kunci' => 'alternatif_' . $idx,
                'nama' => $matriksAlt['judul'],
                'ukuran' => $matriksAlt['ukuran'],
                'lambda_maks' => $matriksAlt['konsistensi']['lambda_maks'],
                'ci' => $matriksAlt['konsistensi']['ci'],
                'ri' => $matriksAlt['konsistensi']['ri'],
                'cr' => $matriksAlt['konsistensi']['cr'],
                'konsisten' => $matriksAlt['konsistensi']['konsisten'],
                'selalu_konsisten' => $matriksAlt['konsistensi']['selalu_konsisten'],
                'keterangan' => $matriksAlt['konsistensi']['keterangan'],
            ];
            $ringkasanKonsistensi[] = $itemAlt;

            if (! $itemAlt['konsisten']) {
                $matriksTidakKonsisten[] = $itemAlt;
            }
        }

        $bobotKriteriaDetail = [];
        foreach ($kriteria as $idx => $k) {
            $bobotKriteriaDetail[] = [
                'indeks' => $idx,
                'kode' => 'C' . ($idx + 1),
                'nama' => $k['nama'],
                'jenis' => strtolower($k['jenis']),
                'bobot' => $hasilKriteria['bobot'][$idx],
            ];
        }

        $bobotKriteriaTerurut = $bobotKriteriaDetail;
        usort($bobotKriteriaTerurut, static function (array $a, array $b): int {
            $cmp = $b['bobot'] <=> $a['bobot'];

            return $cmp !== 0 ? $cmp : ($a['indeks'] <=> $b['indeks']);
        });

        // Rekap bobot lokal per alternatif terhadap setiap kriteria
        $rekapBobotLokal = [];
        foreach ($alternatif as $aIdx => $alt) {
            $perKriteria = [];
            foreach ($hasilAlternatif as $kIdx => $matriksAlt) {
                $perKriteria[$kIdx] = $matriksAlt['bobot'][$aIdx];
            }
            $rekapBobotLokal[] = [
                'indeks' => $aIdx,
                'kode' => 'A' . ($aIdx + 1),
                'nama' => $alt['nama'],
                'bobot_per_kriteria' => $perKriteria,
            ];
        }

        $lolos = count($matriksTidakKonsisten) === 0;

        if (! $lolos) {
            return [
                'lolos' => false,
                'matriks_tidak_konsisten' => $matriksTidakKonsisten,
                'ringkasan_konsistensi' => $ringkasanKonsistensi,
                'kriteria' => $hasilKriteria,
                'bobot_kriteria' => $bobotKriteriaDetail,
                'bobot_kriteria_terurut' => $bobotKriteriaTerurut,
                'alternatif_per_kriteria' => $hasilAlternatif,
                'rekap_bobot_lokal' => $rekapBobotLokal,
                'skor_akhir' => null,
                'peringkat' => null,
                'ada_seri' => false,
                'keterangan_seri' => null,
                'agregasi' => null,
            ];
        }

        $hasilAgregasi = $this->agregasi(
            $kriteria,
            $alternatif,
            $hasilKriteria['bobot'],
            $hasilAlternatif
        );

        return [
            'lolos' => true,
            'matriks_tidak_konsisten' => [],
            'ringkasan_konsistensi' => $ringkasanKonsistensi,
            'kriteria' => $hasilKriteria,
            'bobot_kriteria' => $bobotKriteriaDetail,
            'bobot_kriteria_terurut' => $bobotKriteriaTerurut,
            'alternatif_per_kriteria' => $hasilAlternatif,
            'rekap_bobot_lokal' => $rekapBobotLokal,
            'skor_akhir' => $hasilAgregasi['skor_akhir'],
            'peringkat' => $hasilAgregasi['peringkat'],
            'ada_seri' => $hasilAgregasi['ada_seri'],
            'keterangan_seri' => $hasilAgregasi['keterangan_seri'],
            'agregasi' => $hasilAgregasi,
        ];
    }

    /**
     * Menghitung matriks perbandingan kriteria.
     *
     * @param  array<int, array{nama: string, jenis: string}>  $kriteria
     * @param  array<int, array<int, string|int|float>>  $matriksKriteriaAtas
     * @return array<string, mixed>
     */
    public function hitungKriteria(array $kriteria, array $matriksKriteriaAtas): array
    {
        $label = [];
        foreach (array_values($kriteria) as $idx => $k) {
            $label[] = [
                'kode' => 'C' . ($idx + 1),
                'nama' => $k['nama'],
                'jenis' => strtolower($k['jenis']),
            ];
        }

        return $this->hitungSatuMatriks(
            'Matriks Perbandingan Kriteria',
            $label,
            $matriksKriteriaAtas
        );
    }

    /**
     * Menghitung seluruh matriks perbandingan alternatif untuk tiap kriteria.
     *
     * @param  array<int, array{nama: string, jenis: string}>  $kriteria
     * @param  array<int, array{nama: string}>  $alternatif
     * @param  array<int, array<int, array<int, string|int|float>>>  $matriksAlternatifAtas
     * @return array<int, array<string, mixed>>
     */
    public function hitungAlternatif(
        array $kriteria,
        array $alternatif,
        array $matriksAlternatifAtas
    ): array {
        $labelAlternatif = [];
        foreach (array_values($alternatif) as $idx => $alt) {
            $labelAlternatif[] = [
                'kode' => 'A' . ($idx + 1),
                'nama' => $alt['nama'],
            ];
        }

        $hasil = [];
        foreach (array_values($kriteria) as $kIdx => $k) {
            $kodeKriteria = 'C' . ($kIdx + 1);
            $judul = 'Perbandingan Alternatif — ' . $kodeKriteria . ' ' . $k['nama'];
            $segitigaAtas = $matriksAlternatifAtas[$kIdx] ?? [];

            $detailMatriks = $this->hitungSatuMatriks($judul, $labelAlternatif, $segitigaAtas);
            $detailMatriks['indeks_kriteria'] = $kIdx;
            $detailMatriks['kode_kriteria'] = $kodeKriteria;
            $detailMatriks['nama_kriteria'] = $k['nama'];
            $detailMatriks['jenis_kriteria'] = strtolower($k['jenis']);

            $hasil[$kIdx] = $detailMatriks;
        }

        return $hasil;
    }

    /**
     * Melengkapi matriks n×n dari segitiga atas: diagonal = 1, a[j][i] = 1 / a[i][j].
     *
     * @param  array<int, array<int, string|int|float>>  $segitigaAtas
     * @return array{matriks: array<int, array<int, float>>, pecahan: array<int, array<int, string>>}
     */
    public function lengkapiMatriks(int $ukuran, array $segitigaAtas): array
    {
        $matriks = [];
        $pecahan = [];

        for ($i = 0; $i < $ukuran; $i++) {
            for ($j = 0; $j < $ukuran; $j++) {
                if ($i === $j) {
                    $matriks[$i][$j] = 1.0;
                    $pecahan[$i][$j] = '1';
                } elseif ($i < $j) {
                    if (! isset($segitigaAtas[$i][$j]) || $segitigaAtas[$i][$j] === '') {
                        throw new InvalidArgumentException("Sel matriks [{$i}][{$j}] belum diisi.");
                    }
                    [$nilai, $labelAtas, $labelBawah] = $this->uraiNilaiSaaty($segitigaAtas[$i][$j]);
                    $matriks[$i][$j] = $nilai;
                    $matriks[$j][$i] = 1.0 / $nilai;
                    $pecahan[$i][$j] = $labelAtas;
                    $pecahan[$j][$i] = $labelBawah;
                }
            }
        }

        return [
            'matriks' => $matriks,
            'pecahan' => $pecahan,
        ];
    }

    /**
     * Menghitung λ maks, CI, RI, dan CR suatu matriks n×n.
     *
     * @param  array<int, float>  $jumlahKolom
     * @param  array<int, float>  $bobot
     * @return array<string, mixed>
     */
    public function konsistensi(int $ukuran, array $jumlahKolom, array $bobot): array
    {
        if (! array_key_exists($ukuran, self::TABEL_RI)) {
            throw new InvalidArgumentException("Ukuran matriks {$ukuran} tidak didukung tabel RI (2–10).");
        }

        $lambdaMaks = 0.0;
        $sukuLambda = [];

        for ($i = 0; $i < $ukuran; $i++) {
            $hasilKali = $jumlahKolom[$i] * $bobot[$i];
            $lambdaMaks += $hasilKali;
            $sukuLambda[] = [
                'jumlah_kolom' => $jumlahKolom[$i],
                'bobot' => $bobot[$i],
                'hasil_kali' => $hasilKali,
            ];
        }

        $ci = $ukuran > 1 ? ($lambdaMaks - $ukuran) / ($ukuran - 1) : 0.0;
        // Hindari -0.0000 akibat presisi floating point saat matriks konsisten sempurna
        if (abs($ci) < 1e-14) {
            $ci = 0.0;
        }

        $ri = self::TABEL_RI[$ukuran];

        if ($ukuran <= 2) {
            return [
                'lambda_maks' => $lambdaMaks,
                'suku_lambda' => $sukuLambda,
                'ci' => $ci,
                'ri' => $ri,
                'cr' => 0.0,
                'konsisten' => true,
                'selalu_konsisten' => true,
                'keterangan' => 'Matriks 2×2 selalu konsisten (RI = 0,0000)',
            ];
        }

        $cr = $ci / $ri;
        if (abs($cr) < 1e-14) {
            $cr = 0.0;
        }

        $konsisten = $cr <= (self::BATAS_CR + self::EPSILON_CR);

        return [
            'lambda_maks' => $lambdaMaks,
            'suku_lambda' => $sukuLambda,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'konsisten' => $konsisten,
            'selalu_konsisten' => false,
            'keterangan' => $konsisten
                ? 'Konsisten (CR ≤ 0,1000)'
                : 'Tidak konsisten (CR > 0,1000)',
        ];
    }

    /**
     * Menghitung agregasi skor akhir Σ (bobot kriteria × bobot lokal) dan peringkat.
     *
     * @param  array<int, array{nama: string, jenis: string}>  $kriteria
     * @param  array<int, array{nama: string}>  $alternatif
     * @param  array<int, float>  $bobotKriteria
     * @param  array<int, array<string, mixed>>  $hasilAlternatif
     * @return array<string, mixed>
     */
    public function agregasi(
        array $kriteria,
        array $alternatif,
        array $bobotKriteria,
        array $hasilAlternatif
    ): array {
        $kriteria = array_values($kriteria);
        $alternatif = array_values($alternatif);

        $skorAkhir = [];

        foreach ($alternatif as $aIdx => $alt) {
            $total = 0.0;
            $suku = [];

            foreach ($kriteria as $kIdx => $k) {
                $bk = $bobotKriteria[$kIdx];
                $bl = $hasilAlternatif[$kIdx]['bobot'][$aIdx];
                $hasilKali = $bk * $bl;
                $total += $hasilKali;

                $suku[] = [
                    'indeks_kriteria' => $kIdx,
                    'kode_kriteria' => 'C' . ($kIdx + 1),
                    'nama_kriteria' => $k['nama'],
                    'jenis_kriteria' => strtolower($k['jenis']),
                    'bobot_kriteria' => $bk,
                    'bobot_lokal' => $bl,
                    'hasil_kali' => $hasilKali,
                ];
            }

            $skorAkhir[] = [
                'indeks' => $aIdx,
                'kode' => 'A' . ($aIdx + 1),
                'nama' => $alt['nama'],
                'skor' => $total,
                'skor_4_desimal' => round($total, 4),
                'suku' => $suku,
            ];
        }

        // Urutkan dari skor tertinggi dengan presisi penuh
        $terurut = $skorAkhir;
        usort($terurut, static function (array $a, array $b): int {
            $cmp = $b['skor'] <=> $a['skor'];

            return $cmp !== 0 ? $cmp : ($a['indeks'] <=> $b['indeks']);
        });

        // Penentuan peringkat: seri hanya jika skor sama persis sampai 4 desimal (KF-07)
        $adaSeri = false;
        $peringkat = [];
        foreach ($terurut as $posisi => $item) {
            if ($posisi > 0 && abs($item['skor_4_desimal'] - $peringkat[$posisi - 1]['skor_4_desimal']) < 1e-9) {
                $item['peringkat'] = $peringkat[$posisi - 1]['peringkat'];
                $item['seri'] = true;
                $peringkat[$posisi - 1]['seri'] = true;
                $adaSeri = true;
            } else {
                $item['peringkat'] = $posisi + 1;
                $item['seri'] = false;
            }
            $peringkat[] = $item;
        }

        // Sisipkan nomor peringkat kembali ke urutan asli A1..Am juga untuk kemudahan referensi
        $petaPeringkat = [];
        foreach ($peringkat as $item) {
            $petaPeringkat[$item['indeks']] = [
                'peringkat' => $item['peringkat'],
                'seri' => $item['seri'],
            ];
        }

        foreach ($skorAkhir as $idx => $item) {
            $skorAkhir[$idx]['peringkat'] = $petaPeringkat[$item['indeks']]['peringkat'];
            $skorAkhir[$idx]['seri'] = $petaPeringkat[$item['indeks']]['seri'];
        }

        return [
            'skor_akhir' => $skorAkhir,
            'peringkat' => $peringkat,
            'ada_seri' => $adaSeri,
            'keterangan_seri' => $adaSeri
                ? 'Terdapat alternatif dengan skor akhir yang sama persis hingga 4 angka desimal sehingga memperoleh peringkat yang sama.'
                : null,
        ];
    }

    /**
     * Langkah lengkap satu matriks perbandingan berpasangan (Blueprint §4.2).
     *
     * @param  array<int, array<string, string>>  $labelItem
     * @param  array<int, array<int, string|int|float>>  $segitigaAtas
     * @return array<string, mixed>
     */
    private function hitungSatuMatriks(
        string $judul,
        array $labelItem,
        array $segitigaAtas
    ): array {
        $ukuran = count($labelItem);
        $lengkap = $this->lengkapiMatriks($ukuran, $segitigaAtas);
        $matriks = $lengkap['matriks'];
        $pecahan = $lengkap['pecahan'];

        // Langkah 2: Jumlah tiap kolom
        $jumlahKolom = array_fill(0, $ukuran, 0.0);
        for ($j = 0; $j < $ukuran; $j++) {
            $totalKolom = 0.0;
            for ($i = 0; $i < $ukuran; $i++) {
                $totalKolom += $matriks[$i][$j];
            }
            $jumlahKolom[$j] = $totalKolom;
        }

        // Langkah 3 & 4: Matriks ternormalisasi dan bobot prioritas (rata-rata baris)
        $normalisasi = [];
        $bobot = [];
        $jumlahBarisNormalisasi = [];

        for ($i = 0; $i < $ukuran; $i++) {
            $totalBaris = 0.0;
            for ($j = 0; $j < $ukuran; $j++) {
                $nilaiNorm = $matriks[$i][$j] / $jumlahKolom[$j];
                $normalisasi[$i][$j] = $nilaiNorm;
                $totalBaris += $nilaiNorm;
            }
            $jumlahBarisNormalisasi[$i] = $totalBaris;
            $bobot[$i] = $totalBaris / $ukuran;
        }

        // Langkah 5–7: Uji konsistensi
        $ujiKonsistensi = $this->konsistensi($ukuran, $jumlahKolom, $bobot);

        return [
            'judul' => $judul,
            'ukuran' => $ukuran,
            'label' => $labelItem,
            'matriks' => $matriks,
            'pecahan' => $pecahan,
            'jumlah_kolom' => $jumlahKolom,
            'normalisasi' => $normalisasi,
            'jumlah_baris_normalisasi' => $jumlahBarisNormalisasi,
            'bobot' => $bobot,
            'jumlah_bobot' => array_sum($bobot),
            'konsistensi' => $ujiKonsistensi,
        ];
    }

    /**
     * Mengurai input skala Saaty (1..9 atau '1/2'..'1/9') menjadi float presisi penuh
     * dan label pecahan untuk sel atas serta sel kebalikannya.
     *
     * @return array{0: float, 1: string, 2: string}
     */
    private function uraiNilaiSaaty(string|int|float $mentah): array
    {
        if (is_int($mentah)) {
            if ($mentah >= 1 && $mentah <= 9) {
                return [
                    (float) $mentah,
                    (string) $mentah,
                    $mentah === 1 ? '1' : '1/' . $mentah,
                ];
            }

            throw new InvalidArgumentException("Nilai Saaty '{$mentah}' berada di luar skala 1–9.");
        }

        if (is_string($mentah)) {
            $teks = trim($mentah);

            if (preg_match('/^[1-9]$/', $teks) === 1) {
                $n = (int) $teks;

                return [
                    (float) $n,
                    (string) $n,
                    $n === 1 ? '1' : '1/' . $n,
                ];
            }

            if (preg_match('/^1\/([2-9])$/', $teks, $cocok) === 1) {
                $penyebut = (int) $cocok[1];

                return [
                    1.0 / $penyebut,
                    '1/' . $penyebut,
                    (string) $penyebut,
                ];
            }

            throw new InvalidArgumentException("Nilai Saaty '{$mentah}' tidak sesuai skala 1–9.");
        }

        // Dukungan float langsung untuk pengujian unit internal bila diperlukan
        for ($n = 1; $n <= 9; $n++) {
            if (abs($mentah - $n) < 1e-12) {
                return [
                    (float) $n,
                    (string) $n,
                    $n === 1 ? '1' : '1/' . $n,
                ];
            }
            if ($n >= 2 && abs($mentah - (1.0 / $n)) < 1e-12) {
                return [
                    1.0 / $n,
                    '1/' . $n,
                    (string) $n,
                ];
            }
        }

        throw new InvalidArgumentException("Nilai Saaty '{$mentah}' tidak termasuk skala Saaty 1–9.");
    }
}
