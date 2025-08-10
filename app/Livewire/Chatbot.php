<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class Chatbot extends Component
{
    public $prompt;
    public $history = [];

    public function submit()
    {
        $this->validate(['prompt' => 'required|string|max:500']);

        // Save user message before clearing prompt
        $userMessage = $this->prompt;
        $this->prompt = '';

        // Add the message immediately with a placeholder for AI
        $this->history[] = [
            'q' => $userMessage,
            'a' => 'Gemini is thinking...'
        ];

        // Get the index of the placeholder we just added
        $lastIndex = array_key_last($this->history);

        // Call Gemini
        $response = Http::withHeaders([
            'Content-Type'   => 'application/json',
            'X-goog-api-key' => env('GEMINI_API_KEY'),
        ])->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent',
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $userMessage]
                        ]
                    ]
                ]
            ]
        );

        // Replace placeholder with actual reply
        if ($response->successful()) {
            $this->history[$lastIndex]['a'] =
                $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';
        } else {
            $this->history[$lastIndex]['a'] = "Gemini cannot process your request";
        }
    }

    public function render()
    {
        return view('livewire.chatbot');
    }
}
