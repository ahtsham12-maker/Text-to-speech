<?php

namespace App\Services;

use Google\Cloud\TextToSpeech\V1\AudioConfig;
use Google\Cloud\TextToSpeech\V1\AudioEncoding;
use Google\Cloud\TextToSpeech\V1\SynthesisInput;
use Google\Cloud\TextToSpeech\V1\SynthesizeSpeechRequest;
use Google\Cloud\TextToSpeech\V1\Client\TextToSpeechClient;
use Google\Cloud\TextToSpeech\V1\VoiceSelectionParams;
use Google\Cloud\TextToSpeech\V1\SsmlVoiceGender;
use Illuminate\Support\Facades\Storage;
use Exception;

class GeminiTTSService
{
    protected $apiKey;

    public function __construct()
    {
        // API key will be provided per request from user's settings
        $this->apiKey = null;
    }

    /**
     * Generate speech from text using Google Cloud Text-to-Speech API
     *
     * @param string $text
     * @param string $languageCode
     * @param string $voiceType
     * @param float $speed
     * @param string|null $apiKey User's API key
     * @return array
     */
    public function generateSpeech($text, $languageCode = 'en-US', $voiceType = 'female', $speed = 1.0, $apiKey = null)
    {
        try {
            // Use provided API key or fall back to config (for backwards compatibility)
            $useApiKey = $apiKey ?? config('services.google_cloud.api_key');
            
            if (!$useApiKey) {
                throw new Exception('No API key provided');
            }

            // Initialize the Text-to-Speech client with API key
            $client = new TextToSpeechClient([
                'apiKey' => $useApiKey
            ]);

            // Set the text input to be synthesized
            $input = (new SynthesisInput())
                ->setText($text);

            // Build the voice request
            $voice = new VoiceSelectionParams();
            $voice->setLanguageCode($languageCode);
            
            // Set voice gender
            if ($voiceType === 'male') {
                $voice->setSsmlGender(SsmlVoiceGender::MALE);
            } else {
                $voice->setSsmlGender(SsmlVoiceGender::FEMALE);
            }

            // Let Google Cloud auto-select the best available voice
            // based on language code and gender
            // This avoids compatibility issues with specific voice names

            // Select the type of audio file you want returned
            $audioConfig = new AudioConfig();
            $audioConfig->setAudioEncoding(AudioEncoding::MP3);
            $audioConfig->setSpeakingRate($speed);
            $audioConfig->setPitch(0.0);
            $audioConfig->setVolumeGainDb(0.0);

            // Create the synthesis request
            $request = (new SynthesizeSpeechRequest())
                ->setInput($input)
                ->setVoice($voice)
                ->setAudioConfig($audioConfig);

            // Perform the text-to-speech request
            $response = $client->synthesizeSpeech($request);

            // Get the audio content
            $audioContent = $response->getAudioContent();

            if (empty($audioContent)) {
                throw new Exception('No audio content received from Google Cloud TTS API');
            }

            // Generate unique filename
            $filename = 'tts_' . $languageCode . '_' . time() . '_' . uniqid() . '.mp3';
            $path = 'audio/' . $filename;

            // Store the audio file
            Storage::disk('public')->put($path, $audioContent);

            // Close the client
            $client->close();

            return [
                'success' => true,
                'filename' => $filename,
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
                'size' => strlen($audioContent),
            ];

        } catch (Exception $e) {
            \Log::error('Google Cloud TTS Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get voice name based on language code and voice type
     *
     * @param string $languageCode
     * @param string $voiceType
     * @return string
     */
    protected function getVoiceName($languageCode, $voiceType)
    {
        // Map of language codes to voice names
        // These are example voice names - adjust based on Gemini's available voices
        $voices = [
            'en-US' => [
                'male' => 'en-US-Neural2-D',
                'female' => 'en-US-Neural2-F',
            ],
            'en-GB' => [
                'male' => 'en-GB-Neural2-B',
                'female' => 'en-GB-Neural2-A',
            ],
            'es-ES' => [
                'male' => 'es-ES-Neural2-B',
                'female' => 'es-ES-Neural2-A',
            ],
            'es-MX' => [
                'male' => 'es-MX-Neural2-B',
                'female' => 'es-MX-Neural2-A',
            ],
            'fr-FR' => [
                'male' => 'fr-FR-Neural2-B',
                'female' => 'fr-FR-Neural2-A',
            ],
            'de-DE' => [
                'male' => 'de-DE-Neural2-B',
                'female' => 'de-DE-Neural2-A',
            ],
            'it-IT' => [
                'male' => 'it-IT-Neural2-C',
                'female' => 'it-IT-Neural2-A',
            ],
            'pt-BR' => [
                'male' => 'pt-BR-Neural2-B',
                'female' => 'pt-BR-Neural2-A',
            ],
            'pt-PT' => [
                'male' => 'pt-PT-Neural2-B',
                'female' => 'pt-PT-Neural2-A',
            ],
            'ru-RU' => [
                'male' => 'ru-RU-Standard-B',
                'female' => 'ru-RU-Standard-A',
            ],
            'ja-JP' => [
                'male' => 'ja-JP-Neural2-C',
                'female' => 'ja-JP-Neural2-A',
            ],
            'ko-KR' => [
                'male' => 'ko-KR-Neural2-C',
                'female' => 'ko-KR-Neural2-A',
            ],
            'zh-CN' => [
                'male' => 'cmn-CN-Standard-B',
                'female' => 'cmn-CN-Standard-A',
            ],
            'zh-TW' => [
                'male' => 'cmn-TW-Standard-B',
                'female' => 'cmn-TW-Standard-A',
            ],
            'ar-SA' => [
                'male' => 'ar-XA-Standard-B',
                'female' => 'ar-XA-Standard-A',
            ],
            'hi-IN' => [
                'male' => 'hi-IN-Neural2-B',
                'female' => 'hi-IN-Neural2-A',
            ],
            'nl-NL' => [
                'male' => 'nl-NL-Standard-B',
                'female' => 'nl-NL-Standard-A',
            ],
            'pl-PL' => [
                'male' => 'pl-PL-Standard-B',
                'female' => 'pl-PL-Standard-A',
            ],
            'tr-TR' => [
                'male' => 'tr-TR-Standard-B',
                'female' => 'tr-TR-Standard-A',
            ],
            'sv-SE' => [
                'male' => 'sv-SE-Standard-A',
                'female' => 'sv-SE-Standard-A',
            ],
        ];

        return $voices[$languageCode][$voiceType] ?? $voices['en-US']['female'];
    }

    /**
     * Generate speech for multiple languages
     *
     * @param string $text
     * @param array $languages
     * @param string $voiceType
     * @param float $speed
     * @param string|null $apiKey User's API key
     * @return array
     */
    public function generateMultipleLanguages($text, array $languages, $voiceType = 'female', $speed = 1.0, $apiKey = null)
    {
        $results = [];

        foreach ($languages as $languageCode) {
            $result = $this->generateSpeech($text, $languageCode, $voiceType, $speed, $apiKey);
            
            $results[] = [
                'language' => $languageCode,
                'success' => $result['success'],
                'filename' => $result['filename'] ?? null,
                'url' => $result['url'] ?? null,
                'size' => $result['size'] ?? 0,
                'error' => $result['error'] ?? null,
            ];
        }

        return $results;
    }
}

