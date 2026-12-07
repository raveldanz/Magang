<?php

namespace App\Settings\Impact;

use App\Models\Placement;
use App\Models\User;

/**
 * Ringkasan dampak saat sakelar `alur.dpl_menilai` diubah (dipakai halaman tinjau simpan).
 */
final class DplImpact
{
    /**
     * @return list<string>
     */
    public function summarize(bool $newValue): array
    {
        if ($newValue) {
            return ['Kebijakan penilaian tiap kampus berlaku kembali untuk nilai yang belum final.'];
        }

        $advisors = User::query()
            ->whereIn('role', ['dosen', 'academic_advisor'])
            ->where(fn ($q) => $q->whereNull('status')->orWhere('status', 'active'))
            ->count();

        $waiting = Placement::query()
            ->whereHas('application', fn ($q) => $q->whereIn('status', ['active', 'completed'])
                ->whereHas('user.universityRelation', fn ($u) => $u->where('evaluation_scheme', '!=', 'mentor_only')
                    ->where('weight_lecturer', '>', 0)))
            ->whereDoesntHave('evaluation', fn ($q) => $q->where('final_score', '>', 0)
                ->orWhere('nilai_dosen', '>', 0)
                ->orWhere('nilai_akademik', '>', 0)
                ->orWhere('score_mastery', '>', 0))
            ->count();

        return [
            "{$advisors} akun Pembimbing Kampus/Sekolah tidak lagi bisa memasukkan nilai; akunnya tidak dihapus.",
            "{$waiting} peserta yang menunggu nilai Pembimbing Kampus/Sekolah dinilai Mentor Lapangan saja, nilai akhir mengikuti nilai Mentor Lapangan.",
            'Nilai yang sudah final tidak dihitung ulang.',
        ];
    }
}
