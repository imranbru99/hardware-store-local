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
            'q' => 'des moines hardware store will call',
            'a' => 'Boltgrove stages contractor will-call with named job tickets. Call (515) 555-0172.',
        ],
        [
            'q' => 'tool rental day weekend des moines',
            'a' => 'Tool rentals include deposits, condition notes, and return windows.',
        ],
        [
            'q' => 'paint tint color match formula',
            'a' => 'Paint desks store formulas on your customer record for touch-ups.',
        ],
        [
            'q' => 'fastener match from sample',
            'a' => 'Bring a bolt or print — we match length, thread, and coating.',
        ],
        [
            'q' => 'ankeny west des moines hardware',
            'a' => 'We serve Des Moines, Ankeny, West Des Moines, and Polk County.',
        ],
        [
            'q' => 'special order plumbing electrical parts',
            'a' => 'Special orders log vendor ETAs and deposits before remodel day.',
        ],
        [
            'q' => 'key cutting boltgrove',
            'a' => 'Key cuts are available at the service desk during store hours.',
        ],
        [
            'q' => 'store hours boltgrove hardware',
            'a' => 'Mon–Fri 7am–7pm, Sat 8am–5pm, Sun 10am–3pm.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Boltgrove Hardware. We are a Des Moines local hardware store for fasteners, paint, rentals, and will-call. Ask about a ticket — or call (515) 555-0172.';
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
                        'content' => 'You are the Boltgrove Hardware assistant for a Des Moines, IA local hardware store. Be concise about fasteners, paint, rentals, and will-call. Never invent building-code approvals.',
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
                            ['text' => "You are the Boltgrove Hardware assistant for a Des Moines, IA local hardware store. Be concise about fasteners, paint, rentals, and will-call. Never invent building-code approvals.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
