<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'escape room booking denver cipherlane',
            'a' => 'Cipherlane books Denver escape slots daily. Call (303) 555-0191 or use the contact form.',
        ],
        [
            'q' => 'private buyout birthday party',
            'a' => 'Private buyouts lock a room for your group.',
        ],
        [
            'q' => 'corporate team build debrief',
            'a' => 'Corporate builds include facilitated post-game debriefs.',
        ],
        [
            'q' => 'room reset checklist ops',
            'a' => 'Reset checklists keep props and tech consistent.',
        ],
        [
            'q' => 'prop inventory spare locks',
            'a' => 'Prop inventory tracks batteries, locks, and spare pieces.',
        ],
        [
            'q' => 'franchise discovery multi location',
            'a' => 'Franchise discovery covers territory, buildouts, and training.',
        ],
        [
            'q' => 'aurora lakewood boulder front range',
            'a' => 'We serve Denver, Aurora, Lakewood, Boulder, and the Front Range.',
        ],
        [
            'q' => 'pricing packages booking',
            'a' => 'Ask about packages during booking; staff note scope on the party job.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for escape rooms / franchise operations about: {$prompt}",
            'description' => "Write a compelling service description for escape room experience: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a escape room franchise SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this escape room floor operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Cipherlane Escape Co. We run Denver escape rooms and franchise ops. Ask about booking - or call (303) 555-0191.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Cipherlane Escape Co. assistant for a Denver, CO escape room franchise. Be concise about bookings, rooms, corporate events, and franchise interest. Never spoil puzzle solutions.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Cipherlane Escape Co. assistant for a Denver, CO escape room franchise. Be concise about bookings, rooms, corporate events, and franchise interest. Never spoil puzzle solutions.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}