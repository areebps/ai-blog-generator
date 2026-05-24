<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BlogPostController extends Controller
{
    public function index()
    {
        return view('blog.home');
    }

    public function saved()
    {
        $posts = BlogPost::latest()->get();

        return view('blog.saved', compact('posts'));
    }

    public function destroy($id)
    {
        BlogPost::findOrFail($id)->delete();

        return redirect()->route('saved')->with('success', 'Post deleted!');
    }

    public function show($id)
    {
        $post = BlogPost::findOrFail($id);

        return view('blog.show', compact('post'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'ai_provider' => 'required|in:gemini,groq,mistral',
            'tone' => 'required|in:professional,casual,creative',
        ]);

        $prompt = "Write a full blog post about: {$request->topic}.
                   Tone: {$request->tone}.
                   Include a title, introduction, main sections with headings, and a conclusion.
                   Make it detailed and at least 500 words.";

        $result = match ($request->ai_provider) {
            'gemini' => $this->callGemini($prompt),
            'groq' => $this->callGroq($prompt),
            'mistral' => $this->callMistral($prompt),
        };

        // If error returned don't save to DB
        if (! $result['success']) {
            return view('blog.home', [
                'error' => $result['message'],
                'provider' => $request->ai_provider,
                'old_topic' => $request->topic,
                'old_provider' => $request->ai_provider,
                'old_tone' => $request->tone,
            ]);
        }

        $post = BlogPost::create([
            'topic' => $request->topic,
            'ai_provider' => $request->ai_provider,
            'tone' => $request->tone,
            'content' => $result['content'],
        ]);

        return view('blog.home', compact('post'));
    }

    private function callGemini(string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key='.env('GEMINI_API_KEY'), [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
            ]);

            if ($response->json('error')) {
                return [
                    'success' => false,
                    'message' => $response->json('error.message'),
                ];
            }

            return [
                'success' => true,
                'content' => $response->json('candidates.0.content.parts.0.text'),
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    private function callGroq(string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.env('GROQ_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            if ($response->json('error')) {
                return [
                    'success' => false,
                    'message' => $response->json('error.message'),
                ];
            }

            return [
                'success' => true,
                'content' => $response->json('choices.0.message.content'),
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    private function callMistral(string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.env('MISTRAL_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.mistral.ai/v1/chat/completions', [
                'model' => 'mistral-small-latest',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            if ($response->json('error')) {
                return [
                    'success' => false,
                    'message' => $response->json('error.message'),
                ];
            }

            return [
                'success' => true,
                'content' => $response->json('choices.0.message.content'),
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
