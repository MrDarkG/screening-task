<?php

namespace App\Repository;

use App\DTO\ScreeningResultData;
use App\Interfaces\ScreeningResultRepositoryInterface;
use App\Models\ScreeningResult;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

final class ScreeningRepository implements ScreeningResultRepositoryInterface
{
    public function create(ScreeningResultData $data): ScreeningResult
    {

        return ScreeningResult::create($data->toArray());
    }

    public function update(ScreeningResult $model, ScreeningResultData $data): ScreeningResult
    {
        $model->fill($data->toArray());
        $model->save();

        return $model;
    }

    public function delete(ScreeningResult $model): bool
    {
        return (bool) $model->delete();
    }

    public function find(int $id): ?ScreeningResult
    {
        return ScreeningResult::find($id);
    }

    public function get(): Collection
    {
        return ScreeningResult::latest()->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return ScreeningResult::query()->latest()->paginate($perPage);
    }
}
