<?php

namespace App\Http\Controllers\Api;

use App\Actions\LeadCapture\Contracts\SavesAssessmentAnswers;
use App\Data\AssessmentQuiz\AssessmentResponse;
use App\Http\Controllers\Api\Concerns\ReturnsJsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssessmentQuiz\QuestionRequest;
use App\Http\Requests\AssessmentQuiz\SubmitRequest;
use App\Http\Resources\AssessmentQuestionResource;
use App\Jobs\AssessmentQuiz\PromptFreeGptAssessment;
use App\Jobs\AssessmentQuiz\RecordLeadCaptureIntoSpreadsheet;
use App\Models\AssessmentQuestion;
use App\Models\LeadCapture;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class AssessmentQuizController extends Controller
{
    use ReturnsJsonResponse;

    public function questions(
        QuestionRequest $request,
    ): JsonResponse {
        Gate::allowIf($request->isComingFromOfficialSites());

        $questions = AssessmentQuestion::query()
            ->with('options')
            ->get();

        return $this->responseJsonOk(
            AssessmentQuestionResource::collection($questions),
        );
    }

    public function submit(
        SubmitRequest $request,
        SavesAssessmentAnswers $savesAssessmentAnswers,
    ): JsonResponse {
        $answers = $request->assessmentAnswers();

        $response = AssessmentResponse::make($answers);
        $leadCapture = $response->generateLeadCapture();
        $leadCapture->locale = $locale = $request->getInputLocale();

        $validator = Validator::make(
            ['email' => $leadCapture->email],
            ['email' => ['required', 'email:rfc,dns']]
        );

        if ($validator->fails()) {
            return $this->responseJsonUnprocessableEntity([
                'message' => 'Invalid email address.',
            ]);
        }

        $leadCapture->save();

        RecordLeadCaptureIntoSpreadsheet::dispatch($leadCapture);

        $savesAssessmentAnswers(
            leadCapture: $leadCapture,
            assessmentAnswers: $response->getAnswers(),
        );

        PromptFreeGptAssessment::dispatch(
            leadCapture: $leadCapture,
            locale: $locale,
        );

        return $this->responseJsonCreated();
    }

    public function reviews(): JsonResponse
    {
        $reviews = LeadCapture::query()
            ->where('show_review', true)
            ->select([
                'name',
                'role_in_business',
                'industry',
                'business_size',
                'business_operational_challenges',
                'review',
            ])
            ->get();

        return $this->responseJsonOk($reviews->all());
    }

    public function freeReport(LeadCapture $leadCapture): JsonResponse
    {
        if (blank($leadCapture->viewed_free_assessment_results_at)) {
            $leadCapture->update(['viewed_free_assessment_results_at' => now()]);
        }

        return response()->json($leadCapture->free_assessment_results);
    }
}
