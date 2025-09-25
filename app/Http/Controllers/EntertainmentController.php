<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entertainment;
use Illuminate\Support\Facades\Auth;

class EntertainmentController extends Controller
{
      public function index ()
      {
        $entertainment = Entertainment::where('user_id', Auth::id())->get();
        return view('gallery.entertainment.index', compact('entertainment'));
      }

      public function create()
      {
        return view ('gallery.entertainment.create');
      }

      public function store(Request $request)
      {
          $request->validate([
              'title' => 'required|string',
              'type' => 'nullable|string',
              'status' => 'nullable|string',
              'rating' => 'nullable|string',
              'sinopsis' => 'nullable|string',
              'current_episode' => 'nullable|string',
              'total_episodes' => 'nullable|string',
              'platform' => 'nullable|string',
              'comment' => 'nullable|string',
              'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
              'started_at' => 'nullable|date',
              'finished_at' => 'nullable|date',

          ]);

          $data = [
              'user_id' => Auth::id(),
              'title' => $request->title,
              'type' => $request->type,
              'status' => $request->status,
              'rating' => $request->rating,
              'sinopsis' => $request->sinopsis,
              'current_episode' => $request->current_episode,
              'total_episodes' => $request->total_episodes,
              'platform' => $request->platform,
              'comment' => $request->comment,
              'picture' => $request->picture,
              'started_at' => $request->started_at,
              'finished_at' => $request->finished_at,
            ];

          // Handle picture upload
          if ($request->hasFile('picture')) {
              $data['picture'] = $request->file('picture')->store('entertainment_pictures', 'public');
          }

          Entertainment::create($data);

          return redirect()->route('gallery.entertainment.index')->with('success', 'Entertainment Saved!');
      }

}

