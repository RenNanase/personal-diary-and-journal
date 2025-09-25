<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Manga;
use Illuminate\Support\Facades\Auth;

class MangaController extends Controller
{
      public function index ()
      {
        $manga = Manga::where('user_id', Auth::id())->get();
        return view('gallery.manga.index', compact('manga'));
      }

      public function create()
      {
        return view ('gallery.manga.create');
      }

      public function store(Request $request)
      {
          $request->validate([
              'title' => 'required|string',
              'rating' => 'nullable|string',
              'latest_chapter' => 'nullable|string',
              'current_chapter' => 'nullable|string',
              'sinopsis' => 'nullable|string',
              'comment' => 'nullable|string',
              'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
          ]);

          $data = [
              'user_id' => Auth::id(),
              'title' => $request->title,
              'rating' => $request->rating,
              'latest_chapter' => $request->latest_chapter,
              'current_chapter' => $request->current_chapter,
              'sinopsis' => $request->sinopsis,
              'comment' => $request->comment,
          ];

          // Handle picture upload
          if ($request->hasFile('picture')) {
              $data['picture'] = $request->file('picture')->store('manga_pictures', 'public');
          }

          Manga::create($data);

          return redirect()->route('gallery.manga.index')->with('success', 'Manga Saved!');
      }

}

