<?php

namespace App\Http\Controllers;

use App\Models\AiProvider;
use Illuminate\Http\Request;

class AiProviderController extends Controller
{
    // List all providers
    public function index()
    {
        $providers = AiProvider::latest()->get();

        return view('providers.index', compact('providers'));
    }

    // Show add form
    public function create()
    {
        return view('providers.create');
    }

    // Save new provider
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'api_url' => 'required|url',
            'api_key' => 'required|string',
            'model' => 'required|string|max:255',
            'response_path' => 'required|string',
        ]);

        AiProvider::create([
            'name' => $validated['name'],
            'api_url' => $validated['api_url'],
            'api_key' => $validated['api_key'],
            'model' => $validated['model'],
            'response_path' => $validated['response_path'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('providers.index')
            ->with('success', 'AI Provider added successfully!');
    }

    // Show edit form
    public function edit(AiProvider $provider)
    {
        return view('providers.edit', ['aiProvider' => $provider]);
    }

    // Update provider
    public function update(Request $request, AiProvider $provider)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'api_url' => 'required|url',
            'api_key' => 'required|string',
            'model' => 'required|string|max:255',
            'response_path' => 'required|string',
        ]);

        $provider->update([
            'name' => $request->name,
            'api_url' => $request->api_url,
            'api_key' => $request->api_key,
            'model' => $request->model,
            'response_path' => $request->response_path,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('providers.index')
            ->with('success', 'AI Provider updated successfully!');
    }

    // Delete provider
    public function destroy(AiProvider $provider)
    {
        $provider->delete();

        return redirect()->route('providers.index')
            ->with('success', 'AI Provider deleted successfully!');
    }

    // Toggle active/inactive
    public function toggle(AiProvider $provider)
    {
        $provider->update(['is_active' => ! $provider->is_active]);

        return redirect()->route('providers.index')
            ->with('success', 'Provider '.($provider->is_active ? 'disabled' : 'enabled').' successfully!');
    }
}
