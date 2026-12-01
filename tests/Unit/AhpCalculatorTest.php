<?php

declare(strict_types=1);

use App\Services\AhpCalculator;
use App\Support\AhpDataContoh;

test('tabel RI sama persis dengan PRD pasal 4 untuk n = 2 sampai 10', function () {
    $calculator = new AhpCalculator();
    $ri = $calculator->tabelRi();

    expect($ri[1])->toBe(0.0)
        ->and($ri[2])->toBe(0.0)
        ->and($ri[3])->toBe(0.58)
        ->and($ri[4])->toBe(0.90)
        ->and($ri[5])->toBe(1.12)
        ->and($ri[6])->toBe(1.24)
        ->and($ri[7])->toBe(1.32)
        ->and($ri[8])->toBe(1.41)
        ->and($ri[9])->toBe(1.45)
        ->and($ri[10])->toBe(1.49);
});

test('data contoh menghasilkan bobot kriteria, CR, skor akhir, dan peringkat yang sama persis dengan dokumen perhitungan manual', function () {
    $calculator = new AhpCalculator();
    $contoh = AhpDataContoh::data();

    $hasil = $calculator->hitung(
        $contoh['kriteria'],
        $contoh['alternatif'],
        $contoh['matriks_kriteria'],
        $contoh['matriks_alternatif']
    );

    expect($hasil['lolos'])->toBeTrue()
        ->and($hasil['matriks_tidak_konsisten'])->toBeEmpty();

    // Verifikasi bobot kriteria terurut sesuai PRD §2 & Prompt poin 5:
    // C1 0,3655, C2 0,2116, C3 0,1678, C5 0,1151, C4 0,0823, C6 0,0577
    $bobotTerurut = $hasil['bobot_kriteria_terurut'];
    expect($bobotTerurut[0]['kode'])->toBe('C1')
        ->and(round($bobotTerurut[0]['bobot'], 4))->toBe(0.3655)
        ->and($bobotTerurut[1]['kode'])->toBe('C2')
        ->and(round($bobotTerurut[1]['bobot'], 4))->toBe(0.2116)
        ->and($bobotTerurut[2]['kode'])->toBe('C3')
        ->and(round($bobotTerurut[2]['bobot'], 4))->toBe(0.1678)
        ->and($bobotTerurut[3]['kode'])->toBe('C5')
        ->and(round($bobotTerurut[3]['bobot'], 4))->toBe(0.1151)
        ->and($bobotTerurut[4]['kode'])->toBe('C4')
        ->and(round($bobotTerurut[4]['bobot'], 4))->toBe(0.0823)
        ->and($bobotTerurut[5]['kode'])->toBe('C6')
        ->and(round($bobotTerurut[5]['bobot'], 4))->toBe(0.0577);

    // Verifikasi lambda maks, CI, dan CR matriks kriteria
    expect(round($hasil['kriteria']['konsistensi']['lambda_maks'], 4))->toBe(6.2056)
        ->and(round($hasil['kriteria']['konsistensi']['ci'], 4))->toBe(0.0411)
        ->and(round($hasil['kriteria']['konsistensi']['cr'], 4))->toBe(0.0332);

    // Verifikasi CR ke-6 matriks alternatif (C1..C6)
    $crAlternatifDiharapkan = [0.0146, 0.0364, 0.0045, 0.0146, 0.0244, 0.0146];
    foreach ($crAlternatifDiharapkan as $idx => $crHarap) {
        expect(round($hasil['alternatif_per_kriteria'][$idx]['konsistensi']['cr'], 4))->toBe($crHarap);
    }

    // Verifikasi peringkat dan skor akhir:
    // 1. A2 0,3157 | 2. A3 0,2725 | 3. A1 0,2494 | 4. A4 0,1623
    $peringkat = $hasil['peringkat'];
    expect($peringkat)->toHaveCount(4)
        ->and($peringkat[0]['kode'])->toBe('A2')
        ->and($peringkat[0]['peringkat'])->toBe(1)
        ->and(round($peringkat[0]['skor'], 4))->toBe(0.3157)
        ->and($peringkat[1]['kode'])->toBe('A3')
        ->and($peringkat[1]['peringkat'])->toBe(2)
        ->and(round($peringkat[1]['skor'], 4))->toBe(0.2725)
        ->and($peringkat[2]['kode'])->toBe('A1')
        ->and($peringkat[2]['peringkat'])->toBe(3)
        ->and(round($peringkat[2]['skor'], 4))->toBe(0.2494)
        ->and($peringkat[3]['kode'])->toBe('A4')
        ->and($peringkat[3]['peringkat'])->toBe(4)
        ->and(round($peringkat[3]['skor'], 4))->toBe(0.1623);
});

test('matriks yang dilengkapi server selalu bersifat resiprokal dan berdiagonal 1', function () {
    $calculator = new AhpCalculator();
    $segitigaAtas = [
        0 => [1 => '3', 2 => '1/5', 3 => '7'],
        1 => [2 => '1/2', 3 => '4'],
        2 => [3 => '9'],
    ];

    $lengkap = $calculator->lengkapiMatriks(4, $segitigaAtas);
    $matriks = $lengkap['matriks'];

    for ($i = 0; $i < 4; $i++) {
        expect($matriks[$i][$i])->toBe(1.0);
        for ($j = 0; $j < 4; $j++) {
            expect(abs(($matriks[$i][$j] * $matriks[$j][$i]) - 1.0))->toBeLessThan(1e-12);
        }
    }
});

test('matriks tidak konsisten (CR > 0,10) memblokir skor akhir dan peringkat, sedangkan CR tepat 0,10 tetap lolos', function () {
    $calculator = new AhpCalculator();
    $contoh = AhpDataContoh::data();

    // Buat kontradiksi ekstrem pada matriks alternatif C1: A1 > A2 (9), A2 > A3 (9), tetapi A1 < A3 (1/9)
    $contoh['matriks_alternatif'][0] = [
        0 => [1 => '9', 2 => '1/9', 3 => '9'],
        1 => [2 => '9', 3 => '1/9'],
        2 => [3 => '9'],
    ];

    $hasil = $calculator->hitung(
        $contoh['kriteria'],
        $contoh['alternatif'],
        $contoh['matriks_kriteria'],
        $contoh['matriks_alternatif']
    );

    expect($hasil['lolos'])->toBeFalse()
        ->and($hasil['skor_akhir'])->toBeNull()
        ->and($hasil['peringkat'])->toBeNull()
        ->and($hasil['matriks_tidak_konsisten'])->toHaveCount(1)
        ->and($hasil['matriks_tidak_konsisten'][0]['nama'])->toBe('Perbandingan Alternatif — C1 Biaya sewa')
        ->and($hasil['matriks_tidak_konsisten'][0]['cr'])->toBeGreaterThan(0.10);

    // Uji batas tepat CR = 0,10 pada n = 5 (RI = 1,12 -> CI = 0,112 -> lambda_maks = 5 + 4 * 0,112 = 5,448)
    $tepatBatas = $calculator->konsistensi(
        5,
        [5.448, 5.448, 5.448, 5.448, 5.448],
        [0.2, 0.2, 0.2, 0.2, 0.2]
    );
    expect(round($tepatBatas['cr'], 4))->toBe(0.1000)
        ->and($tepatBatas['konsisten'])->toBeTrue();

    // Uji sedikit di atas batas CR = 0,1001 pada n = 5 (CI = 0,1001 * 1,12 = 0,112112 -> lambda_maks = 5,448448)
    $lewatBatas = $calculator->konsistensi(
        5,
        [5.448448, 5.448448, 5.448448, 5.448448, 5.448448],
        [0.2, 0.2, 0.2, 0.2, 0.2]
    );
    expect(round($lewatBatas['cr'], 4))->toBe(0.1001)
        ->and($lewatBatas['konsisten'])->toBeFalse();
});

test('matriks 2x2 selalu konsisten dengan CR 0,0000 tanpa pembagian nol', function () {
    $calculator = new AhpCalculator();

    $hasil = $calculator->hitung(
        [
            ['nama' => 'Biaya sewa', 'jenis' => 'cost'],
            ['nama' => 'Arus pengunjung', 'jenis' => 'benefit'],
        ],
        [
            ['nama' => 'Lokasi A'],
            ['nama' => 'Lokasi B'],
        ],
        [0 => [1 => '5']],
        [
            0 => [0 => [1 => '3']],
            1 => [0 => [1 => '1/4']],
        ]
    );

    expect($hasil['lolos'])->toBeTrue()
        ->and($hasil['kriteria']['konsistensi']['cr'])->toBe(0.0)
        ->and($hasil['kriteria']['konsistensi']['selalu_konsisten'])->toBeTrue()
        ->and($hasil['kriteria']['konsistensi']['keterangan'])->toContain('2×2 selalu konsisten')
        ->and($hasil['peringkat'])->toHaveCount(2);
});
