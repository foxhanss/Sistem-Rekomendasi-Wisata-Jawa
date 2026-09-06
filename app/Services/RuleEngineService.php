<?php

namespace App\Services;

use App\Models\Aturan;

class RuleEngineService
{
    /**
     * @param int[] $selectedGejalaIds
     * @param int[] $mustHaveGejalaIds  Gejala yang wajib ada di rule (mis. provinsi pilihan user)
     * @return array<int, array>
     */
    public function rekomendasi(
        array $selectedGejalaIds,
        string $mode = 'loose',
        bool $debug = false,
        array $mustHaveGejalaIds = []
    ): array {
        $selected = array_values(array_unique(array_map('intval', $selectedGejalaIds)));
        $selectedSet = array_flip($selected);

        $mustHave = array_values(array_unique(array_map('intval', $mustHaveGejalaIds)));
        $mustHaveSet = array_flip($mustHave);

        $aturanList = Aturan::query()
            ->with(['destinasi', 'grup.items']) // nested eager loading [web:2844]
            ->get();

        $hasil = [];

        foreach ($aturanList as $aturan) {
            $ruleOp = strtoupper($aturan->operator ?? 'AND');

            $grupList = $aturan->grup ?? collect();
            if ($grupList->isEmpty()) continue;

            // ================
            // 0) HARD LOCK: wajib punya gejala tertentu (mis. provinsi)
            // ================
            if (!empty($mustHave)) {
                $ruleHasAllMust = $this->ruleHasAllMustHave($grupList, $mustHaveSet);
                if (!$ruleHasAllMust) {
                    if ($debug) {
                        $hasil[] = [
                            'destinasi' => $aturan->destinasi,
                            'destinasi_id' => $aturan->destinasi_id,
                            'destinasi_nama' => $aturan->destinasi?->nama,
                            'aturan_id' => $aturan->id,
                            'operator_rule' => $ruleOp,
                            'faktor_kepastian' => (float) ($aturan->faktor_kepastian ?? 1.0),
                            'score' => 0,
                            'score_final' => 0,
                            'detail' => [
                                'note' => 'GAGAL: rule tidak mengandung semua mustHaveGejalaIds.',
                                'must_have_gejala_ids' => $mustHave,
                            ],
                        ];
                    }
                    continue;
                }
            }

            // ================
            // 1) Evaluasi grup
            // ================
            $groupPasses = [];          // boolean untuk syarat lulus rule (hanya grup yang "tersentuh")
            $groupDetails = [];

            $touchedCount = 0;          // jumlah grup yang tersentuh oleh jawaban user
            $matchCount = 0;            // jumlah grup tersentuh yang lolos
            $totalGroups = max($grupList->count(), 1);

            foreach ($grupList as $grup) {
                $groupOp = strtoupper($grup->operator ?? 'OR');

                $items = $grup->items ?? collect();
                $itemIds = $items->pluck('gejala_id')->map(fn($v) => (int) $v)->values()->all();

                // grup kosong
                if (count($itemIds) === 0) {
                    if ($mode === 'strict') {
                        $groupPasses[] = false;
                        $touchedCount++;
                        if ($debug) {
                            $groupDetails[] = [
                                'kategori_id' => $grup->kategori_id,
                                'operator' => $groupOp,
                                'item_gejala_ids' => [],
                                'touched' => true,
                                'passed' => false,
                                'note' => 'STRICT: grup kosong dianggap gagal.',
                            ];
                        }
                    } else {
                        // LOOSE: grup kosong dianggap tidak berkontribusi (touched=false)
                        if ($debug) {
                            $groupDetails[] = [
                                'kategori_id' => $grup->kategori_id,
                                'operator' => $groupOp,
                                'item_gejala_ids' => [],
                                'touched' => false,
                                'passed' => null,
                                'note' => 'LOOSE: grup kosong tidak berkontribusi.',
                            ];
                        }
                    }
                    continue;
                }

                // cek apakah grup tersentuh oleh jawaban user
                $touched = $this->hasAnySelected($itemIds, $selectedSet);

                if ($mode === 'strict') {
                    // strict: semua grup dihitung sebagai touched (karena harus dinilai)
                    $touched = true;
                }

                if (!$touched) {
                    // LOOSE: tidak tersentuh -> tidak mempengaruhi kelulusan rule,
                    // tapi tetap mempengaruhi skor (kontribusi 0).
                    if ($debug) {
                        $groupDetails[] = [
                            'kategori_id' => $grup->kategori_id,
                            'operator' => $groupOp,
                            'item_gejala_ids' => $itemIds,
                            'touched' => false,
                            'passed' => null,
                            'selected_match' => [],
                            'note' => 'LOOSE: grup tidak tersentuh, kontribusi skor = 0.',
                        ];
                    }
                    continue;
                }

                $touchedCount++;

                $pass = $this->evalGroup($groupOp, $itemIds, $selectedSet);
                $groupPasses[] = $pass;
                if ($pass) $matchCount++;

                if ($debug) {
                    $groupDetails[] = [
                        'kategori_id' => $grup->kategori_id,
                        'operator' => $groupOp,
                        'item_gejala_ids' => $itemIds,
                        'touched' => true,
                        'passed' => $pass,
                        'selected_match' => array_values(array_intersect($itemIds, $selected)),
                    ];
                }
            }

            // ================
            // 2) Rule pass/fail
            // ================
            // strict: semua grup harus terlibat (touchedCount == totalGroups) dan lulus sesuai operator
            if ($mode === 'strict') {
                if ($touchedCount !== $totalGroups) continue;
            }

            // kalau tidak ada grup yang tersentuh, rule tidak relevan
            if ($touchedCount === 0) continue;

            $passed = $this->combine($ruleOp, $groupPasses);
            if (!$passed) continue;

            // ================
            // 3) Skor yang lebih masuk akal
            // ================
            // Skor dinilai terhadap TOTAL grup (bukan hanya groupPasses),
            // jadi grup yang tidak tersentuh otomatis dianggap 0 kontribusi.
            $score = $matchCount / $totalGroups;

            // faktor kepastian benar-benar mempengaruhi hasil
            $fc = (float) ($aturan->faktor_kepastian ?? 1.0);
            $fc = max(0.0, min(1.0, $fc));
            $scoreFinal = $score * $fc;

            $hasil[] = [
                'destinasi' => $aturan->destinasi,
                'destinasi_id' => $aturan->destinasi_id,
                'destinasi_nama' => $aturan->destinasi?->nama,
                'aturan_id' => $aturan->id,
                'operator_rule' => $ruleOp,
                'faktor_kepastian' => $fc,
                'score' => $score,
                'score_final' => $scoreFinal,
                'detail' => $debug ? [
                    'total_groups' => $totalGroups,
                    'touched_groups' => $touchedCount,
                    'match_groups' => $matchCount,
                    'groups' => $groupDetails,
                    'must_have_gejala_ids' => $mustHave,
                ] : null,
            ];
        }

        usort(
            $hasil,
            fn($a, $b) => ($b['score_final'] <=> $a['score_final'])
                ?: ($b['score'] <=> $a['score'])
                ?: ($b['faktor_kepastian'] <=> $a['faktor_kepastian'])
        );

        return $hasil;
    }

    private function hasAnySelected(array $itemIds, array $selectedSet): bool
    {
        foreach ($itemIds as $id) {
            if (isset($selectedSet[(int) $id])) return true;
        }
        return false;
    }

    private function ruleHasAllMustHave($grupList, array $mustHaveSet): bool
    {
        // rule dianggap punya gejala X jika X muncul pada salah satu grup items
        $present = [];

        foreach ($grupList as $grup) {
            $items = $grup->items ?? collect();
            foreach ($items as $it) {
                $gid = (int) ($it->gejala_id ?? 0);
                if ($gid > 0) $present[$gid] = true;
            }
        }

        foreach ($mustHaveSet as $gid => $_) {
            if (!isset($present[(int) $gid])) return false;
        }

        return true;
    }

    private function evalGroup(string $op, array $itemIds, array $selectedSet): bool
    {
        if (count($itemIds) === 0) return false;

        if ($op === 'AND') {
            foreach ($itemIds as $id) if (!isset($selectedSet[(int) $id])) return false;
            return true;
        }

        foreach ($itemIds as $id) if (isset($selectedSet[(int) $id])) return true;
        return false;
    }

    private function combine(string $op, array $bools): bool
    {
        if (count($bools) === 0) return false;

        if ($op === 'OR') {
            foreach ($bools as $b) if ($b) return true;
            return false;
        }

        foreach ($bools as $b) if (!$b) return false;
        return true;
    }
}
