<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO Meta Tags -->
    <title>Free Text to Speech Converter - 20+ Languages | VoiceFlow</title>
    <meta name="description" content="Convert text to natural speech in 20+ languages FREE. High-quality AI voices, instant MP3 download. Perfect for creators, educators & developers.">
    <meta name="keywords" content="free text to speech, text to speech converter, TTS generator, voice generator online, text to audio converter, multilingual text to speech, natural voice generator, AI voice generator free, speech synthesis online, text to MP3 converter, online voice generator, text reader online, voice over generator, free TTS software, Google text to speech">
    
    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Free Text to Speech Converter - 20+ Languages">
    <meta property="og:description" content="Convert text to natural speech in 20+ languages FREE. High-quality AI voices, instant MP3 download.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url('/') }}">
    <meta name="twitter:title" content="Free Text to Speech Converter - 20+ Languages">
    <meta name="twitter:description" content="Convert text to natural speech in 20+ languages FREE. High-quality AI voices, instant MP3 download.">
    <meta name="twitter:image" content="{{ asset('images/twitter-card.jpg') }}">
    
    <!-- Additional SEO -->
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="author" content="VoiceFlow">
    <link rel="canonical" href="{{ url('/') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white dark:bg-gray-900 antialiased">
    
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50 backdrop-blur-lg bg-opacity-90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15.536a5 5 0 001.414 1.414m2.828-9.9a9 9 0 0112.728 0M12 18v.01"></path>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                            VoiceFlow
                        </span>
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Features</a>
                    <a href="#how-it-works" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">How It Works</a>
                    <a href="#pricing" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Pricing</a>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 transition-colors">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-lg shadow-indigo-500/50 transition-all transform hover:scale-105">
                            Get Started Free
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button type="button" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600" onclick="toggleMobileMenu()">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-900 dark:to-indigo-950 pt-20 pb-32">
        <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 bg-indigo-100 dark:bg-indigo-900/50 rounded-full text-indigo-800 dark:text-indigo-200 text-sm font-medium mb-8">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    #1 Free Text-to-Speech Platform
                </div>

                <!-- Headline -->
                <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 dark:text-white mb-6 leading-tight">
                    Convert Text to
                    <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                        Natural Speech
                    </span>
                </h1>

                <!-- Subheadline -->
                <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-8 max-w-3xl mx-auto">
                    Generate high-quality audio from text in <strong>20+ languages</strong> with natural-sounding voices. Perfect for content creators, educators, and developers.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-lg font-bold rounded-xl shadow-2xl shadow-indigo-500/50 transition-all transform hover:scale-105 hover:shadow-indigo-600/60">
                        Start Free Now →
                    </a>
                    <a href="#how-it-works" class="px-8 py-4 bg-white dark:bg-gray-800 text-gray-900 dark:text-white border-2 border-gray-300 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-500 text-lg font-semibold rounded-xl transition-all">
                        See How It Works
                    </a>
                </div>

                <!-- Social Proof -->
                <div class="flex flex-wrap justify-center items-center gap-8 text-gray-600 dark:text-gray-400">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">100% Free to Start</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">No Credit Card Required</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">Instant Setup</span>
                    </div>
                </div>
            </div>

            <!-- Ad Space - Top of Page -->
            <div class="mt-12 flex justify-center">
                <div class="bg-gray-100 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-lg p-8 text-center">
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Advertisement Space - 728x90</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Powerful Features for Everyone
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Everything you need to convert text into natural-sounding speech
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-950 dark:to-indigo-900 p-8 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-indigo-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">20+ Languages</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Support for major world languages including English, Spanish, French, German, Japanese, Chinese, Arabic, and more.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-950 dark:to-purple-900 p-8 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Natural Voices</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Powered by Google's advanced neural networks for lifelike, natural-sounding speech with proper intonation.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-pink-50 to-pink-100 dark:from-pink-950 dark:to-pink-900 p-8 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-pink-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Lightning Fast</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Generate speech in seconds, not minutes. Download MP3 files instantly and use them anywhere.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-950 dark:to-green-900 p-8 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-green-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Secure & Private</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Your API keys are encrypted and stored securely. We never access your credentials or share your data.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-950 dark:to-blue-900 p-8 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Customizable</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Control speech speed, choose male or female voices, and generate multiple languages at once.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-950 dark:to-yellow-900 p-8 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-yellow-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Easy Download</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Download your audio files as MP3 format. Compatible with all devices and platforms.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Ad Space - Middle -->
    <div class="bg-gray-50 dark:bg-gray-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-lg p-8 text-center">
                <p class="text-gray-500 dark:text-gray-400 text-sm">Advertisement Space - 970x90 or 728x90</p>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    How It Works
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">
                    Get started in just 3 simple steps
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Step 1 -->
                <div class="relative">
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-shadow h-full">
                        <div class="absolute -top-6 left-8">
                            <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-full flex items-center justify-center text-2xl font-bold shadow-lg">
                                1
                            </div>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Create Free Account</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Sign up with just your email. No credit card required. Takes less than 30 seconds.
                            </p>
                            <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Quick registration</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Secure login</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Instant access</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-shadow h-full">
                        <div class="absolute -top-6 left-8">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full flex items-center justify-center text-2xl font-bold shadow-lg">
                                2
                            </div>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Get Google Cloud Key</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Follow our step-by-step wizard to get your free Google Cloud Text-to-Speech API key.
                            </p>
                            <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Detailed instructions</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Direct console links</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>2-minute setup</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative">
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-shadow h-full">
                        <div class="absolute -top-6 left-8">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-full flex items-center justify-center text-2xl font-bold shadow-lg">
                                3
                            </div>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Generate Speech</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Type or paste your text, select languages, and generate high-quality audio instantly.
                            </p>
                            <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Multiple languages</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Download MP3</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span>Unlimited usage</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA in How It Works -->
            <div class="text-center mt-12">
                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-lg font-bold rounded-xl shadow-xl transition-all transform hover:scale-105">
                    Get Started Free - No Credit Card Required
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Languages Section -->
    <section class="py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Speak Every Language
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">
                    Generate natural speech in over 20 languages
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇺🇸</div>
                    <div class="font-semibold text-gray-900 dark:text-white">English</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">US & UK</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇪🇸</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Spanish</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">ES & MX</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇫🇷</div>
                    <div class="font-semibold text-gray-900 dark:text-white">French</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">France</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇩🇪</div>
                    <div class="font-semibold text-gray-900 dark:text-white">German</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Germany</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇮🇹</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Italian</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Italy</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇧🇷</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Portuguese</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">BR & PT</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇯🇵</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Japanese</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Japan</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇰🇷</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Korean</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Korea</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇨🇳</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Chinese</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">CN & TW</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇷🇺</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Russian</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Russia</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇸🇦</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Arabic</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Saudi</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇮🇳</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Hindi</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">India</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇳🇱</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Dutch</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Netherlands</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇵🇱</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Polish</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Poland</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg text-center hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
                    <div class="text-2xl mb-2">🇹🇷</div>
                    <div class="font-semibold text-gray-900 dark:text-white">Turkish</div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Turkey</div>
                </div>
            </div>

            <p class="text-center mt-8 text-gray-600 dark:text-gray-400">
                + Swedish, and more languages coming soon!
            </p>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Simple, Transparent Pricing
                </h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">
                    Start free with Google Cloud's generous free tier
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Free Tier -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-xl border-2 border-gray-200 dark:border-gray-700">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Free Tier</h3>
                        <div class="text-5xl font-extrabold text-indigo-600 mb-2">$0</div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Per month</p>
                        <ul class="space-y-3 text-left mb-8">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300"><strong>1M characters</strong> free</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300">All languages</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300">Standard voices</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300">MP3 download</span>
                            </li>
                        </ul>
                        <p class="text-sm text-gray-500 dark:text-gray-400 italic">
                            Perfect for individuals & small projects
                        </p>
                    </div>
                </div>

                <!-- Standard -->
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl p-8 shadow-2xl transform scale-105 relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-yellow-400 text-gray-900 px-4 py-1 rounded-full text-sm font-bold">MOST POPULAR</span>
                    </div>
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-white mb-2">Standard</h3>
                        <div class="text-5xl font-extrabold text-white mb-2">$4</div>
                        <p class="text-indigo-100 mb-6">Per 1M characters</p>
                        <ul class="space-y-3 text-left mb-8">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-300 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-white"><strong>Everything in Free</strong></span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-300 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-white">After free tier</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-300 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-white">Pay as you go</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-300 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-white">No commitment</span>
                            </li>
                        </ul>
                        <p class="text-sm text-indigo-100 italic">
                            Best for growing businesses
                        </p>
                    </div>
                </div>

                <!-- Premium -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-xl border-2 border-gray-200 dark:border-gray-700">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Premium</h3>
                        <div class="text-5xl font-extrabold text-purple-600 mb-2">$16</div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Per 1M characters</p>
                        <ul class="space-y-3 text-left mb-8">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300"><strong>Neural voices</strong></span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300">WaveNet quality</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300">Ultra realistic</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-300">Best quality</span>
                            </li>
                        </ul>
                        <p class="text-sm text-gray-500 dark:text-gray-400 italic">
                            For professional content creators
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center">
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    💡 <strong>Tip:</strong> The free tier (1M characters/month) is enough for most users!
                </p>
                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-lg font-bold rounded-xl shadow-xl transition-all transform hover:scale-105">
                    Start Using Free Tier Now
                </a>
            </div>
        </div>
    </section>

    <!-- Ad Space - Bottom -->
    <div class="bg-white dark:bg-gray-900 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-100 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-lg p-8 text-center">
                <p class="text-gray-500 dark:text-gray-400 text-sm">Advertisement Space - 970x250 or 728x90</p>
            </div>
        </div>
    </div>

    <!-- Use Cases Section -->
    <section class="py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Perfect For
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-xl text-center hover:shadow-lg transition-shadow">
                    <div class="text-4xl mb-4">🎓</div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-2">Educators</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Create audio lessons and study materials</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-xl text-center hover:shadow-lg transition-shadow">
                    <div class="text-4xl mb-4">📱</div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-2">Developers</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Add voice features to your apps</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-xl text-center hover:shadow-lg transition-shadow">
                    <div class="text-4xl mb-4">📚</div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-2">Authors</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Convert books to audiobooks</p>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-xl text-center hover:shadow-lg transition-shadow">
                    <div class="text-4xl mb-4">🎬</div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-2">Creators</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Generate voiceovers for videos</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Get Started?
            </h2>
            <p class="text-xl text-indigo-100 mb-8">
                Join thousands of users creating amazing audio content with VoiceFlow
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center px-10 py-5 bg-white text-indigo-600 text-xl font-bold rounded-xl shadow-2xl hover:shadow-3xl transition-all transform hover:scale-105">
                Create Free Account Now
                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="text-lg font-bold mb-4">VoiceFlow</h4>
                    <p class="text-gray-400 text-sm">
                        Convert text to natural speech in 20+ languages with ease.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Product</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#features" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="#pricing" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Get Started</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Legal</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} VoiceFlow. All rights reserved. Powered by Google Cloud Text-to-Speech.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            // Add mobile menu logic if needed
            alert('Mobile menu - implement as needed');
        }
    </script>

</body>
</html>

