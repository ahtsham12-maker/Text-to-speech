# Google Cloud Text-to-Speech Setup

This application uses the official **Google Cloud Text-to-Speech API** library for PHP.

## 📦 Installed Package

```bash
composer require google/cloud-text-to-speech
```

Package: [`google/cloud-text-to-speech`](https://github.com/googleapis/google-cloud-php/tree/main/TextToSpeech)  
Version: `^2.5`

## 🔑 API Key Setup

Your Google Cloud API Key: `AIzaSyAm3PIx4lPNeowhIPQrYcwmTwtJQEh0QcI`

### Environment Configuration:

The API key is stored in your `.env` file:

```env
GOOGLE_CLOUD_API_KEY=AIzaSyAm3PIx4lPNeowhIPQrYcwmTwtJQEh0QcI
```

## 🎯 Features

### Supported Languages (20+)
- **English**: US, UK
- **Spanish**: Spain, Mexico
- **French**
- **German**
- **Italian**
- **Portuguese**: Brazil, Portugal
- **Russian**
- **Japanese**
- **Korean**
- **Chinese**: Simplified, Traditional
- **Arabic**
- **Hindi**
- **Dutch**
- **Polish**
- **Turkish**
- **Swedish**

### Voice Options
- ✅ **Male/Female** voices
- ✅ **Neural voices** (WaveNet, Neural2) for natural sound
- ✅ **Speed control** (0.5x - 2.0x)
- ✅ **Pitch adjustment**
- ✅ **Volume control**

## 🏗️ Architecture

### Service Layer
**File**: `app/Services/GeminiTTSService.php`

The service handles:
- Google Cloud TTS API communication
- Voice selection based on language and gender
- Audio file generation and storage
- Error handling and logging

### Controller
**File**: `app/Http/Controllers/TextToSpeechController.php`

Endpoints:
- `GET /text-to-speech` - Display form
- `POST /text-to-speech/generate` - Generate audio
- `GET /text-to-speech/download/{filename}` - Download audio

### Routes
**File**: `routes/web.php`

```php
Route::get('/text-to-speech', [TextToSpeechController::class, 'index']);
Route::post('/text-to-speech/generate', [TextToSpeechController::class, 'generate']);
Route::get('/text-to-speech/download/{filename}', [TextToSpeechController::class, 'download']);
```

## 📁 Storage

Audio files are stored in:
```
storage/app/public/audio/
```

Accessible via:
```
public/storage/audio/
```

Naming convention:
```
tts_{languageCode}_{timestamp}_{uniqueid}.mp3
```

## 🔧 How It Works

### 1. User Input
- Enter text (up to 5000 characters)
- Select multiple languages
- Choose voice type (male/female)
- Set speaking speed

### 2. Generation Process
```php
$client = new TextToSpeechClient([
    'credentials' => [
        'apiKey' => $apiKey,
    ]
]);

$input = new SynthesisInput();
$input->setText($text);

$voice = new VoiceSelectionParams();
$voice->setLanguageCode($languageCode);
$voice->setSsmlGender($gender);
$voice->setName($voiceName);

$audioConfig = new AudioConfig();
$audioConfig->setAudioEncoding(AudioEncoding::MP3);
$audioConfig->setSpeakingRate($speed);

$response = $client->synthesizeSpeech($input, $voice, $audioConfig);
$audioContent = $response->getAudioContent();
```

### 3. Storage & Response
- Audio saved to `storage/app/public/audio/`
- File URL returned to frontend
- Audio player displays in browser
- Download button provided

## 📚 API Documentation

- **Official Docs**: [Google Cloud Text-to-Speech](https://cloud.google.com/text-to-speech/docs)
- **PHP Library**: [googleapis/google-cloud-php-text-to-speech](https://github.com/googleapis/google-cloud-php-text-to-speech)
- **API Reference**: [PHP Client Reference](https://cloud.google.com/php/docs/reference/cloud-text-to-speech/latest)

## 🎨 Available Voices

The service automatically selects the best voice based on:
- Language code (e.g., `en-US`, `es-ES`)
- Voice type (male/female)
- Availability of Neural2/WaveNet voices

Example voice mappings:
- **en-US Female**: `en-US-Neural2-F`
- **en-US Male**: `en-US-Neural2-D`
- **es-ES Female**: `es-ES-Neural2-A`
- **fr-FR Female**: `fr-FR-Neural2-A`

## 🧪 Testing

1. Start servers:
   ```bash
   npm run dev
   php artisan serve
   ```

2. Visit: `http://localhost:8000/text-to-speech`

3. Enter text and generate speech

4. Listen to or download generated audio

## 💰 Pricing

- **Standard voices**: $4 per 1M characters
- **WaveNet voices**: $16 per 1M characters
- **Neural2 voices**: $16 per 1M characters
- **Free tier**: First 1M characters per month

Check your usage: [Google Cloud Console](https://console.cloud.google.com/)

## 🔐 Security Notes

**Important:**
- Never commit `.env` file to version control
- API key is in `.gitignore`
- Generated audio files are ignored in git

**Production Best Practices:**
- Use service account JSON instead of API keys
- Set up proper IAM roles
- Enable API restrictions in Google Cloud Console
- Rotate API keys regularly

## 🚨 Troubleshooting

### "No audio content received"
- Check API key validity
- Verify API is enabled in Google Cloud Console
- Check internet connectivity

### "Language not supported"
- Verify language code format (e.g., `en-US`, not `en`)
- Check available voices in Google Cloud Console

### Storage errors
- Ensure `storage/app/public/audio/` exists
- Run `php artisan storage:link`
- Check write permissions

## 📝 Next Steps

To enhance the application:

1. **Add SSML support** for advanced pronunciation
2. **Implement voice preview** before generation
3. **Add audio effects** (echo, reverb)
4. **Batch processing** for large texts
5. **History tracking** of generated files
6. **User authentication** for personalized settings

## 🔗 Useful Links

- [Google Cloud Console](https://console.cloud.google.com/)
- [Text-to-Speech Pricing](https://cloud.google.com/text-to-speech/pricing)
- [Voice List](https://cloud.google.com/text-to-speech/docs/voices)
- [SSML Tutorial](https://cloud.google.com/text-to-speech/docs/ssml)

