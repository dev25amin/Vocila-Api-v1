<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Saved Texts') }}
            </h2>
            <a href="{{ route('analyzer.index') }}"
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Analyze New Text
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if($texts->count() > 0)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Total saved texts: {{ $texts->total() }}
                            </p>
                        </div>

                        <div class="space-y-6">
                            @foreach($texts as $text)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 hover:bg-gray-50 dark:hover:bg-gray-750 transition duration-300">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex-1">
                                        @if($text->paragraph)
                                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">
                                                🏷️ {{ $text->paragraph->title_ar }}
                                            </h3>
                                            @if($text->paragraph->subtitle_ar)
                                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                                    {{ $text->paragraph->subtitle_ar }}
                                                </p>
                                            @endif
                                        @endif

                                        <div class="text-sm text-gray-500 dark:text-gray-500">
                                            📅 {{ $text->created_at->format('d/m/Y H:i') }}
                                            <span class="mx-2">•</span>
                                            📊 {{ $text->paragraph && is_array($text->paragraph->paragraphs) ? count($text->paragraph->paragraphs[0] ?? []) : 0 }} sentences
                                        </div>
                                    </div>

                                    <div class="flex space-x-2 ml-4">
                                        <a href="{{ route('analyzer.show', $text->id) }}"
                                           class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                            View
                                        </a>
                                        <button onclick="deleteText({{ $text->id }})"
                                                class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                            Delete
                                        </button>
                                    </div>
                                </div>

                                <!-- Original text preview -->
                                <div class="bg-gray-100 dark:bg-gray-700 p-3 rounded">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        <strong>Original Text:</strong>
                                        {{ Str::limit($text->original_text, 200) }}
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination links -->
                        <div class="mt-6">
                            {{ $texts->links() }}
                        </div>

                    @else
                        <div class="text-center py-12">
                            <div class="mx-auto w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">
                                No saved texts
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">
                                Start by analyzing a French text to see results here
                            </p>
                            <a href="{{ route('analyzer.index') }}"
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Analyze New Text
                            </a>
                        </div>
                    @endif
                </div>
            </div>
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
                    // Reload the page or remove the element
                    location.reload();
                } else {
                    alert('Failed to delete text: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting the text');
            });
        }
    </script>
</x-app-layout>
