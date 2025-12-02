<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Game') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Debug Info -->
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
                <strong>Debug Info:</strong> 
                Game ID: {{ $game->id }} | 
                Route: {{ route('games.update', $game) }} | 
                Method: PUT
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <strong>Error!</strong>
                    <ul class="mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form method="POST" action="{{ route('games.update', $game) }}" enctype="multipart/form-data" id="editForm">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <!-- Basic Information -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Title -->
                                    <div>
                                        <label for="title" class="block text-sm font-medium text-gray-700">Game Title *</label>
                                        <input type="text" id="title" name="title" value="{{ old('title', $game->title) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Price -->
                                    <div>
                                        <label for="price" class="block text-sm font-medium text-gray-700">Price ($) *</label>
                                        <input type="number" id="price" name="price" step="0.01" value="{{ old('price', $game->price) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Developer -->
                                    <div>
                                        <label for="developer" class="block text-sm font-medium text-gray-700">Developer *</label>
                                        <input type="text" id="developer" name="developer" value="{{ old('developer', $game->developer) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Publisher -->
                                    <div>
                                        <label for="publisher" class="block text-sm font-medium text-gray-700">Publisher *</label>
                                        <input type="text" id="publisher" name="publisher" value="{{ old('publisher', $game->publisher) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Release Date -->
                                    <div>
                                        <label for="release_date" class="block text-sm font-medium text-gray-700">Release Date *</label>
                                        <input type="date" id="release_date" name="release_date" value="{{ old('release_date', $game->release_date->format('Y-m-d')) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Platform -->
                                    <div>
                                        <label for="platform" class="block text-sm font-medium text-gray-700">Platform *</label>
                                        <input type="text" id="platform" name="platform" value="{{ old('platform', $game->platform) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Genre -->
                                    <div>
                                        <label for="genre" class="block text-sm font-medium text-gray-700">Genre *</label>
                                        <input type="text" id="genre" name="genre" value="{{ old('genre', $game->genre) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    </div>

                                    <!-- Trailer URL -->
                                    <div>
                                        <label for="trailer_url" class="block text-sm font-medium text-gray-700">Trailer URL</label>
                                        <input type="url" id="trailer_url" name="trailer_url" value="{{ old('trailer_url', $game->trailer_url) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                            </div>

                            <!-- Image Section -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Game Image</h3>
                                
                                <!-- Current Image -->
                                @if($game->image)
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                                        <img src="{{ asset('storage/' . $game->image) }}" alt="Current image" 
                                             class="w-48 h-48 object-cover rounded-lg border border-gray-300">
                                    </div>
                                @endif

                                <!-- New Image -->
                                <div>
                                    <label for="image" class="block text-sm font-medium text-gray-700">Upload New Image</label>
                                    <input type="file" id="image" name="image" 
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                                    <p class="mt-1 text-sm text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>

                            <!-- Settings -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Settings</h3>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                               {{ old('is_featured', $game->is_featured) ? 'checked' : '' }} 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                                            Feature this game on homepage
                                        </label>
                                    </div>

                                    <div class="flex items-center">
                                        <input type="checkbox" id="is_active" name="is_active" value="1" 
                                               {{ old('is_active', $game->is_active) ? 'checked' : '' }} 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                            Make this game visible to users
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                                <textarea id="description" name="description" rows="5" 
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" required>{{ old('description', $game->description) }}</textarea>
                            </div>

                            <!-- System Requirements -->
                            <div>
                                <label for="system_requirements" class="block text-sm font-medium text-gray-700">System Requirements</label>
                                <textarea id="system_requirements" name="system_requirements" rows="4" 
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">{{ old('system_requirements', $game->system_requirements) }}</textarea>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                                <a href="{{ route('games.index') }}" 
                                   class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-6 rounded-md transition duration-200">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition duration-200">
                                    Update Game
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form submission debug
        document.getElementById('editForm').addEventListener('submit', function(e) {
            console.log('=== FORM SUBMISSION STARTED ===');
            console.log('Form action:', this.action);
            console.log('Form method:', this.method);
            console.log('Form data:', new FormData(this));
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = 'Updating...';
            submitBtn.disabled = true;
            
            // Re-enable after 3 seconds if still loading (safety)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    console.log('Form submission timeout');
                }
            }, 3000);
        });
    </script>
</x-app-layout>