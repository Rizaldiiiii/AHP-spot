<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\HitungRequest;
use App\Services\AhpCalculator;
use App\Support\AhpDataContoh;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AHPController extends Controller
{
    public function index(Request $request): View
    {
        $dataContoh = AhpDataContoh::data();

        // Pertahankan isian pengguna dari session old input bila validasi gagal sebelumnya
        $adaOldInput = is_array($request->old('kriteria')) || is_array($request->old('alternatif'));

        $isian = $adaOldInput
            ? [
                'kriteria' => array_values((array) $request->old('kriteria', $dataContoh['kriteria'])),
                'alternatif' => array_values((array) $request->old('alternatif', $dataContoh['alternatif'])),
                'matriks_kriteria' => (array) $request->old('matriks_kriteria', $dataContoh['matriks_kriteria']),
                'matriks_alternatif' => (array) $request->old('matriks_alternatif', $dataContoh['matriks_alternatif']),
            ]
            : $dataContoh;

        return view('ahp.index', [
            'isian' => $isian,
            'dataContoh' => $dataContoh,
            'dataReset' => AhpDataContoh::dataReset(),
            'pilihanSaaty' => AhpDataContoh::pilihanSaaty(),
            'tabelRi' => AhpCalculator::TABEL_RI,
            'hasil' => null,
        ]);
    }

    public function hitung(HitungRequest $request, AhpCalculator $calculator): View
    {
        $kriteria = array_values((array) $request->input('kriteria', []));
        $alternatif = array_values((array) $request->input('alternatif', []));
        $matriksKriteria = (array) $request->input('matriks_kriteria', []);
        $matriksAlternatif = (array) $request->input('matriks_alternatif', []);

        $hasil = $calculator->hitung(
            $kriteria,
            $alternatif,
            $matriksKriteria,
            $matriksAlternatif
        );

        return view('ahp.index', [
            'isian' => [
                'kriteria' => $kriteria,
                'alternatif' => $alternatif,
                'matriks_kriteria' => $matriksKriteria,
                'matriks_alternatif' => $matriksAlternatif,
            ],
            'dataContoh' => AhpDataContoh::data(),
            'dataReset' => AhpDataContoh::dataReset(),
            'pilihanSaaty' => AhpDataContoh::pilihanSaaty(),
            'tabelRi' => $calculator->tabelRi(),
            'hasil' => $hasil,
        ]);
    }
}
