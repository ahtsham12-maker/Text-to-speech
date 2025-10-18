@section('meta_title')
<title>Google Cloud TTS API Setup Guide | VoiceFlow Settings</title>
@endsection

@section('meta_description')
<meta name="description" content="Easy setup guide for Google Cloud Text-to-Speech API. Step-by-step instructions, secure key storage, 1M free characters/month. Start in 2 minutes.">
@endsection

@push('meta')
<meta name="keywords" content="Google Cloud TTS setup, text to speech API key, TTS API configuration, Google TTS tutorial, voice API setup guide, text to speech API free, configure TTS API, Google Cloud voice setup, TTS API integration, speech API credentials, voice synthesis API, Google TTS free tier">
<meta property="og:title" content="Google Cloud TTS API Setup Guide">
<meta property="og:description" content="Step-by-step guide to configure Google Cloud Text-to-Speech API in 2 minutes.">
<link rel="canonical" href="{{ url('/api-settings') }}">
@endpush

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('API Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-200 border border-green-300 dark:border-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-200 border border-yellow-300 dark:border-yellow-700">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left Column: Instructions -->
                        <div>
                            <h3 class="text-2xl font-bold mb-4">🔑 Google Cloud Text-to-Speech Setup</h3>
                            
                            <div class="prose dark:prose-invert max-w-none">
                                <p class="text-gray-600 dark:text-gray-400 mb-6">
                                    To use the text-to-speech features, you need to configure your own Google Cloud TTS API key. Follow these simple steps:
                                </p>

                                <div class="space-y-6">
                                    <!-- Step 1 -->
                                    <div class="border-l-4 border-indigo-500 pl-4 py-2">
                                        <h4 class="font-bold text-lg mb-2">Step 1: Create Google Cloud Project</h4>
                                        <ol class="list-decimal list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                            <li>Visit <a href="https://console.cloud.google.com/" target="_blank" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Google Cloud Console</a></li>
                                            <li>Create a new project or select existing one</li>
                                            <li>Note your project name</li>
                                        </ol>
                                    </div>

                                    <!-- Step 2 -->
                                    <div class="border-l-4 border-indigo-500 pl-4 py-2">
                                        <h4 class="font-bold text-lg mb-2">Step 2: Enable Text-to-Speech API</h4>
                                        <ol class="list-decimal list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                            <li>Go to <strong>APIs & Services</strong> → <strong>Library</strong></li>
                                            <li>Search for <strong>"Cloud Text-to-Speech API"</strong></li>
                                            <li>Click <strong>ENABLE</strong></li>
                                            <li>Wait 2-3 minutes for activation</li>
                                        </ol>
                                        <a href="https://console.cloud.google.com/marketplace/product/google/texttospeech.googleapis.com" target="_blank" class="inline-block mt-2 px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                            Enable API Now →
                                        </a>
                                    </div>

                                    <!-- Step 3 -->
                                    <div class="border-l-4 border-indigo-500 pl-4 py-2">
                                        <h4 class="font-bold text-lg mb-2">Step 3: Set Up Billing (Required)</h4>
                                        <ol class="list-decimal list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                            <li>Go to <strong>Billing</strong> section</li>
                                            <li>Link a billing account to your project</li>
                                            <li><strong>Free tier:</strong> 1M characters/month FREE!</li>
                                        </ol>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-500">
                                            💡 Don't worry: You won't be charged unless you exceed 1 million characters per month
                                        </p>
                                    </div>

                                    <!-- Step 4 -->
                                    <div class="border-l-4 border-indigo-500 pl-4 py-2">
                                        <h4 class="font-bold text-lg mb-2">Step 4: Create API Key</h4>
                                        <ol class="list-decimal list-inside space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                            <li>Go to <strong>APIs & Services</strong> → <strong>Credentials</strong></li>
                                            <li>Click <strong>+ CREATE CREDENTIALS</strong></li>
                                            <li>Select <strong>API Key</strong></li>
                                            <li>Copy the generated API key</li>
                                            <li>Paste it in the form →</li>
                                        </ol>
                                        <a href="https://console.cloud.google.com/apis/credentials" target="_blank" class="inline-block mt-2 px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                            Create API Key →
                                        </a>
                                    </div>

                                    <!-- Pricing Info -->
                                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                                        <h5 class="font-bold mb-2">💰 Pricing Info</h5>
                                        <ul class="text-sm space-y-1 text-gray-600 dark:text-gray-400">
                                            <li>✅ <strong>Free tier:</strong> 1 million characters/month</li>
                                            <li>📊 <strong>Standard voices:</strong> $4 per 1M characters after free tier</li>
                                            <li>🎙️ <strong>Neural voices:</strong> $16 per 1M characters after free tier</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Form -->
                        <div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 sticky top-6">
                                <h3 class="text-xl font-bold mb-4">Configure Your API Key</h3>

                                @if($apiSetting && $apiSetting->api_key)
                                    <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-300 dark:border-green-700 rounded-lg">
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 text-green-600 dark:text-green-400 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <div>
                                                <p class="font-semibold text-green-800 dark:text-green-200">API Key Configured!</p>
                                                <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                                                    Last used: {{ $apiSetting->last_used_at ? $apiSetting->last_used_at->diffForHumans() : 'Never' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('api-settings.store') }}" id="api-form">
                                    @csrf

                                    <div class="mb-4">
                                        <label for="api_key" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Google Cloud API Key
                                        </label>
                                        <input 
                                            type="password" 
                                            name="api_key" 
                                            id="api_key" 
                                            placeholder="AIzaSy..." 
                                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent dark:bg-gray-600 dark:text-white"
                                            required
                                        >
                                        @error('api_key')
                                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <button 
                                            type="button"
                                            onclick="toggleApiKeyVisibility()"
                                            class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">
                                            <span id="toggle-text">Show API Key</span>
                                        </button>
                                    </div>

                                    <div class="flex gap-3">
                                        <button 
                                            type="submit" 
                                            class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-colors">
                                            Save API Key
                                        </button>

                                        @if($apiSetting && $apiSetting->api_key)
                                            <button 
                                                type="button"
                                                onclick="testApiKey()"
                                                id="test-btn"
                                                class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors">
                                                Test
                                            </button>
                                        @endif
                                    </div>
                                </form>

                                @if($apiSetting && $apiSetting->api_key)
                                    <form method="POST" action="{{ route('api-settings.destroy') }}" class="mt-4" onsubmit="return confirm('Are you sure you want to remove your API key?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-colors">
                                            Remove API Key
                                        </button>
                                    </form>
                                @endif

                                <div id="test-result" class="mt-4 hidden"></div>

                                <div class="mt-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-300 dark:border-yellow-700 rounded-lg">
                                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                        <strong>🔒 Security:</strong> Your API key is encrypted and stored securely. It's never shared or exposed.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleApiKeyVisibility() {
            const input = document.getElementById('api_key');
            const toggleText = document.getElementById('toggle-text');
            
            if (input.type === 'password') {
                input.type = 'text';
                toggleText.textContent = 'Hide API Key';
            } else {
                input.type = 'password';
                toggleText.textContent = 'Show API Key';
            }
        }

        function testApiKey() {
            const btn = document.getElementById('test-btn');
            const resultDiv = document.getElementById('test-result');
            
            btn.disabled = true;
            btn.textContent = 'Testing...';
            
            fetch('{{ route("api-settings.test") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                resultDiv.classList.remove('hidden');
                
                if (data.success) {
                    resultDiv.className = 'mt-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-300 dark:border-green-700 rounded-lg';
                    resultDiv.innerHTML = `
                        <p class="text-sm text-green-800 dark:text-green-200">
                            <strong>✅ Success!</strong> ${data.message}
                        </p>
                    `;
                } else {
                    resultDiv.className = 'mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-300 dark:border-red-700 rounded-lg';
                    resultDiv.innerHTML = `
                        <p class="text-sm text-red-800 dark:text-red-200">
                            <strong>❌ Error!</strong> ${data.message}
                        </p>
                    `;
                }
            })
            .catch(error => {
                resultDiv.classList.remove('hidden');
                resultDiv.className = 'mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-300 dark:border-red-700 rounded-lg';
                resultDiv.innerHTML = `
                    <p class="text-sm text-red-800 dark:text-red-200">
                        <strong>❌ Error!</strong> ${error.message}
                    </p>
                `;
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Test';
            });
        }
    </script>
    @endpush
</x-app-layout>

