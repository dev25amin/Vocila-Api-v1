<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Text Analysis Result') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('analyzer.index') }}"
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    New Text Analysis
                </a>
                <a href="{{ route('analyzer.history') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Saved Texts
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Original Text -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        📝 Original Text (French)
                    </h3>
                    <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-gray-800 dark:text-gray-200 leading-relaxed">
                            {{ $text->original_text }}
                        </p>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">
                        Analysis Date: {{ $text->created_at->format('Y-m-d H:i:s') }}
                    </p>
                </div>
            </div>

            @if($text->paragraph)
            <!-- Title and Subtitle -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div>
                            <h4 class="text-md font-semibold text-blue-800 dark:text-blue-200 mb-2">
                                🏷️ Title
                            </h4>
                            <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                    🇫🇷 {{ $text->paragraph->title_fr }}
                                </p>
                                <p class="text-gray-700 dark:text-gray-300">
                                    🇸🇦 {{ $text->paragraph->title_ar }}
                                </p>
                            </div>
                        </div>

                        <!-- Subtitle -->
                        <div>
                            <h4 class="text-md font-semibold text-green-800 dark:text-green-200 mb-2">
                                🏷️ Subtitle
                            </h4>
                            <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                    🇫🇷 {{ $text->paragraph->subtitle_fr }}
                                </p>
                                <p class="text-gray-700 dark:text-gray-300">
                                    🇸🇦 {{ $text->paragraph->subtitle_ar }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paragraph Analysis -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-6">
                        📊 Detailed Sentence Analysis
                    </h3>

                    @if(is_array($text->paragraph->paragraphs) && count($text->paragraph->paragraphs) > 0)
                        @foreach($text->paragraph->paragraphs[0] as $index => $sentence)
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg mb-6 overflow-hidden">
                            <!-- Sentence Header -->
                            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                                <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                                    🔸 Sentence #{{ $sentence['id'] ?? $index + 1 }}
                                </h4>
                            </div>

                            <div class="p-6">
                                <!-- French Sentence -->
                                <div class="mb-4">
                                    <h5 class="text-md font-semibold text-blue-700 dark:text-blue-300 mb-2">
                                        🇫🇷 French Text:
                                    </h5>
                                    <p class="bg-blue-50 dark:bg-blue-900 p-3 rounded-lg text-gray-800 dark:text-gray-200">
                                        {{ $sentence['phraseFR'] ?? 'Not available' }}
                                    </p>
                                </div>

                                <!-- Arabic Translation -->
                                <div class="mb-4">
                                    <h5 class="text-md font-semibold text-green-700 dark:text-green-300 mb-2">
                                        🇸🇦 Arabic Translation:
                                    </h5>
                                    <p class="bg-green-50 dark:bg-green-900 p-3 rounded-lg text-gray-800 dark:text-gray-200">
                                        {{ $sentence['phraseAR'] ?? 'Not available' }}
                                    </p>
                                </div>

                                <!-- Grammar Analysis -->
                                <div>
                                    <h5 class="text-md font-semibold text-purple-700 dark:text-purple-300 mb-3">
                                        📖 Grammar Analysis:
                                    </h5>
                                    <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                                        @if(isset($sentence['grammarDetails']) && is_array($sentence['grammarDetails']))
                                            <div class="space-y-2">
                                                @foreach($sentence['grammarDetails'] as $detail)
                                                    <div class="flex items-start">
                                                        <span class="text-purple-600 dark:text-purple-400 mr-2">▪</span>
                                                        <span class="text-gray-700 dark:text-gray-300">{{ $detail }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-gray-600 dark:text-gray-400">No grammar analysis available for this sentence</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400">No analyzed sentences available</p>
                        </div>
                    @endif
                </div>
            </div>
            @else
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                <p>No analysis results found for this text.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
