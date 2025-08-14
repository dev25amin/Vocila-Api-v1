<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('French Text Analyzer') }}
            </h2>
            <a href="{{ route('analyzer.create') }}"
               class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Analyze New Text
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Recent Texts -->
                    @if($texts->count() > 0)
                    <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-8">
                        <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            📄 Latest Analyzed Texts
                        </h4>
                        <div class="space-y-4">
                            @foreach($texts->take(3) as $text)
                            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        @if($text->paragraph)
                                            <h5 class="font-semibold text-gray-800 dark:text-gray-200 mb-1">
                                                {{ $text->paragraph->title_ar ?? 'Untitled' }}
                                            </h5>
                                        @endif
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                            {{ Str::limit($text->original_text, 100) }}
                                        </p>
                                        <span class="text-xs text-gray-500">
                                            {{ $text->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <a href="{{ route('analyzer.show', $text->id) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm ml-4">
                                        View
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('textAnalysisForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('analyzeBtn');
            const loadingBar = document.getElementById('loading-bar');
            const alertContainer = document.getElementById('alert-container');
            const textError = document.getElementById('text-error');

            // Hide previous errors
            textError.classList.add('hidden');
            alertContainer.innerHTML = '';

            // Show loading bar
            loadingBar.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '⏳ Analyzing...';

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
                if (data.success) {
                    // Show success message
                    alertContainer.innerHTML = `
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            ${data.message}
                        </div>
                    `;

                    // Redirect to results page
                    setTimeout(() => {
                        window.location.href = '/analyzer/result/' + data.data.text_id;
                    }, 1500);
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alertContainer.innerHTML = `
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        Error: ${error.message || 'An unexpected error occurred'}
                    </div>
                `;
            })
            .finally(() => {
                // Hide loading bar
                loadingBar.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '🚀 Analyze Text';
            });
        });
    </script>
</x-app-layout>
