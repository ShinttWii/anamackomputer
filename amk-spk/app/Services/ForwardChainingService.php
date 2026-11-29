<?php

namespace App\Services;

use App\Models\Aturan;
use App\Models\Kerusakan;

class ForwardChainingService
{
    /**
     * Menjalankan proses inferensi Forward Chaining
     *
     * @param array $gejalaIds  ID gejala yang dipilih customer
     * @return array  Array of Kerusakan yang terdiagnosis
     */
    public function diagnosa(array $gejalaIds): array
    {
        // Ambil semua aturan beserta gejala kondisi dan kerusakan
        $aturans = Aturan::with([
            'gejalas',
            'kerusakan.penyebabs',
            'kerusakan.solusIs',
        ])->get();

        // Fakta awal = gejala yang dipilih user
        $fakta = array_map('intval', $gejalaIds);

        // Hasil diagnosis (kerusakan yang ditemukan)
        $hasilDiagnosis = [];   // [kerusakan_id => Kerusakan]
        $aturanFired    = [];   // aturan yang sudah terpenuhi

        // Iterasi forward chaining sampai tidak ada rule baru yang terpenuhi
        do {
            $newRuleFired = false;

            foreach ($aturans as $aturan) {
                // Skip aturan yang sudah diproses
                if (in_array($aturan->id, $aturanFired)) {
                    continue;
                }

                // Ambil ID gejala kondisi aturan ini
                $kondisiIds = $aturan->gejalas->pluck('id')->map(fn($id) => (int)$id)->toArray();

                if (empty($kondisiIds)) {
                    continue;
                }

                // Cek apakah gejala yang dipilih memenuhi threshold aturan ini.
                // Threshold: minimal 1 gejala ATAU lebih dari 50% gejala kondisi cocok
                // — sehingga aturan dengan 1 gejala: harus cocok 1 (100%)
                //   aturan dengan 2 gejala: cukup cocok 1 (50%)
                //   aturan dengan 3 gejala: minimal cocok 2 (67%)
                $gejalaMatch  = array_intersect($kondisiIds, $fakta);
                $jumlahMatch  = count($gejalaMatch);
                $jumlahKondisi = count($kondisiIds);

                // Threshold: minimal 1 gejala cocok DAN
                // memenuhi minimal 50% dari total kondisi (dibulatkan ke bawah, min 1)
                $minCocok  = max(1, (int) ceil($jumlahKondisi * 0.5));
                $terpenuhi = $jumlahMatch >= $minCocok;

                if ($terpenuhi) {
                    $aturanFired[] = $aturan->id;
                    $kerusakanId   = $aturan->kerusakan_id;

                    // Tambahkan ke hasil jika belum ada
                    if (!isset($hasilDiagnosis[$kerusakanId])) {
                        $hasilDiagnosis[$kerusakanId] = $aturan->kerusakan;
                        $newRuleFired = true;
                    }
                }
            }
        } while ($newRuleFired);

        return array_values($hasilDiagnosis);
    }
}
