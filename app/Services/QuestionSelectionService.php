<?php

namespace App\Services;

use App\Models\Question;
use Illuminate\Support\Collection;

class QuestionSelectionService
{
    /**
     * Randomize question IDs based on difficulty proportions (adopted from Hospital-System).
     *
     * - mudah:  50% mudah, 30% normal, 20% sulit
     * - sulit:  50% sulit, 30% normal, 20% mudah
     * - normal: 50% normal, 30% sulit, 20% mudah
     *
     * @return Collection<int, int>
     */
    public function pickRandomQuestionIds(
        int $totalGoal,
        string $difficultyLevel = 'normal',
        ?int $subjectId = null,
    ): Collection {
        if ($difficultyLevel === 'mudah') {
            $countMudah = (int) round($totalGoal * 0.50);
            $countNormal = (int) round($totalGoal * 0.30);
            $countSulit = max(0, $totalGoal - $countMudah - $countNormal);
        } elseif ($difficultyLevel === 'sulit') {
            $countSulit = (int) round($totalGoal * 0.50);
            $countNormal = (int) round($totalGoal * 0.30);
            $countMudah = max(0, $totalGoal - $countSulit - $countNormal);
        } else {
            $countNormal = (int) round($totalGoal * 0.50);
            $countSulit = (int) round($totalGoal * 0.30);
            $countMudah = max(0, $totalGoal - $countNormal - $countSulit);
        }

        $baseQuery = function () use ($subjectId) {
            $query = Question::query();
            if ($subjectId) {
                $query->where('subject_id', $subjectId);
            }

            return $query;
        };

        $selectedMudah = $baseQuery()
            ->whereIn('difficulty', ['easy', 'mudah'])
            ->inRandomOrder()
            ->take($countMudah)
            ->pluck('id');

        $selectedNormal = $baseQuery()
            ->whereIn('difficulty', ['medium', 'normal'])
            ->inRandomOrder()
            ->take($countNormal)
            ->pluck('id');

        $selectedSulit = $baseQuery()
            ->whereIn('difficulty', ['hard', 'hots', 'sulit'])
            ->inRandomOrder()
            ->take($countSulit)
            ->pluck('id');

        /** @var Collection<int, int> $mergedIds */
        $mergedIds = $selectedMudah
            ->merge($selectedNormal)
            ->merge($selectedSulit)
            ->unique()
            ->values();

        if ($mergedIds->count() < $totalGoal) {
            $remainingNeeded = $totalGoal - $mergedIds->count();
            $fillIds = $baseQuery()
                ->whereNotIn('id', $mergedIds)
                ->inRandomOrder()
                ->take($remainingNeeded)
                ->pluck('id');

            $mergedIds = $mergedIds->merge($fillIds)->unique()->values();
        }

        return $mergedIds;
    }
}
