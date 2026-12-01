<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Support\AhpDataContoh;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class HitungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $kriteria = $this->input('kriteria');
        if (is_array($kriteria)) {
            $kriteriaBersih = [];
            foreach (array_values($kriteria) as $item) {
                $kriteriaBersih[] = [
                    'nama' => is_array($item) && isset($item['nama']) && is_string($item['nama'])
                        ? trim($item['nama'])
                        : '',
                    'jenis' => is_array($item) && isset($item['jenis']) && is_string($item['jenis'])
                        ? strtolower(trim($item['jenis']))
                        : '',
                ];
            }
            $this->merge(['kriteria' => $kriteriaBersih]);
        }

        $alternatif = $this->input('alternatif');
        if (is_array($alternatif)) {
            $alternatifBersih = [];
            foreach (array_values($alternatif) as $item) {
                $alternatifBersih[] = [
                    'nama' => is_array($item) && isset($item['nama']) && is_string($item['nama'])
                        ? trim($item['nama'])
                        : '',
                ];
            }
            $this->merge(['alternatif' => $alternatifBersih]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kriteria' => ['required', 'array', 'min:2', 'max:10'],
            'kriteria.*.nama' => ['required', 'string', 'max:100'],
            'kriteria.*.jenis' => ['required', 'string', 'in:cost,benefit'],
            'alternatif' => ['required', 'array', 'min:2', 'max:6'],
            'alternatif.*.nama' => ['required', 'string', 'max:100'],
            'matriks_kriteria' => ['required', 'array'],
            'matriks_alternatif' => ['required', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kriteria.required' => 'Daftar kriteria wajib diisi (minimal 2 dan maksimal 10 kriteria).',
            'kriteria.array' => 'Format daftar kriteria tidak sah.',
            'kriteria.min' => 'Jumlah kriteria minimal 2 kriteria.',
            'kriteria.max' => 'Jumlah kriteria maksimal 10 kriteria.',
            'alternatif.required' => 'Daftar alternatif wajib diisi (minimal 2 dan maksimal 6 alternatif).',
            'alternatif.array' => 'Format daftar alternatif tidak sah.',
            'alternatif.min' => 'Jumlah alternatif minimal 2 alternatif.',
            'alternatif.max' => 'Jumlah alternatif maksimal 6 alternatif.',
            'matriks_kriteria.required' => 'Matriks Perbandingan Kriteria belum lengkap.',
            'matriks_kriteria.array' => 'Format Matriks Perbandingan Kriteria tidak sah.',
            'matriks_alternatif.required' => 'Matriks Perbandingan Alternatif belum lengkap.',
            'matriks_alternatif.array' => 'Format Matriks Perbandingan Alternatif tidak sah.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $kriteria = $this->input('kriteria');
            $alternatif = $this->input('alternatif');
            $nilaiSah = AhpDataContoh::nilaiSaatySah();

            // Pesan spesifik per baris kriteria (menyebut kode C1..Cn)
            if (is_array($kriteria)) {
                foreach ($kriteria as $idx => $k) {
                    $kode = 'C' . ($idx + 1);
                    $nama = is_array($k) ? ($k['nama'] ?? '') : '';
                    $jenis = is_array($k) ? ($k['jenis'] ?? '') : '';

                    if ($nama === '') {
                        $validator->errors()->forget("kriteria.{$idx}.nama");
                        $validator->errors()->add(
                            "kriteria.{$idx}.nama",
                            "Nama kriteria {$kode} wajib diisi dan tidak boleh kosong."
                        );
                    } elseif (mb_strlen($nama) > 100) {
                        $validator->errors()->forget("kriteria.{$idx}.nama");
                        $validator->errors()->add(
                            "kriteria.{$idx}.nama",
                            "Nama kriteria {$kode} maksimal 100 karakter."
                        );
                    }

                    if (! in_array($jenis, ['cost', 'benefit'], true)) {
                        $validator->errors()->forget("kriteria.{$idx}.jenis");
                        $validator->errors()->add(
                            "kriteria.{$idx}.jenis",
                            "Jenis kriteria {$kode} wajib dipilih antara Cost atau Benefit."
                        );
                    }
                }
            }

            // Pesan spesifik per baris alternatif + pengecekan keunikan nama (KF-02)
            if (is_array($alternatif)) {
                $namaTerpakai = [];
                foreach ($alternatif as $idx => $alt) {
                    $kode = 'A' . ($idx + 1);
                    $nama = is_array($alt) ? ($alt['nama'] ?? '') : '';

                    if ($nama === '') {
                        $validator->errors()->forget("alternatif.{$idx}.nama");
                        $validator->errors()->add(
                            "alternatif.{$idx}.nama",
                            "Nama alternatif {$kode} wajib diisi dan tidak boleh kosong."
                        );
                        continue;
                    }

                    if (mb_strlen($nama) > 100) {
                        $validator->errors()->forget("alternatif.{$idx}.nama");
                        $validator->errors()->add(
                            "alternatif.{$idx}.nama",
                            "Nama alternatif {$kode} maksimal 100 karakter."
                        );
                        continue;
                    }

                    $kunciUnik = mb_strtolower($nama);
                    if (array_key_exists($kunciUnik, $namaTerpakai)) {
                        $kodeSebelumnya = $namaTerpakai[$kunciUnik];
                        $validator->errors()->add(
                            "alternatif.{$idx}.nama",
                            "Nama alternatif {$kode} (\"{$nama}\") sama dengan {$kodeSebelumnya}. Setiap alternatif harus memiliki nama yang unik."
                        );
                    } else {
                        $namaTerpakai[$kunciUnik] = $kode;
                    }
                }
            }

            // Validasi kelengkapan dan nilai skala Saaty 1–9 pada segitiga atas matriks kriteria
            $jumlahKriteria = is_array($kriteria) ? count($kriteria) : 0;
            $jumlahAlternatif = is_array($alternatif) ? count($alternatif) : 0;

            if ($jumlahKriteria >= 2 && $jumlahKriteria <= 10) {
                $matriksKriteria = $this->input('matriks_kriteria', []);
                $matriksKriteria = is_array($matriksKriteria) ? $matriksKriteria : [];

                for ($i = 0; $i < $jumlahKriteria; $i++) {
                    for ($j = $i + 1; $j < $jumlahKriteria; $j++) {
                        $nilai = $matriksKriteria[$i][$j] ?? null;
                        $teksNilai = is_int($nilai) || is_string($nilai) ? trim((string) $nilai) : '';
                        $labelPasangan = 'C' . ($i + 1) . ' terhadap C' . ($j + 1);

                        if ($teksNilai === '') {
                            $validator->errors()->add(
                                "matriks_kriteria.{$i}.{$j}",
                                "Matriks Perbandingan Kriteria belum lengkap pada sel {$labelPasangan}."
                            );
                        } elseif (! in_array($teksNilai, $nilaiSah, true)) {
                            $validator->errors()->add(
                                "matriks_kriteria.{$i}.{$j}",
                                "Nilai pada Matriks Perbandingan Kriteria ({$labelPasangan}) harus berupa skala Saaty 1–9."
                            );
                        }
                    }
                }
            }

            // Validasi kelengkapan dan nilai skala Saaty 1–9 pada setiap matriks alternatif per kriteria
            if (
                $jumlahKriteria >= 2 && $jumlahKriteria <= 10
                && $jumlahAlternatif >= 2 && $jumlahAlternatif <= 6
            ) {
                $matriksAlternatif = $this->input('matriks_alternatif', []);
                $matriksAlternatif = is_array($matriksAlternatif) ? $matriksAlternatif : [];

                for ($k = 0; $k < $jumlahKriteria; $k++) {
                    $kodeKriteria = 'C' . ($k + 1);
                    $namaKriteria = $kriteria[$k]['nama'] ?? '';
                    $judulMatriks = $namaKriteria !== ''
                        ? "Matriks Perbandingan Alternatif — {$kodeKriteria} {$namaKriteria}"
                        : "Matriks Perbandingan Alternatif — {$kodeKriteria}";

                    for ($i = 0; $i < $jumlahAlternatif; $i++) {
                        for ($j = $i + 1; $j < $jumlahAlternatif; $j++) {
                            $nilai = $matriksAlternatif[$k][$i][$j] ?? null;
                            $teksNilai = is_int($nilai) || is_string($nilai) ? trim((string) $nilai) : '';
                            $labelPasangan = 'A' . ($i + 1) . ' terhadap A' . ($j + 1);

                            if ($teksNilai === '') {
                                $validator->errors()->add(
                                    "matriks_alternatif.{$k}.{$i}.{$j}",
                                    "{$judulMatriks} belum lengkap pada sel {$labelPasangan}."
                                );
                            } elseif (! in_array($teksNilai, $nilaiSah, true)) {
                                $validator->errors()->add(
                                    "matriks_alternatif.{$k}.{$i}.{$j}",
                                    "Nilai pada {$judulMatriks} ({$labelPasangan}) harus berupa skala Saaty 1–9."
                                );
                            }
                        }
                    }
                }
            }
        });
    }
}
