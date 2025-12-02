<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('All Games') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Game Store</h1>
                <a href="{{ route('games.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Add New Game
                </a>
            </div>

            <!-- Search and Filter Section -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                <form method="GET" action="{{ route('games.index') }}" class="flex flex-col md:flex-row gap-4 items-end">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search Games</label>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search by title, developer, or genre..." 
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                    </div>
                    
                    <!-- Genre Filter -->
                    <div class="w-full md:w-48">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Genre</label>
                        <select 
                            name="genre" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="all">All Genres</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                                    {{ $genre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="flex gap-2">
                        <button 
                            type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium"
                        >
                            Search
                        </button>
                        <a 
                            href="{{ route('games.index') }}" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium"
                        >
                            Clear
                        </a>
                    </div>
                </form>

                <!-- Active Filters -->
                @if(request('search') || (request('genre') && request('genre') != 'all'))
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-sm text-gray-600">Active filters:</span>
                        @if(request('search'))
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Search: "{{ request('search') }}"</span>
                        @endif
                        @if(request('genre') && request('genre') != 'all')
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Genre: {{ request('genre') }}</span>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Games Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($games as $game)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <!-- Featured Badge -->
                        @if($game->is_featured)
                            <div class="absolute top-2 left-2">
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs font-bold">
                                    FEATURED
                                </span>
                            </div>
                        @endif

                        <!-- Game Image -->
                        @if ($game->image)
                            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                <span class="text-gray-600 font-medium">No Image Available</span>
                            </div>
                        @endif
                        
                        <!-- Game Info -->
                        <div class="p-4">
                            <h3 class="text-xl font-semibold text-gray-800 mb-2 line-clamp-1">{{ $game->title }}</h3>
                            <p class="text-gray-600 mb-2 text-sm">By: {{ $game->developer }}</p>
                            
                            <div class="flex items-center justify-between mb-3">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $game->genre }}</span>
                                <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">{{ $game->platform }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <p class="text-2xl font-bold text-green-600">${{ number_format($game->price, 2) }}</p>
                                <span class="text-xs text-gray-500">{{ $game->release_date->format('M Y') }}</span>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                                <a href="{{ route('games.show', $game) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Details
                                </a>
                                
                                @if(auth()->id() === $game->user_id || (auth()->check() && auth()->user()->is_admin))
                                    <div class="flex space-x-3">
                                        <a href="{{ route('games.edit', $game) }}" class="text-green-600 hover:text-green-800 text-sm flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('games.destroy', $game) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm flex items-center" onclick="return confirm('Are you sure you want to delete this game?')">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State -->
            @if ($games->isEmpty())
                <div class="text-center py-12">
                    <div class="bg-white rounded-lg shadow-md p-8 max-w-md mx-auto">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Games Found</h3>
                        <p class="text-gray-500 mb-6">
                            @if(request('search') || request('genre'))
                                Try adjusting your search criteria or 
                            @endif
                            Start by adding the first game to your store!
                        </p>
                        <a href="{{ route('games.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Your First Game
                        </a>
                    </div>
                </div>
            @endif

            <!-- Results Count -->
            @if(!$games->isEmpty())
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Showing <span class="font-semibold">{{ $games->count() }}</span> 
                        @if(request('search') || (request('genre') && request('genre') != 'all'))
                            filtered 
                        @endif
                        game(s)
                    </p>
                </div>
            @endif
        </div>
    </div>

    <style>
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</x-app-layout>