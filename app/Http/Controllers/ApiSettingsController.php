<?php

namespace App\Http\Controllers;

use App\Models\UserApiSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiSettingsController extends Controller
{
    /**
     * Show the API settings page.
     */
    public function index()
    {
        $user = Auth::user();
        $apiSetting = $user->apiSetting;
        
        return view('api-settings.index', compact('apiSetting'));
    }

    /**
     * Store or update API settings.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'api_key' => 'required|string|min:30',
        ]);

        $user = Auth::user();

        // Create or update API setting
        $apiSetting = UserApiSetting::updateOrCreate(
            [
                'user_id' => $user->id,
                'provider' => 'google_cloud_tts',
            ],
            [
                'api_key' => $validated['api_key'],
                'is_active' => true,
            ]
        );

        return redirect()
            ->route('api-settings.index')
            ->with('success', 'API key saved successfully! You can now generate speech.');
    }

    /**
     * Test the API key.
     */
    public function test(Request $request)
    {
        $user = Auth::user();
        $apiSetting = $user->apiSetting;

        if (!$apiSetting) {
            return response()->json([
                'success' => false,
                'message' => 'No API key configured',
            ]);
        }

        // Test the API key by making a small request
        try {
            $service = app(\App\Services\GeminiTTSService::class);
            $result = $service->generateSpeech(
                'Test',
                'en-US',
                'female',
                1.0,
                $apiSetting->getDecryptedApiKey()
            );

            if ($result['success']) {
                // Delete test file
                \Storage::disk('public')->delete($result['path']);

                return response()->json([
                    'success' => true,
                    'message' => 'API key is valid and working!',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'API key test failed: ' . ($result['error'] ?? 'Unknown error'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error testing API key: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Delete API settings.
     */
    public function destroy()
    {
        $user = Auth::user();
        
        if ($apiSetting = $user->apiSetting) {
            $apiSetting->delete();
        }

        return redirect()
            ->route('api-settings.index')
            ->with('success', 'API key removed successfully.');
    }
}
