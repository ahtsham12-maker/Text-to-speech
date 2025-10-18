@section('meta_title')
<title>Multi-Language Text to Speech Generator | VoiceFlow</title>
@endsection

@section('meta_description')
<meta name="description" content="Generate natural speech in English, Spanish, French, Japanese & 20+ languages. Male/female voices, adjustable speed. Download MP3 instantly.">
@endsection

@push('meta')
<meta name="keywords" content="multilingual text to speech, text to speech generator, convert text to audio, speech synthesis software, voice generator with languages, English text to speech, Spanish voice generator, French TTS online, Japanese text to speech, Chinese voice generator, Arabic TTS converter, multi language voice, polyglot TTS, language voice generator, international speech synthesis">
<meta property="og:title" content="Multi-Language Text to Speech Generator">
<meta property="og:description" content="Generate natural speech in 20+ languages with AI-powered voices.">
<meta property="og:url" content="{{ url('/text-to-speech') }}">
<link rel="canonical" href="{{ url('/text-to-speech') }}">
@endpush

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Text to Speech Converter') }}
        </h2>
    </x-slot>


<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (!auth()->user()->hasApiKey())
            <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-400 p-6 rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-yellow-800 dark:text-yellow-200 mb-2">⚠️ API Key Required</h3>
                        <p class="text-yellow-700 dark:text-yellow-300 mb-3">
                            You need to configure your Google Cloud Text-to-Speech API key before using this feature.
                        </p>
                        <a href="{{ route('api-settings.index') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded-lg transition-colors">
                            Configure API Key Now →
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
    <!-- Page Header -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Text to Speech Converter
        </h1>
        <p class="text-lg text-gray-600">
            Convert your text to natural-sounding speech in multiple languages
        </p>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-lg shadow-xl overflow-hidden">
        <div class="p-8">
            <form id="tts-form" method="POST" action="{{ route('text-to-speech.generate') }}">
                @csrf
                
                <!-- Text Input Section -->
                <div class="mb-6">
                    <label for="text-input" class="block text-sm font-semibold text-gray-700 mb-2">
                        Enter Your Text
                    </label>
                    <textarea 
                        id="text-input" 
                        name="text" 
                        rows="8" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none transition-all duration-200"
                        placeholder="Type or paste your text here..."
                        required
                    ></textarea>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-sm text-gray-500">
                            <span id="char-count">0</span> characters
                        </span>
                        <button 
                            type="button" 
                            id="clear-btn"
                            class="text-sm text-gray-500 hover:text-red-600 transition-colors"
                        >
                            Clear
                        </button>
                    </div>
                </div>

                <!-- Language Selection Section -->
                <div class="mb-8">
                    <label for="languages" class="block text-sm font-semibold text-gray-700 mb-2">
                        Select Languages
                    </label>
                    <select 
                        id="languages" 
                        name="languages[]" 
                        multiple 
                        class="w-full"
                        required
                    >
                        <option value="en-US">English (US)</option>
                        <option value="en-GB">English (UK)</option>
                        <option value="es-ES">Spanish (Spain)</option>
                        <option value="es-MX">Spanish (Mexico)</option>
                        <option value="fr-FR">French</option>
                        <option value="de-DE">German</option>
                        <option value="it-IT">Italian</option>
                        <option value="pt-BR">Portuguese (Brazil)</option>
                        <option value="pt-PT">Portuguese (Portugal)</option>
                        <option value="ru-RU">Russian</option>
                        <option value="ja-JP">Japanese</option>
                        <option value="ko-KR">Korean</option>
                        <option value="zh-CN">Chinese (Simplified)</option>
                        <option value="zh-TW">Chinese (Traditional)</option>
                        <option value="ar-SA">Arabic</option>
                        <option value="hi-IN">Hindi</option>
                        <option value="nl-NL">Dutch</option>
                        <option value="pl-PL">Polish</option>
                        <option value="tr-TR">Turkish</option>
                        <option value="sv-SE">Swedish</option>
                    </select>
                    <p class="mt-2 text-sm text-gray-500">
                        Click to search and select multiple languages
                    </p>
                </div>

                <!-- Voice Options Section -->
                <div class="mb-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Speed Control -->
                    <div>
                        <label for="speed" class="block text-sm font-semibold text-gray-700 mb-2">
                            Speech Speed
                        </label>
                        <select 
                            id="speed" 
                            name="speed" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                        >
                            <option value="0.5">0.5x - Very Slow</option>
                            <option value="0.75">0.75x - Slow</option>
                            <option value="1.0" selected>1.0x - Normal</option>
                            <option value="1.25">1.25x - Fast</option>
                            <option value="1.5">1.5x - Very Fast</option>
                        </select>
                    </div>

                    <!-- Voice Type -->
                    <div>
                        <label for="voice-type" class="block text-sm font-semibold text-gray-700 mb-2">
                            Voice Type
                        </label>
                        <select 
                            id="voice-type" 
                            name="voice_type" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                        >
                            <option value="female" selected>Female</option>
                            <option value="male">Male</option>
                        </select>
                    </div>
                </div>

                <!-- Generate Button -->
                <div class="flex justify-center">
                    <button 
                        type="submit" 
                        class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <span class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15.536a5 5 0 001.414 1.414m2.828-9.9a9 9 0 0112.728 0M12 18v.01"></path>
                            </svg>
                            <span>Generate Speech</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results-section" class="mt-8 hidden">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                    </svg>
                    Generated Audio Files
                </h2>
                <p class="text-indigo-100 text-sm mt-1">Your text has been converted to speech in multiple languages</p>
            </div>
            
            <div class="p-6">
                <div id="audio-list" class="space-y-4">
                    <!-- Audio items will be dynamically inserted here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Information Section -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-indigo-600 mb-3">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">20+ Languages</h3>
            <p class="text-sm text-gray-600">Support for multiple languages and accents</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-indigo-600 mb-3">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Fast Processing</h3>
            <p class="text-sm text-gray-600">Generate speech in seconds</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-indigo-600 mb-3">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Natural Voice</h3>
            <p class="text-sm text-gray-600">High-quality, natural-sounding voices</p>
        </div>
    </div>
    </div>
</div>
</x-app-layout>

{{-- JavaScript is now bundled in resources/js/text-to-speech.js via Vite --}}

