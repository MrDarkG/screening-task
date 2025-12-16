<?php

namespace App\Interfaces;

use App\DTO\ScreeningResultData;
use App\Models\ScreeningResult;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
interface ScreeningResultRepositoryInterface
{
    public function create(ScreeningResultData $data): ScreeningResult;

    public function update(ScreeningResult $model, ScreeningResultData $data): ScreeningResult;

    public function delete(ScreeningResult $model): bool;

    public function find(int $id): ?ScreeningResult;

    public function get(): Collection;

    public function paginate(int $perPage = 15): LengthAwarePaginator;
}