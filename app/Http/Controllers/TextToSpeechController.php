<?php

namespace App\Http\Controllers;

use App\Services\GeminiTTSService;
use Illuminate\Http\Request;
use Exception;

class TextToSpeechController extends Controller
{
    protected $geminiTTS;

    public function __construct(GeminiTTSService $geminiTTS)
    {
        $this->geminiTTS = $geminiTTS;
    }

    /**
     * Display the text-to-speech page.
     */
    public function index()
    {
        return view('text-to-speech');
    }

    /**
     * Process the text-to-speech generation using Google Cloud TTS API.
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:5000',
            'languages' => 'required|array|min:1',
            'languages.*' => 'string',
            'speed' => 'nullable|numeric|min:0.5|max:2',
            'voice_type' => 'nullable|in:male,female',
        ]);

        try {
            // Get user's API key
            $user = auth()->user();
            $apiSetting = $user->apiSetting;
            
            if (!$apiSetting || !$apiSetting->api_key) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please configure your Google Cloud TTS API key in settings first.',
                    'redirect' => route('api-settings.index'),
                ], 403);
            }

            $apiKey = $apiSetting->getDecryptedApiKey();
            
            // Generate speech for multiple languages using user's API key
            $audioFiles = $this->geminiTTS->generateMultipleLanguages(
                $validated['text'],
                $validated['languages'],
                $validated['voice_type'] ?? 'female',
                $validated['speed'] ?? 1.0,
                $apiKey
            );
            
            // Mark API key as used
            $apiSetting->markAsUsed();

            // Check if any generation failed
            $hasErrors = collect($audioFiles)->contains('success', false);
            
            if ($hasErrors) {
                $failedLanguages = collect($audioFiles)
                    ->filter(fn($file) => !$file['success'])
                    ->pluck('language')
                    ->toArray();
                
                \Log::warning('Some TTS generations failed', ['failed' => $failedLanguages]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Text-to-speech generation completed',
                'data' => [
                    'text' => $validated['text'],
                    'languages' => $validated['languages'],
                    'speed' => $validated['speed'] ?? 1.0,
                    'voice_type' => $validated['voice_type'] ?? 'female',
                    'audio_files' => $audioFiles,
                    'generated_at' => now()->toDateTimeString(),
                ]
            ]);

        } catch (Exception $e) {
            \Log::error('TTS Generation Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate speech: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download generated audio file.
     */
    public function download($filename)
    {
        $path = storage_path('app/public/audio/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'Audio file not found');
        }

        return response()->download($path);
    }
}

