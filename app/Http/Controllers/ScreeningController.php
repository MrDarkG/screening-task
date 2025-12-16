<?php

namespace App\Http\Controllers;

use App\Enums\DailyFrequencyEnum;
use App\Enums\FrequencyEnum;
use App\Http\Requests\ScreeningRequest;
use App\Services\ScreeningResultService;

class ScreeningController extends Controller
{
    public function __construct(
        protected ScreeningResultService $service
    )
    {
    }

    public function index()
    {
        $frequency = FrequencyEnum::cases();
        $dailyFrequencies = DailyFrequencyEnum::cases();
        return view('form', [
            'frequency' => $frequency,
            'dailyFrequencies' => $dailyFrequencies
        ]);
    }

    public function store(ScreeningRequest $request)
    {
        $screeningResult = $this->service->create(
            $request->toDto()
        );
        return view("result",[
            'screeningResult' => $screeningResult
        ]);
    }
}
