<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Analyze New Text') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('analyzer.index') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back
                </a>
                <a href="{{ route('analyzer.history') }}"
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Saved Texts
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Alert Messages -->
                    <div id="alert-container"></div>

                    <!-- Text Input Form -->
                    <form id="textAnalysisForm" class="space-y-6">
                        @csrf

                        <div>
                            <label for="original_text" class="block text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                📝 Enter French text for analysis
                            </label>

                            <textarea
                                name="original_text"
                                id="original_text"
                                rows="12"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-lg"
                                placeholder="Type or paste French text here to get a detailed analysis..."
                                required></textarea>

                            <div id="text-error" class="text-red-500 text-sm mt-2 hidden"></div>

                            <!-- Character Counter -->
                            <div class="flex justify-between text-sm text-gray-500 mt-2">
                                <span id="char-count">0 characters</span>
                                <span>Max: 5000 characters</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-center space-x-4">
                            <button
                                type="submit"
                                id="analyzeBtn"
                                class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-4 px-8 rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:scale-105">
                                🚀 Start Analysis
                            </button>

                            <button
                                type="button"
                                onclick="clearForm()"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-4 px-8 rounded-lg transition duration-300">
                                🗑️ Clear Text
                            </button>
                        </div>
                    </form>

                    <!-- Loading Bar -->
                    <div id="loading-container" class="hidden mt-8">
                        <div class="bg-gradient-to-r from-blue-50 to-green-50 dark:from-blue-900 dark:to-green-900 rounded-lg p-8 text-center">
                            <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-blue-600 border-t-transparent mb-4"></div>
                            <h3 class="text-xl font-semibold text-blue-800 dark:text-blue-200 mb-2">
                                Analyzing text...
                            </h3>
                            <p class="text-blue-600 dark:text-blue-400 mb-4">
                                Please wait, this may take a few seconds
                            </p>
                            <div class="w-full bg-blue-200 dark:bg-blue-700 rounded-full h-3">
                                <div id="progress-bar" class="bg-blue-600 h-3 rounded-full transition-all duration-1000" style="width: 0%"></div>
                            </div>
                            <p id="progress-text" class="text-sm text-blue-500 dark:text-blue-400 mt-2">
                                Preparing...
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Character Counter
        const textArea = document.getElementById('original_text');
        const charCount = document.getElementById('char-count');

        textArea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length} characters`;

            if (length > 5000) {
                charCount.className = 'text-red-500 font-bold';
            } else if (length > 4000) {
                charCount.className = 'text-yellow-500 font-bold';
            } else {
                charCount.className = 'text-gray-500';
            }
        });

        // Clear form
        function clearForm() {
            document.getElementById('original_text').value = '';
            document.getElementById('char-count').textContent = '0 characters';
            document.getElementById('char-count').className = 'text-gray-500';
        }

        // Handle form submission
        document.getElementById('textAnalysisForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('analyzeBtn');
            const loadingContainer = document.getElementById('loading-container');
            const alertContainer = document.getElementById('alert-container');
            const textError = document.getElementById('text-error');
            const progressBar = document.getElementById('progress-bar');
            const progressText = document.getElementById('progress-text');

            // Hide previous errors
            textError.classList.add('hidden');
            alertContainer.innerHTML = '';

            // Show loading bar
            loadingContainer.classList.remove('hidden');
            submitBtn.disabled = true;

            // Update progress bar
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress > 90) progress = 90;
                progressBar.style.width = progress + '%';

                if (progress < 30) {
                    progressText.textContent = 'Sending text to analyzer...';
                } else if (progress < 60) {
                    progressText.textContent = 'Analyzing and translating text...';
                } else if (progress < 90) {
                    progressText.textContent = 'Processing results...';
                }
            }, 500);

            fetch('{{ route("analyzer.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                clearInterval(progressInterval);
                progressBar.style.width = '100%';
                progressText.textContent = 'Success!';

                if (data.success) {
                    // Show success message
                    alertContainer.innerHTML = `
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            <div class="flex items-center">
                                <span class="text-2xl mr-3">✅</span>
                                <span>${data.message}</span>
                            </div>
                        </div>
                    `;

                    // Redirect to results page
                    setTimeout(() => {
                        window.location.href = '/analyzer/result/' + data.data.text_id;
                    }, 2000);
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                clearInterval(progressInterval);
                console.error('Error:', error);

                alertContainer.innerHTML = `
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <div class="flex items-center">
                            <span class="text-2xl mr-3">❌</span>
                            <span>Error: ${error.message || 'An unexpected error occurred'}</span>
                        </div>
                    </div>
                `;
            })
            .finally(() => {
                // Hide loading bar
                loadingContainer.classList.add('hidden');
                submitBtn.disabled = false;
            });
        });
    </script>
</x-app-layout>
