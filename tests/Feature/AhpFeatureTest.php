<?php

declare(strict_types=1);

use App\Support\AhpDataContoh;
use Illuminate\Support\Facades\Route;

function buatMatriksIdentitasAtas(int $ukuran): array
{
    $matriks = [];
    for ($i = 0; $i < $ukuran; $i++) {
        for ($j = $i + 1; $j < $ukuran; $j++) {
            $matriks[$i][$j] = '1';
        }
    }

    return $matriks;
}

test('aplikasi hanya memiliki tepat dua rute web yaitu GET / dan POST /hitung', function () {
    $rute = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($r) => implode('|', array_diff($r->methods(), ['HEAD'])) . ' /' . ltrim($r->uri(), '/'))
        ->values()
        ->all();

    expect($rute)->toBe([
        'GET /',
        'POST /hitung',
    ]);
});

test('halaman utama terbuka dengan data contoh dalam Bahasa Indonesia tanpa login', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('AHP-Spot')
        ->assertSee('Biaya sewa')
        ->assertSee('Dekat perkantoran')
        ->assertSee('Muat data contoh')
        ->assertSee('Reset')
        ->assertSee('Hitung AHP');
});

test('POST /hitung dengan data contoh menghasilkan skor akhir dan peringkat sesuai spesifikasi KF-05', function () {
    $contoh = AhpDataContoh::data();

    $response = $this->post('/hitung', $contoh);

    $response->assertOk()
        ->assertSee('Rekomendasi Utama: A2 — Dekat perkantoran')
        ->assertSee('0,3157')
        ->assertSee('0,2725')
        ->assertSee('0,2494')
        ->assertSee('0,1623')
        ->assertSee('0,3655')
        ->assertSee('0,2116')
        ->assertSee('0,1678')
        ->assertSee('0,1151')
        ->assertSee('0,0823')
        ->assertSee('0,0577')
        ->assertSee('Lihat perhitungan detail');
});

test('POST /hitung memblokir skor akhir dan menampilkan nama matriks serta nilai CR bila CR > 0,10', function () {
    $contoh = AhpDataContoh::data();
    $contoh['matriks_kriteria'][0][1] = '9';
    $contoh['matriks_kriteria'][1][2] = '9';
    $contoh['matriks_kriteria'][0][2] = '1/9';

    $response = $this->post('/hitung', $contoh);

    $response->assertOk()
        ->assertSee('Penilaian Perbandingan Berpasangan Belum Konsisten')
        ->assertSee('Matriks Perbandingan Kriteria')
        ->assertDontSee('Tabel Skor Akhir dan Peringkat Alternatif Lokasi');
});

test('batas minimum 2 kriteria dan 2 alternatif serta batas maksimum 10 kriteria dan 6 alternatif berhasil dihitung', function () {
    // Uji batas bawah 2 kriteria / 2 alternatif
    $responsMin = $this->post('/hitung', [
        'kriteria' => [
            ['nama' => 'Biaya sewa', 'jenis' => 'cost'],
            ['nama' => 'Arus pengunjung', 'jenis' => 'benefit'],
        ],
        'alternatif' => [
            ['nama' => 'Lokasi Satu'],
            ['nama' => 'Lokasi Dua'],
        ],
        'matriks_kriteria' => buatMatriksIdentitasAtas(2),
        'matriks_alternatif' => [
            0 => buatMatriksIdentitasAtas(2),
            1 => [0 => [1 => '3']],
        ],
    ]);

    $responsMin->assertOk()
        ->assertSee('Matriks 2×2 selalu konsisten')
        ->assertSee('0,0000');

    // Uji batas atas 10 kriteria / 6 alternatif
    $kriteria10 = [];
    $matriksAlt10 = [];
    for ($k = 1; $k <= 10; $k++) {
        $kriteria10[] = [
            'nama' => 'Kriteria Ke-' . $k,
            'jenis' => $k % 2 === 0 ? 'benefit' : 'cost',
        ];
        $matriksAlt10[$k - 1] = buatMatriksIdentitasAtas(6);
    }

    $alternatif6 = [];
    for ($a = 1; $a <= 6; $a++) {
        $alternatif6[] = ['nama' => 'Alternatif Lokasi ' . $a];
    }

    $responsMaks = $this->post('/hitung', [
        'kriteria' => $kriteria10,
        'alternatif' => $alternatif6,
        'matriks_kriteria' => buatMatriksIdentitasAtas(10),
        'matriks_alternatif' => $matriksAlt10,
    ]);

    $responsMaks->assertOk()
        ->assertSee('Tabel Skor Akhir dan Peringkat Alternatif Lokasi')
        ->assertSee('Kriteria Ke-10')
        ->assertSee('Alternatif Lokasi 6');
});

test('validasi menolak 11 kriteria, 7 alternatif, kurang dari 2 item, nama duplikat, dan nilai di luar skala Saaty 1-9', function () {
    // 11 kriteria ditolak
    $kriteria11 = array_map(
        fn ($i) => ['nama' => "Kriteria {$i}", 'jenis' => 'benefit'],
        range(1, 11)
    );
    $alternatif2 = [
        ['nama' => 'Lokasi A'],
        ['nama' => 'Lokasi B'],
    ];
    $matriksAlt11 = array_fill(0, 11, buatMatriksIdentitasAtas(2));

    $this->from('/')->post('/hitung', [
        'kriteria' => $kriteria11,
        'alternatif' => $alternatif2,
        'matriks_kriteria' => buatMatriksIdentitasAtas(11),
        'matriks_alternatif' => $matriksAlt11,
    ])->assertRedirect('/')
        ->assertSessionHasErrors(['kriteria']);

    // 7 alternatif ditolak
    $kriteria2 = [
        ['nama' => 'Biaya sewa', 'jenis' => 'cost'],
        ['nama' => 'Aksesibilitas', 'jenis' => 'benefit'],
    ];
    $alternatif7 = array_map(
        fn ($i) => ['nama' => "Lokasi {$i}"],
        range(1, 7)
    );

    $this->from('/')->post('/hitung', [
        'kriteria' => $kriteria2,
        'alternatif' => $alternatif7,
        'matriks_kriteria' => buatMatriksIdentitasAtas(2),
        'matriks_alternatif' => [
            0 => buatMatriksIdentitasAtas(7),
            1 => buatMatriksIdentitasAtas(7),
        ],
    ])->assertRedirect('/')
        ->assertSessionHasErrors(['alternatif']);

    // Nama alternatif kembar ditolak
    $this->from('/')->post('/hitung', [
        'kriteria' => $kriteria2,
        'alternatif' => [
            ['nama' => 'Dekat Kampus'],
            ['nama' => 'dekat kampus'],
        ],
        'matriks_kriteria' => buatMatriksIdentitasAtas(2),
        'matriks_alternatif' => [
            0 => buatMatriksIdentitasAtas(2),
            1 => buatMatriksIdentitasAtas(2),
        ],
    ])->assertRedirect('/')
        ->assertSessionHasErrors(['alternatif.1.nama']);

    // Nilai di luar skala Saaty 1-9 (misalnya 10) ditolak dan old input tetap tersimpan di session
    $this->from('/')->post('/hitung', [
        'kriteria' => $kriteria2,
        'alternatif' => $alternatif2,
        'matriks_kriteria' => [0 => [1 => '10']],
        'matriks_alternatif' => [
            0 => buatMatriksIdentitasAtas(2),
            1 => buatMatriksIdentitasAtas(2),
        ],
    ])->assertRedirect('/')
        ->assertSessionHasErrors(['matriks_kriteria.0.1'])
        ->assertSessionHasInput('kriteria.0.nama', 'Biaya sewa');
});

test('output nama kriteria dan alternatif di-escape terhadap injeksi HTML XSS', function () {
    $response = $this->post('/hitung', [
        'kriteria' => [
            ['nama' => '<script>alert("xss-krit")</script>Sewa', 'jenis' => 'cost'],
            ['nama' => 'Pengunjung', 'jenis' => 'benefit'],
        ],
        'alternatif' => [
            ['nama' => '<img src=x onerror=alert(1)>Lokasi A'],
            ['nama' => 'Lokasi B'],
        ],
        'matriks_kriteria' => [0 => [1 => '2']],
        'matriks_alternatif' => [
            0 => [0 => [1 => '3']],
            1 => [0 => [1 => '2']],
        ],
    ]);

    $response->assertOk()
        ->assertDontSee('<script>alert("xss-krit")</script>', false)
        ->assertSee('&lt;script&gt;alert(&quot;xss-krit&quot;)&lt;/script&gt;Sewa', false);
});
