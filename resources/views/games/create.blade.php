<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Add New Game') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('games.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Game Title -->
                            <div>
                                <x-input-label for="title" :value="__('Game Title')" />
                                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Price -->
                            <div>
                                <x-input-label for="price" :value="__('Price')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" name="price" :value="old('price')" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <!-- Developer -->
                            <div>
                                <x-input-label for="developer" :value="__('Developer')" />
                                <x-text-input id="developer" class="block mt-1 w-full" type="text" name="developer" :value="old('developer')" required />
                                <x-input-error :messages="$errors->get('developer')" class="mt-2" />
                            </div>

                            <!-- Publisher -->
                            <div>
                                <x-input-label for="publisher" :value="__('Publisher')" />
                                <x-text-input id="publisher" class="block mt-1 w-full" type="text" name="publisher" :value="old('publisher')" required />
                                <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
                            </div>

                            <!-- Release Date -->
                            <div>
                                <x-input-label for="release_date" :value="__('Release Date')" />
                                <x-text-input id="release_date" class="block mt-1 w-full" type="date" name="release_date" :value="old('release_date')" required />
                                <x-input-error :messages="$errors->get('release_date')" class="mt-2" />
                            </div>

                            <!-- Platform -->
                            <div>
                                <x-input-label for="platform" :value="__('Platform')" />
                                <x-text-input id="platform" class="block mt-1 w-full" type="text" name="platform" :value="old('platform')" placeholder="PC, PlayStation, Xbox, etc." required />
                                <x-input-error :messages="$errors->get('platform')" class="mt-2" />
                            </div>

                            <!-- Genre -->
                            <div>
                                <x-input-label for="genre" :value="__('Genre')" />
                                <x-text-input id="genre" class="block mt-1 w-full" type="text" name="genre" :value="old('genre')" placeholder="Action, RPG, Adventure, etc." required />
                                <x-input-error :messages="$errors->get('genre')" class="mt-2" />
                            </div>

                            <!-- Image -->
                            <div>
                                <x-input-label for="image" :value="__('Game Image')" />
                                <x-text-input id="image" class="block mt-1 w-full" type="file" name="image" />
                                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                            </div>

                            <!-- Trailer URL -->
                            <div>
                                <x-input-label for="trailer_url" :value="__('Trailer URL (Optional)')" />
                                <x-text-input id="trailer_url" class="block mt-1 w-full" type="url" name="trailer_url" :value="old('trailer_url')" placeholder="https://youtube.com/..." />
                                <x-input-error :messages="$errors->get('trailer_url')" class="mt-2" />
                            </div>

                            <!-- Featured Game -->
                            <div class="flex items-center">
                                <input id="is_featured" name="is_featured" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <x-input-label for="is_featured" :value="__('Featured Game')" class="ms-2" />
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- System Requirements -->
                        <div class="mt-6">
                            <x-input-label for="system_requirements" :value="__('System Requirements (Optional)')" />
                            <textarea id="system_requirements" name="system_requirements" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Minimum system requirements...">{{ old('system_requirements') }}</textarea>
                            <x-input-error :messages="$errors->get('system_requirements')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('games.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancel
                            </a>
                            <x-primary-button class="ms-4">
                                {{ __('Add Game') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>