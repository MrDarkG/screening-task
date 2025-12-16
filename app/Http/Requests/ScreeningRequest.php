<?php

namespace App\Http\Requests;

use App\DTO\ScreeningResultData;
use App\Enums\DailyFrequencyEnum;
use App\Enums\FrequencyEnum;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ScreeningRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return True;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ["required", "string"],
            'date_of_birth' => ["required","date", 'before_or_equal:' . Carbon::now()->subYears(18)->toDateString()],
            'frequency' => ['required', new Enum(FrequencyEnum::class)],
            'dailyFrequency' => ['required_if:frequency,Daily', new Enum(DailyFrequencyEnum::class), 'nullable']
        ];
    }

    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'You must be at least 18 years old.',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.date' => 'Please enter a valid date.',
        ];
    }

    public function toDto(): ScreeningResultData
    {
        return ScreeningResultData::fromArray($this->validated());
    }
}
