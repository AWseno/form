<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Forms') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('forms.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Create New Form
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($forms->isEmpty())
                        <p>You have no forms yet.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($forms as $form)
                                <div class="border p-4 rounded shadow hover:shadow-md transition">
                                    <h3 class="text-lg font-bold mb-2">{{ $form->title }}</h3>
                                    <p class="text-sm text-gray-500 mb-4">{{ Str::limit($form->description, 100) }}</p>
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="{{ $form->published ? 'text-green-600' : 'text-yellow-600' }}">
                                            {{ $form->published ? 'Published' : 'Draft' }}
                                        </span>
                                        <div class="flex space-x-2">
                                            <form action="{{ route('forms.duplicate', $form) }}" method="POST" onsubmit="return confirm('Duplicate this form?');">
                                                @csrf
                                                <button type="submit" class="text-gray-500 hover:text-gray-700 text-xs">Duplicate</button>
                                            </form>
                                            <a href="{{ route('forms.show', $form) }}" class="text-blue-500 hover:underline">Manage</a>
                                            <form action="{{ route('forms.destroy', $form) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this form? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
