<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ReturnsJsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LeadCapture\GenesisInquiryRequest;
use App\Http\Requests\LeadCapture\LimitlessInquiryRequest;
use App\Http\Resources\CustomFieldResource;
use App\Models\CustomField;
use App\Models\GenesisInquiry;
use App\Models\LimitlessInquiry;
use Illuminate\Http\JsonResponse;

/**
 * @see \Tests\Feature\Api\LeadCaptureTest
 */
class LeadCaptureController extends Controller
{
    use ReturnsJsonResponse;

    public function genesisInquiryQuestions(): JsonResponse
    {
        $questions = CustomField::groupByCardNumber(CustomField::ofGenesisInquiry());

        $grouped = $questions->map(fn ($group) => CustomFieldResource::collection($group));

        return response()->json($grouped);
    }

    public function genesisInquiry(GenesisInquiryRequest $request): JsonResponse
    {
        $inquiry = new GenesisInquiry;
        $inquiry->data = $request->validated();
        $inquiry->save();

        return $this->responseJsonCreated();
    }

    public function limitlessInquiryQuestions(): JsonResponse
    {
        $questions = CustomField::groupByCardNumber(CustomField::ofLimitlessInquiry());

        $grouped = $questions->map(fn ($group) => CustomFieldResource::collection($group));

        return response()->json($grouped);
    }

    public function limitlessInquiry(LimitlessInquiryRequest $request): JsonResponse
    {
        $inquiry = new LimitlessInquiry;
        $inquiry->data = $request->validated();
        $inquiry->save();

        return $this->responseJsonCreated();
    }
}
