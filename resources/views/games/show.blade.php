<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Game Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-start mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $game->title }}</h1>
                        <div class="flex space-x-2">
                            <a href="{{ route('games.edit', $game) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Edit
                            </a>
                            <form action="{{ route('games.destroy', $game) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to delete this game?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Game Image -->
                        <div>
                            @if ($game->image)
                                <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full rounded-lg shadow-md">
                            @else
                                <div class="w-full h-64 bg-gray-300 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-500 text-lg">No Image Available</span>
                                </div>
                            @endif
                            
                            @if ($game->trailer_url)
                                <div class="mt-4">
                                    <a href="{{ $game->trailer_url }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                                        </svg>
                                        Watch Trailer
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Game Details -->
                        <div>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <h3 class="font-semibold text-gray-600">Developer</h3>
                                        <p class="text-lg">{{ $game->developer }}</p>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-600">Publisher</h3>
                                        <p class="text-lg">{{ $game->publisher }}</p>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-600">Release Date</h3>
                                        <p class="text-lg">{{ $game->release_date->format('M d, Y') }}</p>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-600">Platform</h3>
                                        <p class="text-lg">{{ $game->platform }}</p>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-600">Genre</h3>
                                        <p class="text-lg">{{ $game->genre }}</p>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-600">Price</h3>
                                        <p class="text-2xl font-bold text-green-600">${{ number_format($game->price, 2) }}</p>
                                    </div>
                                </div>

                                @if ($game->is_featured)
                                    <span class="inline-block bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold mb-4">
                                        Featured Game
                                    </span>
                                @endif
                            </div>

                            <!-- Description -->
                            <div class="mt-6">
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Description</h3>
                                <p class="text-gray-700 leading-relaxed">{{ $game->description }}</p>
                            </div>

                            <!-- System Requirements -->
                            @if ($game->system_requirements)
                                <div class="mt-6">
                                    <h3 class="text-xl font-semibold text-gray-900 mb-3">System Requirements</h3>
                                    <p class="text-gray-700 whitespace-pre-line">{{ $game->system_requirements }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('games.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Back to Games
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>