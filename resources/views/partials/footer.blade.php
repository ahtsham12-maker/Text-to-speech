<footer class="bg-white shadow mt-auto">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- About Section -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">About TTS App</h3>
                <p class="text-gray-600 text-sm">
                    Convert your text to speech in multiple languages with our advanced text-to-speech application.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ url('/') }}" class="text-gray-600 hover:text-indigo-600 transition-colors">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('text-to-speech') }}" class="text-gray-600 hover:text-indigo-600 transition-colors">
                            Text to Speech
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li>Email: info@ttsapp.com</li>
                    <li>Support: support@ttsapp.com</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-200 mt-8 pt-6 text-center">
            <p class="text-sm text-gray-600">
                &copy; {{ date('Y') }} TTS App. All rights reserved.
            </p>
        </div>
    </div>
</footer>

