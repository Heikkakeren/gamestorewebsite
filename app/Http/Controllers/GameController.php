<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::where('is_active', true);
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('developer', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%");
            });
        }
        
        // Filter by genre
        if ($request->has('genre') && $request->genre != 'all') {
            $query->where('genre', $request->genre);
        }
        
        $games = $query->latest()->get();
        $genres = Game::select('genre')->distinct()->pluck('genre');
        
        return view('games.index', compact('games', 'genres'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        // Debug request data
        \Log::info('Store method called with data:', $request->all());
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'developer' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'release_date' => 'required|date',
            'platform' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'trailer_url' => 'nullable|url',
            'system_requirements' => 'nullable|string',
            'is_featured' => 'boolean'
        ]);

        // Debug validated data
        \Log::info('Validated data:', $validated);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('game-images', 'public');
            \Log::info('Image stored at: ' . $validated['image']);
        }

        $validated['user_id'] = Auth::id();
        $validated['is_featured'] = $request->has('is_featured');

        $game = Game::create($validated);
        \Log::info('Game created with ID: ' . $game->id);

        return redirect()->route('games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function show(Game $game)
    {
        \Log::info('Show method called for game: ' . $game->id);
        return view('games.show', compact('game'));
    }

    public function edit(Game $game)
    {
        // Debug
        \Log::info('Edit method called for game: ' . $game->id);
        \Log::info('Current user ID: ' . Auth::id() . ', Game user ID: ' . $game->user_id);
        \Log::info('Is admin: ' . (Auth::user()->is_admin ? 'Yes' : 'No'));
        
        // Authorization - hanya pemilik game atau admin yang bisa edit
        if ($game->user_id !== Auth::id() && !Auth::user()->is_admin) {
            \Log::warning('Unauthorized edit attempt by user: ' . Auth::id());
            abort(403, 'Unauthorized action.');
        }
        
        \Log::info('Edit authorized, returning edit view');
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        // Debug
        \Log::info('Update method called for game: ' . $game->id);
        \Log::info('Request data:', $request->all());
        \Log::info('Current user ID: ' . Auth::id() . ', Game user ID: ' . $game->user_id);
        
        // Authorization
        if ($game->user_id !== Auth::id() && !Auth::user()->is_admin) {
            \Log::warning('Unauthorized update attempt by user: ' . Auth::id());
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'developer' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'release_date' => 'required|date',
            'platform' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'trailer_url' => 'nullable|url',
            'system_requirements' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        \Log::info('Validated update data:', $validated);

        // Handle image upload
        if ($request->hasFile('image')) {
            \Log::info('New image uploaded');
            // Delete old image if exists
            if ($game->image) {
                \Log::info('Deleting old image: ' . $game->image);
                Storage::disk('public')->delete($game->image);
            }
            // Store new image
            $validated['image'] = $request->file('image')->store('game-images', 'public');
            \Log::info('New image stored at: ' . $validated['image']);
        } else {
            \Log::info('No new image uploaded, keeping existing one');
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        \Log::info('Final update data:', $validated);

        $game->update($validated);
        \Log::info('Game updated successfully');

        return redirect()->route('games.index')->with('success', 'Game berhasil diperbarui!');
    }

    public function destroy(Game $game)
    {
        // Debug
        \Log::info('Delete method called for game: ' . $game->id);
        \Log::info('Current user ID: ' . Auth::id() . ', Game user ID: ' . $game->user_id);
        
        // Authorization
        if ($game->user_id !== Auth::id() && !Auth::user()->is_admin) {
            \Log::warning('Unauthorized delete attempt by user: ' . Auth::id());
            abort(403, 'Unauthorized action.');
        }

        // Hapus gambar jika ada
        if ($game->image) {
            \Log::info('Deleting game image: ' . $game->image);
            Storage::disk('public')->delete($game->image);
        }

        $game->delete();
        \Log::info('Game deleted successfully');

        return redirect()->route('games.index')->with('success', 'Game berhasil dihapus!');
    }
}