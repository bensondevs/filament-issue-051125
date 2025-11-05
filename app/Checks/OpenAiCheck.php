<?php

namespace App\Checks;

use App\Services\OpenAI\ChatGptService;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use Throwable;

class OpenAiCheck extends Check
{
    protected ?string $label = 'Open AI connection';

    public function run(): Result
    {
        $result = Result::make();

        if (app()->isLocal()) {
            return $result->warning()
                ->shortSummary('Skipping OpenAI check on local environment.');
        }

        try {
            $response = ChatGptService::make()->create('.');

            if (blank($response)) {
                return $result->failed('OpenAI responded with an empty message.');
            }

            return $result->ok()
                ->shortSummary('OpenAI is responsive.')
                ->meta(['reply' => $response]);
        } catch (Throwable $e) {
            return $result->failed("OpenAI check failed: {$e->getMessage()}");
        }
    }
}
