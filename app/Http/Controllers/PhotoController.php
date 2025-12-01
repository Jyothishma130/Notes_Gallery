<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index()
    {
        $albums = auth()->user()->albums()->with('photos')->get();
        return view('photos.index', compact('albums'));
    }

    public function create()
    {
        $albums = auth()->user()->albums()->get();
        return view('photos.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'photo' => 'required|image|max:5120',
            'caption' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'album_id' => 'nullable|exists:albums,id',
        ]);

        $path = $request->file('photo')->store('photos', 'public');

        auth()->user()->photos()->create([
            'album_id' => $data['album_id'] ?? null,
            'file_path' => $path,
            'caption' => $data['caption'] ?? null,
            'category' => $data['category'] ?? null,
        ]);

        return redirect()->route('photos.index')->with('success', 'Photo uploaded.');
    }

    public function destroy(Photo $photo)
    {
        if ($photo->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        Storage::disk('public')->delete($photo->file_path);
        $photo->delete();

        return redirect()->route('photos.index')->with('success', 'Photo deleted.');
    }
}
