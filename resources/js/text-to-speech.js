import TomSelect from 'tom-select';

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Tom Select for language selection
    const languageSelect = document.getElementById('languages');
    
    if (languageSelect) {
        new TomSelect(languageSelect, {
            plugins: ['remove_button'],
            placeholder: 'Search and select languages...',
            maxItems: null,
            closeAfterSelect: false,
            hidePlaceholder: false,
        });
    }

    // Character counter
    const textInput = document.getElementById('text-input');
    const charCount = document.getElementById('char-count');
    
    if (textInput && charCount) {
        textInput.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // Clear button
    const clearBtn = document.getElementById('clear-btn');
    if (clearBtn && textInput && charCount) {
        clearBtn.addEventListener('click', function() {
            textInput.value = '';
            charCount.textContent = '0';
        });
    }

    // Form submission
    const form = document.getElementById('tts-form');
    if (!form) return;
    
    const submitBtn = form.querySelector('button[type="submit"]');
    const submitBtnText = submitBtn.querySelector('span:last-child');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const selectedOptions = languageSelect.querySelectorAll('option:checked');
        const selectedLanguages = Array.from(selectedOptions).map(opt => opt.value);
        
        if (selectedLanguages.length === 0) {
            showAlert('Please select at least one language.', 'error');
            return;
        }
        
        if (textInput.value.trim() === '') {
            showAlert('Please enter some text.', 'error');
            return;
        }
        
        // Disable submit button and show loading state
        submitBtn.disabled = true;
        submitBtnText.textContent = 'Generating...';
        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
        
        // Prepare form data
        const formData = new FormData(form);
        
        // Make fetch call
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayAudioResults(data.data);
                showAlert('Audio generated successfully!', 'success');
                
                // Scroll to results
                setTimeout(() => {
                    document.getElementById('results-section').scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }, 300);
            } else {
                showAlert(data.message || 'An error occurred', 'error');
                
                if (data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                }
            }
        })
        .catch(error => {
            showAlert('An error occurred while generating audio: ' + error.message, 'error');
        })
        .finally(() => {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtnText.textContent = 'Generate Speech';
            submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
        });
    });
});

// Display audio results
function displayAudioResults(data) {
    const audioList = document.getElementById('audio-list');
    const resultsSection = document.getElementById('results-section');
    
    if (!audioList || !resultsSection) return;
    
    // Clear previous results
    audioList.innerHTML = '';
    
    // Get language names mapping
    const languageNames = {
        'en-US': 'English (US)',
        'en-GB': 'English (UK)',
        'es-ES': 'Spanish (Spain)',
        'es-MX': 'Spanish (Mexico)',
        'fr-FR': 'French',
        'de-DE': 'German',
        'it-IT': 'Italian',
        'pt-BR': 'Portuguese (Brazil)',
        'pt-PT': 'Portuguese (Portugal)',
        'ru-RU': 'Russian',
        'ja-JP': 'Japanese',
        'ko-KR': 'Korean',
        'zh-CN': 'Chinese (Simplified)',
        'zh-TW': 'Chinese (Traditional)',
        'ar-SA': 'Arabic',
        'hi-IN': 'Hindi',
        'nl-NL': 'Dutch',
        'pl-PL': 'Polish',
        'tr-TR': 'Turkish',
        'sv-SE': 'Swedish'
    };
    
    // Create audio cards for each language
    data.audio_files.forEach((audioFile, index) => {
        const language = audioFile.language;
        const languageName = languageNames[language] || language;
        const audioCard = createAudioCard(languageName, language, data.text, index, audioFile);
        audioList.innerHTML += audioCard;
    });
    
    // Show results section
    resultsSection.classList.remove('hidden');
}

// Create audio card HTML
function createAudioCard(languageName, languageCode, text, index, audioFile) {
    const isSuccess = audioFile && audioFile.success;
    const audioUrl = audioFile && audioFile.url ? audioFile.url : '#';
    const statusBadge = isSuccess 
        ? '<span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs font-semibold rounded-full">Ready</span>'
        : '<span class="px-3 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 text-xs font-semibold rounded-full">Failed</span>';
    
    const errorMessage = audioFile && audioFile.error ? audioFile.error : 'Failed to generate audio';
    const truncatedError = errorMessage.length > 200 ? errorMessage.substring(0, 200) + '...' : errorMessage;
    
    return `
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15.536a5 5 0 001.414 1.414m2.828-9.9a9 9 0 0112.728 0M12 18v.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">${languageName}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">${languageCode}</p>
                    </div>
                </div>
                ${statusBadge}
            </div>
            
            ${isSuccess ? `
            <div class="mb-3">
                <audio id="audio-${index}" class="w-full" controls>
                    <source src="${audioUrl}" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </div>
            ` : `
            <div class="mb-3 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
                <p class="text-sm text-red-600 dark:text-red-400">
                    ${truncatedError}
                </p>
            </div>
            `}
            
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600 dark:text-gray-300 truncate flex-1 mr-4">
                    "${text.substring(0, 50)}${text.length > 50 ? '...' : ''}"
                </p>
                ${isSuccess ? `
                <button 
                    onclick="downloadAudio('${audioFile.filename}', '${languageName}')"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Download
                </button>
                ` : ''}
            </div>
        </div>
    `;
}

// Show alert message
function showAlert(message, type = 'info') {
    const alertColors = {
        success: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 border-green-300',
        error: 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 border-red-300',
        info: 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 border-blue-300'
    };
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `fixed top-4 right-4 px-6 py-4 rounded-lg shadow-lg border z-50 ${alertColors[type]} animate-fade-in`;
    alertDiv.innerHTML = `
        <div class="flex items-center">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 font-bold">×</button>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Download audio function (global scope)
window.downloadAudio = function(filename, languageName) {
    const link = document.createElement('a');
    link.href = `/text-to-speech/download/${filename}`;
    link.download = filename;
    link.click();
    
    // Show notification
    const alertDiv = document.createElement('div');
    alertDiv.className = 'fixed top-4 right-4 px-6 py-4 rounded-lg shadow-lg border z-50 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 border-blue-300 animate-fade-in';
    alertDiv.innerHTML = `
        <div class="flex items-center">
            <span>Downloading ${languageName} audio...</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 font-bold">×</button>
        </div>
    `;
    document.body.appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 3000);
};

