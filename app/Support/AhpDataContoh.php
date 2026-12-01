<?php

declare(strict_types=1);

namespace App\Support;

final class AhpDataContoh
{
    /**
     * Daftar nilai skala Saaty 1–9 yang sah pada sel segitiga atas matriks perbandingan
     * (mencakup arah baris lebih penting 1–9 maupun kolom lebih penting 1/2–1/9).
     *
     * @return array<int, array{nilai: string, label: string, kelompok: string}>
     */
    public static function pilihanSaaty(): array
    {
        return [
            ['nilai' => '1', 'label' => '1 — Sama penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '2', 'label' => '2 — Mendekati sedikit lebih penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '3', 'label' => '3 — Sedikit lebih penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '4', 'label' => '4 — Mendekati lebih penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '5', 'label' => '5 — Lebih penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '6', 'label' => '6 — Mendekati sangat penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '7', 'label' => '7 — Sangat penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '8', 'label' => '8 — Mendekati mutlak lebih penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '9', 'label' => '9 — Mutlak lebih penting', 'kelompok' => 'Baris sama / lebih diutamakan (1–9)'],
            ['nilai' => '1/2', 'label' => '1/2 — Kolom mendekati sedikit lebih penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/3', 'label' => '1/3 — Kolom sedikit lebih penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/4', 'label' => '1/4 — Kolom mendekati lebih penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/5', 'label' => '1/5 — Kolom lebih penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/6', 'label' => '1/6 — Kolom mendekati sangat penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/7', 'label' => '1/7 — Kolom sangat penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/8', 'label' => '1/8 — Kolom mendekati mutlak lebih penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
            ['nilai' => '1/9', 'label' => '1/9 — Kolom mutlak lebih penting', 'kelompok' => 'Kolom lebih diutamakan (kebalikan 1/2–1/9)'],
        ];
    }

    /**
     * Daftar nilai string skala Saaty yang diizinkan di server.
     *
     * @return array<int, string>
     */
    public static function nilaiSaatySah(): array
    {
        return array_column(self::pilihanSaaty(), 'nilai');
    }

    /**
     * Data contoh resmi PRD §2 dan dokumen Perhitungan Manual AHP.
     *
     * @return array{
     *     kriteria: array<int, array{nama: string, jenis: string}>,
     *     alternatif: array<int, array{nama: string}>,
     *     matriks_kriteria: array<int, array<int, string>>,
     *     matriks_alternatif: array<int, array<int, array<int, string>>>
     * }
     */
    public static function data(): array
    {
        return [
            'kriteria' => self::kriteria(),
            'alternatif' => self::alternatif(),
            'matriks_kriteria' => self::matriksKriteria(),
            'matriks_alternatif' => self::matriksAlternatif(),
        ];
    }

    /**
     * Data kosong minimum untuk aksi Reset (2 kriteria kosong, 2 alternatif kosong).
     *
     * @return array{
     *     kriteria: array<int, array{nama: string, jenis: string}>,
     *     alternatif: array<int, array{nama: string}>,
     *     matriks_kriteria: array<int, array<int, string>>,
     *     matriks_alternatif: array<int, array<int, array<int, string>>>
     * }
     */
    public static function dataReset(): array
    {
        return [
            'kriteria' => [
                ['nama' => '', 'jenis' => 'benefit'],
                ['nama' => '', 'jenis' => 'benefit'],
            ],
            'alternatif' => [
                ['nama' => ''],
                ['nama' => ''],
            ],
            'matriks_kriteria' => [
                0 => [1 => '1'],
            ],
            'matriks_alternatif' => [
                0 => [0 => [1 => '1']],
                1 => [0 => [1 => '1']],
            ],
        ];
    }

    /**
     * @return array<int, array{nama: string, jenis: string}>
     */
    public static function kriteria(): array
    {
        return [
            ['nama' => 'Biaya sewa', 'jenis' => 'cost'],
            ['nama' => 'Arus pengunjung', 'jenis' => 'benefit'],
            ['nama' => 'Aksesibilitas', 'jenis' => 'benefit'],
            ['nama' => 'Tingkat persaingan', 'jenis' => 'cost'],
            ['nama' => 'Visibilitas lokasi', 'jenis' => 'benefit'],
            ['nama' => 'Fasilitas pendukung', 'jenis' => 'benefit'],
        ];
    }

    /**
     * @return array<int, array{nama: string}>
     */
    public static function alternatif(): array
    {
        return [
            ['nama' => 'Tepi jalan raya kota'],
            ['nama' => 'Dekat perkantoran'],
            ['nama' => 'Dekat kampus'],
            ['nama' => 'Dekat rumah sakit'],
        ];
    }

    /**
     * Segitiga atas matriks perbandingan kriteria 6×6 (PRD §2 / Perhitungan Manual §1).
     *
     * @return array<int, array<int, string>>
     */
    public static function matriksKriteria(): array
    {
        return [
            0 => [1 => '3', 2 => '2', 3 => '4', 4 => '3', 5 => '5'],
            1 => [2 => '2', 3 => '3', 4 => '2', 5 => '3'],
            2 => [3 => '2', 4 => '2', 5 => '3'],
            3 => [4 => '1/2', 5 => '2'],
            4 => [5 => '2'],
        ];
    }

    /**
     * Segitiga atas matriks perbandingan alternatif 4×4 untuk tiap kriteria C1–C6
     * (Perhitungan Manual §2.1–§2.6).
     *
     * @return array<int, array<int, array<int, string>>>
     */
    public static function matriksAlternatif(): array
    {
        return [
            // C1 — Biaya sewa
            0 => [
                0 => [1 => '1/3', 2 => '1/2', 3 => '2'],
                1 => [2 => '2', 3 => '4'],
                2 => [3 => '3'],
            ],
            // C2 — Arus pengunjung
            1 => [
                0 => [1 => '1/2', 2 => '1/4', 3 => '3'],
                1 => [2 => '1/2', 3 => '4'],
                2 => [3 => '5'],
            ],
            // C3 — Aksesibilitas
            2 => [
                0 => [1 => '2', 2 => '3', 3 => '2'],
                1 => [2 => '2', 3 => '1'],
                2 => [3 => '1/2'],
            ],
            // C4 — Tingkat persaingan
            3 => [
                0 => [1 => '2', 2 => '3', 3 => '1/2'],
                1 => [2 => '2', 3 => '1/3'],
                2 => [3 => '1/4'],
            ],
            // C5 — Visibilitas lokasi
            4 => [
                0 => [1 => '3', 2 => '2', 3 => '5'],
                1 => [2 => '1/2', 3 => '3'],
                2 => [3 => '4'],
            ],
            // C6 — Fasilitas pendukung
            5 => [
                0 => [1 => '1/2', 2 => '2', 3 => '1/3'],
                1 => [2 => '3', 3 => '1/2'],
                2 => [3 => '1/4'],
            ],
        ];
    }
}
