<?php

namespace App\DTO;

use App\Enums\DailyFrequencyEnum;
use App\Enums\FrequencyEnum;
use Carbon\CarbonImmutable;

final readonly class ScreeningResultData
{
    public function __construct(
        public string $name,
        public CarbonImmutable $dateOfBirth,
        public FrequencyEnum $frequency,
        public ?DailyFrequencyEnum $dailyFrequency,
        public ?string $cohort = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            dateOfBirth: CarbonImmutable::parse($data['date_of_birth']),
            frequency: $data['frequency'] instanceof FrequencyEnum
                ? $data['frequency']
                : FrequencyEnum::from((string) $data['frequency']),
            dailyFrequency: empty($data['dailyFrequency'])
                ? null
                : ($data['dailyFrequency'] instanceof DailyFrequencyEnum
                    ? $data['dailyFrequency']
                    : DailyFrequencyEnum::from((string) $data['dailyFrequency']))
        );
    }

    public function withCohort(string $cohort): self
    {
        return new self(
            name: $this->name,
            dateOfBirth: $this->dateOfBirth,
            frequency: $this->frequency,
            dailyFrequency: $this->dailyFrequency,
            cohort: $cohort,
        );
    }
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'date_of_birth' => $this->dateOfBirth->toDateString(),
            'frequency' => $this->frequency,
            'daily_frequency' => $this->dailyFrequency,
            'cohort' => $this->cohort,
        ];
    }
}
