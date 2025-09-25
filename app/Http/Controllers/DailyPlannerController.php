<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyPlanner;
use Illuminate\Support\Facades\Auth;

class DailyPlannerController extends Controller
{
      public function index ()
      {
        $planners = DailyPlanner::where('user_id', Auth::id())->orderBy('date')->get();
        return view('daily-planner.index', compact('planners'));
      }

      public function create()
      {
        return view ('daily-planner.create');
      }

      public function store (Request $request)
      {
        $request->validate([
         'date' => 'required | date',
         'tif' => 'nullable | string',
         'ryd' => 'nullable | string',
         'tst' => 'nullable | string',
         'stress_level' => 'nullable | string',
         'wht' => 'nullable | string',
         'tia' => 'nullable | string',
         'grateful_for' => 'nullable | string',
         'reflections' => 'nullable | string',
         'wmma' => 'nullable | string',
         'ta' => 'nullable | string',
         'silmt' => 'nullable | string',
        ]);

        DailyPlanner::create([
            'user_id' => Auth::id(),
            'date' => $request -> date,
            'tif' => $request -> tif,
            'ryd' => $request -> ryd,
            'tst' => $request -> tst,
            'stress_level' => $request -> stress_level,
            'wht' => $request -> wht,
            'tia' => $request -> tia,
            'grateful_for' => $request -> grateful_for,
            'reflections' => $request -> reflections,
            'wmma' => $request -> wmma,
            'ta' => $request -> ta,
            'silmt' => $request -> silmt,
        ]);

        return redirect()->route('daily-planner.index')->with('success', 'Daily Planner Saved !');
      }

}

