<?php

namespace App\Models;

use App\Enums\DailyFrequencyEnum;
use App\Enums\FrequencyEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $data)
 * @method static latest()
 * @method static find(int $id)
 */
class ScreeningResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date_of_birth',
        'frequency',
        'daily_frequency',
        'cohort'
    ];

    protected $casts = [
        'frequency' => FrequencyEnum::class,
        'daily_frequency' => DailyFrequencyEnum::class,
    ];
}
