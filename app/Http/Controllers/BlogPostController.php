<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index()
    {
        $providers = AiProvider::where('is_active', 1)->get();

        return view('blog.home', compact('providers'));
    }

    public function saved()
    {
        $posts = BlogPost::where('user_id', auth()->id())->latest()->get();

        return view('blog.saved', compact('posts'));
    }

    public function destroy($id)
    {
        BlogPost::where('user_id', auth()->id())->findOrFail($id)->delete();

        return redirect()->route('saved')->with('success', 'Post deleted!');
    }

    public function show($id)
    {
        $post = BlogPost::where('user_id', auth()->id())->findOrFail($id);
        $post->html_content = Str::markdown($post->content);

        return view('blog.show', compact('post'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'ai_provider' => 'required|exists:ai_providers,id',
            'tone' => 'required|in:professional,casual,creative',
        ]);

        $providers = AiProvider::where('is_active', 1)->get();
        $provider = AiProvider::findOrFail($request->ai_provider);

        $prompt = "Write a full blog post about: {$request->topic}.
               Tone: {$request->tone}.
               Include a title, introduction, main sections with headings, and a conclusion.
               Make it detailed and at least 500 words.";

        $result = $this->callProvider($provider, $prompt);

        if (! $result['success']) {
            return view('blog.home', [
                'error' => $result['message'],
                'provider' => $provider->name,
                'old_topic' => $request->topic,
                'old_provider' => $request->ai_provider,
                'old_tone' => $request->tone,
                'providers' => $providers,
            ]);
        }

        $post = BlogPost::create([
            'topic' => $request->topic,
            'ai_provider' => $provider->name,
            'tone' => $request->tone,
            'content' => $result['content'],
            'user_id' => auth()->id(),
        ]);

        return view('blog.home', compact('post', 'providers'));
    }

    private function cleanContent(string $content): string
    {
        // Remove <think>...</think> blocks (DeepSeek, Qwen reasoning models)
        $content = preg_replace('/<think>.*?<\/think>/s', '', $content);

        // Remove **Okay,...** style preamble paragraphs some models output
        $content = preg_replace('/^(Okay|Alright|Sure|Let me)[^.]*\..*?\n\n/s', '', $content);

        return trim($content);
    }

    private function callProvider(AiProvider $provider, string $prompt): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$provider->api_key,
                'Content-Type' => 'application/json',
            ])->post($provider->api_url, [
                'model' => $provider->model,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

            if ($response->json('error')) {
                return [
                    'success' => false,
                    'message' => $response->json('error.message') ?? 'Unknown error occurred.',
                ];
            }

            $content = data_get($response->json(), $provider->response_path);

            if (! $content) {
                return [
                    'success' => false,
                    'message' => 'Could not extract content from API response. Check the response path.',
                ];
            }
            $content = $this->cleanContent($content);
            return [
                'success' => true,
                'content' => $content,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
