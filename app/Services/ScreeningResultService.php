<?php

namespace App\Services;

use App\DTO\ScreeningResultData;
use App\Enums\FrequencyEnum;
use App\Interfaces\ScreeningResultRepositoryInterface;
use App\Models\ScreeningResult;

final readonly class ScreeningResultService
{
    public function __construct(
        private ScreeningResultRepositoryInterface $repository
    ) {}

    public function create(ScreeningResultData $dto): array
    {
        $cohort = $this->determineCohort($dto);

        if ($cohort === null) {
            return [
                'eligible' => false,
                'message'  => "Candidate {$dto->name} is not eligible.",
                'data'     => null,
            ];
        }

        $model = $this->repository->create(
            $dto->withCohort($cohort)
        );

        $label = $cohort === 'A' ? 'Participant' : 'Candidate';

        return [
            'eligible' => true,
            'message'  => "{$label} {$dto->name} is assigned to Cohort {$cohort}",
            'data'     => $model,
        ];
    }

    private function determineCohort(ScreeningResultData $dto): ?string
    {
        return match ($dto->frequency) {
            FrequencyEnum::Daily => 'B',
            FrequencyEnum::Weekly,
            FrequencyEnum::Monthly => 'A',
            default => null,
        };
    }
}
