<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $form->title }}
            </h2>
            <div class="space-x-2">
                <span class="text-sm text-gray-500">{{ $form->published ? 'Published' : 'Draft' }}</span>
                @if(!$form->published)
                    <form action="{{ route('forms.publish', $form) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                            Publish
                        </button>
                    </form>
                @else
                    <form action="{{ route('forms.unpublish', $form) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded text-sm">
                            Unpublish
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Navigation Tabs -->
            <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-8">
                    <a href="{{ route('forms.show', $form) }}" class="border-indigo-500 text-indigo-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Builder
                    </a>
                    <a href="{{ route('invitations.index', $form) }}" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Invitations
                    </a>
                    <a href="{{ route('forms.results', $form) }}" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Results ({{ $form->responses_count ?? 0 }})
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Description & Info / Settings -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('forms.update', $form) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="grid grid-cols-1 gap-4">
                         <div>
                             <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Form Title</label>
                             <input type="text" name="title" value="{{ $form->title }}" class="border-gray-300 dark:bg-gray-900 rounded-md w-full" required>
                         </div>
                         
                         <div>
                             <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Description</label>
                             <textarea name="description" class="border-gray-300 dark:bg-gray-900 rounded-md w-full" rows="2">{{ $form->description }}</textarea>
                         </div>
                         
                         <div class="flex items-center gap-2">
                             <input type="checkbox" name="email_notifications" id="email_notifications" value="1" {{ $form->email_notifications ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                             <label for="email_notifications" class="text-sm text-gray-700 dark:text-gray-300">Enable Email Notifications on Submission</label>
                         </div>

                         <div class="flex justify-between items-center mt-2">
                            <div class="text-xs text-gray-500">
                                <p>Valid From: {{ $form->valid_from ? $form->valid_from->format('Y-m-d H:i') : 'Not set' }}</p>
                                <p>Valid Until: {{ $form->valid_until ? $form->valid_until->format('Y-m-d H:i') : 'Not set' }}</p>
                            </div>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                                Update Settings
                            </button>
                         </div>
                    </div>
                </form>
            </div>

            <!-- Sections Area -->
            <div class="space-y-4">
                @foreach($form->sections as $section)
                    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-bold">{{ $section->title ?? 'Untitled Section' }}</h3>
                                <p class="text-gray-500">{{ $section->description }}</p>
                            </div>
                            <!-- Actions for Section -->
                            <form action="{{ route('sections.destroy', $section) }}" method="POST" onsubmit="return confirm('Delete section?');">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-sm hover:underline">Delete Section</button>
                            </form>
                        </div>

                        <!-- Questions List -->
                        <div class="space-y-3 ml-4">
                            @foreach($section->questions as $question)
                                <div class="border dark:border-gray-700 p-4 rounded bg-gray-50 dark:bg-gray-700">
                                    <div class="flex justify-between">
                                        <div>
                                            <span class="font-semibold">{{ $question->question_text }}</span>
                                            <span class="text-xs ml-2 bg-gray-200 dark:bg-gray-600 px-2 py-0.5 rounded">{{ $question->type }}</span>
                                            @if($question->required)
                                                <span class="text-red-500">*</span>
                                            @endif
                                            <a href="{{ route('questions.edit', $question) }}" class="text-xs text-indigo-500 hover:text-indigo-700 ml-2">Edit</a>
                                        </div>
                                        <form action="{{ route('questions.destroy', $question) }}" method="POST" onsubmit="return confirm('Delete question?');">
                                            @csrf @method('DELETE')
                                            <button class="text-red-400 hover:text-red-600 text-xs">Delete</button>
                                        </form>
                                    </div>
                                    <!-- Options if applicable -->
                                    @if(in_array($question->type, ['multiple_choice', 'checkbox', 'dropdown']))
                                        <ul class="list-disc list-inside ml-4 mt-2 text-sm text-gray-600 dark:text-gray-400">
                                            @foreach($question->options as $option)
                                                <li>{{ $option->value }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Add Question Form -->
                        <div class="mt-4 pt-4 border-t dark:border-gray-700">
                            <form action="{{ route('questions.store', $section) }}" method="POST" class="flex gap-2 items-center">
                                @csrf
                                <input type="text" name="question_text" placeholder="New Question Text" class="border-gray-300 dark:bg-gray-900 rounded-md text-sm flex-1" required>
                                <select name="type" class="border-gray-300 dark:bg-gray-900 rounded-md text-sm">
                                    <option value="short_answer">Short Answer</option>
                                    <option value="paragraph">Paragraph</option>
                                    <option value="multiple_choice">Multiple Choice</option>
                                    <option value="checkbox">Checkbox</option>
                                    <option value="dropdown">Dropdown</option>
                                </select>
                                <label class="flex items-center text-sm gap-1">
                                    <input type="checkbox" name="required" value="1" checked class="rounded border-gray-300"> Req
                                </label>
                                <button type="submit" class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 px-3 py-1 rounded text-sm">Add Question</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Add Section -->
            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded text-center border-dashed border-2 border-gray-300 dark:border-gray-700">
                <form action="{{ route('sections.store', $form) }}" method="POST">
                    @csrf
                    <div class="flex gap-2 justify-center">
                        <input type="text" name="title" placeholder="New Section Title" class="border-gray-300 dark:bg-gray-900 rounded-md" required>
                        <input type="text" name="description" placeholder="Description (opt)" class="border-gray-300 dark:bg-gray-900 rounded-md">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Add Section
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</x-app-layout>
