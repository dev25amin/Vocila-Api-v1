<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('View Analyzed Text') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('analyzer.index') }}"
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Analyze New Text
                </a>
                <a href="{{ route('analyzer.history') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Text Information -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Text Information
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                Analysis Date: {{ $text->created_at->format('d/m/Y - H:i:s') }}
                            </p>
                        </div>

                        <button onclick="deleteText({{ $text->id }})"
                                class="bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded">
                            🗑️ Delete Text
                        </button>
                    </div>
                </div>
            </div>

            <!-- Original Text -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        📝 Original Text (French)
                    </h3>
                    <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-gray-800 dark:text-gray-200 leading-relaxed whitespace-pre-wrap">
                            {{ $text->original_text }}
                        </p>
                    </div>
                    <div class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                        📊 Character Count: {{ strlen($text->original_text) }}
                        <span class="mx-2">•</span>
                        📝 Word Count: {{ str_word_count($text->original_text) }}
                    </div>
                </div>
            </div>

            @if($text->paragraph)
            <!-- Title and Subtitle -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <!-- Title -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-blue-800 dark:text-blue-200 mb-4">
                            🏷️ Extracted Title
                        </h4>
                        <div class="space-y-3">
                            <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                    🇫🇷 French:
                                </p>
                                <p class="text-blue-800 dark:text-blue-300">
                                    {{ $text->paragraph->title_fr }}
                                </p>
                            </div>
                            <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                    🇸🇦 Arabic:
                                </p>
                                <p class="text-green-800 dark:text-green-300">
                                    {{ $text->paragraph->title_ar }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subtitle -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-purple-800 dark:text-purple-200 mb-4">
                            🏷️ Subtitle
                        </h4>
                        <div class="space-y-3">
                            <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                    🇫🇷 French:
                                </p>
                                <p class="text-purple-800 dark:text-purple-300">
                                    {{ $text->paragraph->subtitle_fr }}
                                </p>
                            </div>
                            <div class="bg-orange-50 dark:bg-orange-900 p-4 rounded-lg">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                    🇸🇦 Arabic:
                                </p>
                                <p class="text-orange-800 dark:text-orange-300">
                                    {{ $text->paragraph->subtitle_ar }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paragraph Analysis -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            📊 Detailed Sentence Analysis
                        </h3>
                        <span class="bg-gray-200 dark:bg-gray-700 px-3 py-1 rounded-full text-sm">
                            {{ is_array($text->paragraph->paragraphs) && isset($text->paragraph->paragraphs[0]) ? count($text->paragraph->paragraphs[0]) : 0 }} sentences
                        </span>
                    </div>

                    @if(is_array($text->paragraph->paragraphs) && count($text->paragraph->paragraphs) > 0)
                        @foreach($text->paragraph->paragraphs[0] as $index => $sentence)
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg mb-6 overflow-hidden">
                            <!-- Sentence Header -->
                            <div class="bg-gradient-to-r from-blue-50 to-green-50 dark:from-blue-900 dark:to-green-900 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                                <div class="flex justify-between items-center">
                                    <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                                        🔸 Sentence #{{ $sentence['id'] ?? $index + 1 }}
                                    </h4>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ isset($sentence['grammarDetails']) && is_array($sentence['grammarDetails']) ? count($sentence['grammarDetails']) : 0 }} words
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="grid md:grid-cols-2 gap-6 mb-6">
                                    <!-- French Sentence -->
                                    <div>
                                        <h5 class="text-md font-semibold text-blue-700 dark:text-blue-300 mb-3 flex items-center">
                                            🇫🇷 French Text
                                        </h5>
                                        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                                            <p class="text-gray-800 dark:text-gray-200 leading-relaxed">
                                                {{ $sentence['phraseFR'] ?? 'Not Available' }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Arabic Translation -->
                                    <div>
                                        <h5 class="text-md font-semibold text-green-700 dark:text-green-300 mb-3 flex items-center">
                                            🇸🇦 Arabic Translation
                                        </h5>
                                        <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                                            <p class="text-gray-800 dark:text-gray-200 leading-relaxed">
                                                {{ $sentence['phraseAR'] ?? 'Not Available' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Grammar Analysis -->
                                <div>
                                    <h5 class="text-md font-semibold text-purple-700 dark:text-purple-300 mb-3 flex items-center">
                                        📖 Detailed Grammar Analysis
                                    </h5>
                                    <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                                        @if(isset($sentence['grammarDetails']) && is_array($sentence['grammarDetails']) && count($sentence['grammarDetails']) > 0)
                                            <div class="grid gap-3">
                                                @foreach($sentence['grammarDetails'] as $detail)
                                                    <div class="flex items-start bg-white dark:bg-purple-800 p-3 rounded shadow-sm">
                                                        <span class="text-purple-600 dark:text-purple-400 mr-3 mt-1 flex-shrink-0">▪</span>
                                                        <span class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $detail }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-4">
                                                <p class="text-gray-600 dark:text-gray-400">No detailed grammar analysis available for this sentence.</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-12">
                            <div class="mx-auto w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <p class="text-gray-500 dark:text-gray-400">No analyzed sentences available for this text.</p>
                        </div>
                    @endif
                </div>
            </div>
            @else
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                <p class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    No analysis results found for this text.
                </p>
            </div>
            @endif
        </div>
    </div>

    <script>
        function deleteText(textId) {
            if (!confirm('Are you sure you want to delete this text?')) {
                return;
            }

            fetch(`/analyzer/${textId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = '{{ route("analyzer.history") }}';
                } else {
                    alert('Failed to delete text: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting the text.');
            });
        }
    </script>
</x-app-layout>
