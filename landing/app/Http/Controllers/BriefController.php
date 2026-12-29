<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBriefRequest;
use App\Services\BriefService;
use Illuminate\Http\JsonResponse;

class BriefController extends Controller
{
    public function __construct(
        private BriefService $briefs,
    ) {}

    /**
     * Принять бриф и сразу отправить ответы в Telegram.
     */
    public function store(StoreBriefRequest $request): JsonResponse
    {
        $this->briefs->create($request->validated());

        return response()->json([
            'message' => 'Бриф получен. Разберём ответы и свяжемся с вами.',
        ], 201);
    }
}
