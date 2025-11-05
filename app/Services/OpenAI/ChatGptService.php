<?php

namespace App\Services\OpenAI;

use App\Models\Setting;
use OpenAI;
use OpenAI\Client;

class ChatGptService
{
    protected ?Client $client = null;

    protected ?array $agent = null;

    public function __construct(protected string $systemMessage = '')
    {
        $this->client = OpenAI::client($this->getApiKey());
    }

    public static function make(string $systemMessage = ''): static
    {
        return new static($systemMessage);
    }

    protected function getAgent(): array
    {
        if (filled($this->agent)) {
            return $this->agent;
        }

        $agents = Setting::get('gpt.agents')[0] ?? [];

        if (empty($agents)) {
            abort(500, 'No GPT agents found.');
        }

        $selectedAgentKey = array_rand($agents);

        return $this->agent = $agents[$selectedAgentKey];
    }

    protected function getApiKey(): string
    {
        return $this->getAgent()['api_key'];
    }

    protected function getModel(): string
    {
        return $this->getAgent()['model'];
    }

    public function create(string $prompt): string
    {
        $response = $this->client?->chat()->create([
            'model' => $this->getModel(),
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->systemMessage,
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'temperature' => 0,
        ]);

        return $response->choices[0]?->message?->content ?? '';
    }
}
