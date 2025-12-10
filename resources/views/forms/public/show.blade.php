<x-guest-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if (session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Success!</strong>
                            <span class="block sm:inline">{{ session('success') }}</span>
                            <div class="mt-4">
                                <a href="{{ route('forms.public.show', $form) }}" class="text-indigo-600 hover:text-indigo-900">Submit another response</a>
                            </div>
                        </div>
                    @else

                        <h1 class="text-3xl font-bold mb-2">{{ $form->title }}</h1>
                        @if($form->description)
                            <p class="text-gray-600 dark:text-gray-400 mb-6">{{ $form->description }}</p>
                        @endif

                        <hr class="mb-6 border-gray-200 dark:border-gray-700">

                        <form method="POST" action="{{ route('forms.public.submit', $form) }}">
                            @csrf
                            @if(isset($invitation))
                                <input type="hidden" name="invitation_code" value="{{ $invitation->code }}">
                                <div class="mb-4 text-sm text-green-600 bg-green-50 p-2 rounded border border-green-200">
                                    Responding as: <strong>{{ $invitation->email }}</strong>
                                </div>
                            @endif

                            @foreach($form->sections as $section)
                                <div class="mb-8">
                                    @if($section->title)
                                        <h3 class="text-xl font-semibold mb-2">{{ $section->title }}</h3>
                                    @endif
                                    @if($section->description)
                                        <p class="text-gray-500 mb-4">{{ $section->description }}</p>
                                    @endif

                                    @foreach($section->questions as $question)
                                        <div class="mb-6 p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-750">
                                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                {{ $question->question_text }}
                                                @if($question->required)
                                                    <span class="text-red-500">*</span>
                                                @endif
                                            </label>

                                            @if($question->image_path)
                                                <div class="mb-4">
                                                    <img src="{{ asset('storage/' . $question->image_path) }}" alt="Question Image" class="max-w-full h-auto rounded-lg shadow-sm border border-gray-200">
                                                </div>
                                            @endif

                                            @if($question->type === 'short_answer')
                                                <input type="text" name="q_{{ $question->id }}" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" {{ $question->required ? 'required' : '' }}>
                                            
                                            @elseif($question->type === 'paragraph')
                                                <textarea name="q_{{ $question->id }}" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="3" {{ $question->required ? 'required' : '' }}></textarea>
                                            
                                            @elseif($question->type === 'multiple_choice')
                                                <div class="mt-3 space-y-4">
                                                    @foreach($question->options as $option)
                                                        <div class="flex items-center gap-2">
                                                            <input type="radio" id="opt_{{ $option->id }}" name="q_{{ $question->id }}" value="{{ $option->value }}" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" {{ $question->required ? 'required' : '' }}>
                                                            <label for="opt_{{ $option->id }}" class="block text-sm text-gray-900 dark:text-gray-300">
                                                                {{ $option->value }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>

                                            @elseif($question->type === 'checkbox')
                                                 <div class="mt-3 space-y-4">
                                                    @foreach($question->options as $option)
                                                        <div class="flex items-center gap-2">
                                                            <input type="checkbox" id="opt_{{ $option->id }}" name="q_{{ $question->id }}[]" value="{{ $option->value }}" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                                            <label for="opt_{{ $option->id }}" class="block text-sm text-gray-900 dark:text-gray-300">
                                                                {{ $option->value }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>

                                            @elseif($question->type === 'dropdown')
                                                <select name="q_{{ $question->id }}" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" {{ $question->required ? 'required' : '' }}>
                                                    <option value="">-- Select an option --</option>
                                                    @foreach($question->options as $option)
                                                        <option value="{{ $option->value }}">{{ $option->value }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                            
                                            @error('q_' . $question->id)
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                            <div class="flex items-center justify-end mt-4">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    {{ __('Submit Response') }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
