<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = auth()->user()->albums()->with('photos')->get();
        return view('albums.index', compact('albums'));
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        auth()->user()->albums()->create([
            'name' => $request->name
        ]);

        return redirect()->route('albums.index')->with('success', 'Album created.');
    }

    public function destroy(Album $album)
    {
        if ($album->user_id !== auth()->id()) {
            abort(403);
        }

        foreach ($album->photos as $photo) {
            \Storage::disk('public')->delete($photo->file_path);
        }

        $album->delete();

        return redirect()->route('albums.index')->with('success', 'Album deleted.');
    }
}
