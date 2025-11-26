<?php

namespace App\Http\Controllers;

use App\Models\Reel;
use Illuminate\Http\Request;

class ReelController extends Controller
{
    /**
     * Display the main stories/reels page.
     */
    public function index()
    {
        // Fetch the initial batch of reels for the first page load
            $reels = Reel::where('is_active', true)
                     ->latest()
                     ->paginate(12); // Load 12 reels initially

        return view('pages.stories', compact('reels'));
    }

    /**
     * Fetch more reels for infinite scrolling (AJAX).
     */
    public function fetchReels(Request $request)
    {
        if ($request->ajax()) {
            $reels = Reel::where('is_active', true)
                         ->latest()
                         ->paginate(12); // Load the next 12 reels
            
            return view('partials._reel_card', compact('reels'))->render();
        }
        abort(404);
    }
}