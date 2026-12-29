<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function index(): View
    {
        return view('photos', ['photos' => Photo::latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:80',
            'photo' => 'required|image|mimes:jpg,png,webp|max:1024',      // in KB
        ]);
        $path = $request->file('photo')->store('photos', 'public');
        Photo::create(['title' => $data['title'], 'path' => $path]);
        return to_route('photos')->with('message', 'The photo is stored.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $photo->delete();
        Storage::disk('public')->delete($photo->path);
        return to_route('photos')->with('message', 'The photo is deleted.');
    }
}
