<?php

namespace App\Services;

use App\Models\Aturan;

class ForwardChainingService
{
    /**
     * Menjalankan proses inferensi Forward Chaining.
     *
     * Logika:
     * - Fakta awal = gejala yang dipilih customer
     * - Setiap aturan memiliki kondisi berupa kumpulan gejala (AND)
     * - Aturan HANYA terpenuhi jika SEMUA gejala kondisi ada dalam fakta
     * - Partial match (sebagian gejala cocok) TIDAK dihitung sebagai terpenuhi
     * - Jika tidak ada aturan yang terpenuhi → array kosong (tidak terdiagnosis)
     *
     * Contoh:
     *   Aturan R1: [G01, G02] → K01
     *   Customer pilih: [G01, G03]
     *   → G01 ada, G02 tidak ada → R1 TIDAK terpenuhi → K01 tidak muncul
     *   → Hasil: [] (kosong) → "Diagnosis Tidak Ditemukan"
     *
     * @param  array $gejalaIds  ID gejala yang dipilih customer
     * @return array             Array of Kerusakan yang terdiagnosis
     */
    public function diagnosa(array $gejalaIds): array
    {
        // Validasi: harus ada minimal 1 gejala
        if (empty($gejalaIds)) {
            return [];
        }

        // Ambil semua aturan beserta gejala kondisi dan data kerusakan
        $aturans = Aturan::with([
            'gejalas',
            'kerusakan.penyebabs',
            'kerusakan.solusIs',
        ])->get();

        // Fakta awal = gejala yang dipilih customer (konversi ke integer)
        $fakta = array_map('intval', $gejalaIds);

        // Hasil diagnosis — keindeksan by kerusakan_id agar tidak duplikat
        $hasilDiagnosis = [];

        // Aturan yang sudah diproses
        $aturanFired = [];

        // Iterasi Forward Chaining sampai tidak ada rule baru yang terpenuhi
        do {
            $newRuleFired = false;

            foreach ($aturans as $aturan) {

                // Skip aturan yang sudah diproses
                if (in_array($aturan->id, $aturanFired)) {
                    continue;
                }

                // Ambil semua ID gejala kondisi aturan ini
                $kondisiIds = $aturan->gejalas
                    ->pluck('id')
                    ->map(fn($id) => (int) $id)
                    ->toArray();

                // Skip aturan yang tidak punya kondisi gejala
                if (empty($kondisiIds)) {
                    continue;
                }

                // ============================================================
                // INTI FORWARD CHAINING — AND logic
                //
                // Aturan terpenuhi HANYA jika SEMUA gejala kondisi
                // ada dalam fakta yang dipilih customer.
                //
                // Partial match (hanya sebagian gejala cocok) = TIDAK terpenuhi.
                // ============================================================
                $gejalaMatch  = array_intersect($kondisiIds, $fakta);
                $semuaCocok   = count($gejalaMatch) === count($kondisiIds);

                if ($semuaCocok) {
                    $aturanFired[] = $aturan->id;
                    $kerusakanId   = $aturan->kerusakan_id;

                    // Tambahkan ke hasil jika kerusakan belum ada
                    if (!isset($hasilDiagnosis[$kerusakanId]) && $aturan->kerusakan) {
                        $hasilDiagnosis[$kerusakanId] = $aturan->kerusakan;
                        $newRuleFired = true;
                    }
                }
            }

        } while ($newRuleFired);

        // Kembalikan array kerusakan (tanpa key)
        return array_values($hasilDiagnosis);
    }
}
