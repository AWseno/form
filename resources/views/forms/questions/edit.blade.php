<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Question') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('questions.update', $question) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Question Text -->
                        <div class="mb-4">
                            <x-input-label for="question_text" :value="__('Question Text')" />
                            <x-text-input id="question_text" class="block mt-1 w-full" type="text" name="question_text" :value="old('question_text', $question->question_text)" required autofocus />
                            <x-input-error :messages="$errors->get('question_text')" class="mt-2" />
                        </div>

                        <!-- Type -->
                        <div class="mb-4">
                            <x-input-label for="type" :value="__('Question Type')" />
                            <select id="type" name="type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" onchange="toggleOptions(this.value)">
                                @foreach(['short_answer', 'paragraph', 'multiple_choice', 'checkbox', 'dropdown'] as $type)
                                    <option value="{{ $type }}" {{ old('type', $question->type) === $type ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $type)) }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <!-- Required -->
                        <div class="mb-4">
                            <label for="required" class="inline-flex items-center">
                                <input id="required" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="required" value="1" {{ old('required', $question->required) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Required') }}</span>
                            </label>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <x-input-label for="image" :value="__('Question Image (Optional)')" />
                            @if($question->image_path)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $question->image_path) }}" alt="Question Image" class="max-w-xs rounded border">
                                    <p class="text-xs text-gray-500 mt-1">Current image</p>
                                </div>
                            @endif
                            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/jpg" class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-1">Max 2MB, JPEG or PNG</p>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- Options Section -->
                        <div id="options-section" class="mb-6 {{ in_array($question->type, ['multiple_choice', 'checkbox', 'dropdown']) ? '' : 'hidden' }}">
                            <h3 class="text-lg font-medium mb-2">{{ __('Options') }}</h3>
                            <div id="options-container" class="space-y-2">
                                @foreach($question->options as $option)
                                    <div class="flex gap-2 items-center option-item">
                                        <input type="text" name="options[]" value="{{ $option->value }}" class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm" placeholder="Option Value">
                                        <button type="button" onclick="this.closest('.option-item').remove()" class="text-red-500 hover:text-red-700 px-2">&times;</button>
                                    </div>
                                @endforeach
                                <!-- Empty slot for new option if none exist or just for logic ease -->
                            </div>
                            <button type="button" onclick="addOption()" class="mt-2 text-sm text-indigo-600 hover:text-indigo-900">+ Add Option</button>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('forms.show', $question->section->form) }}" class="text-gray-600 dark:text-gray-400 mr-4 hover:underline">Cancel</a>
                            <x-primary-button>
                                {{ __('Update Question') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleOptions(type) {
            const optionsSection = document.getElementById('options-section');
            if (['multiple_choice', 'checkbox', 'dropdown'].includes(type)) {
                optionsSection.classList.remove('hidden');
                if(document.querySelectorAll('.option-item').length === 0) {
                    addOption();
                    addOption();
                }
            } else {
                optionsSection.classList.add('hidden');
            }
        }

        function addOption() {
            const container = document.getElementById('options-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2 items-center option-item';
            div.innerHTML = `
                <input type="text" name="options[]" class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md shadow-sm" placeholder="Option Value">
                <button type="button" onclick="this.closest('.option-item').remove()" class="text-red-500 hover:text-red-700 px-2">&times;</button>
            `;
            container.appendChild(div);
        }
    </script>
</x-app-layout>
