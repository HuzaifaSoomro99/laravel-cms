<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Team;
use App\Models\Counter;
use App\Models\MissionVision;

class AboutController extends Controller
{
    public function index()
    {
        $page = Page::where('title', 'About')
                    ->where('status', 1)
                    ->first();

        $teams = Team::where('status', 1)
                    ->orderBy('order')
                    ->get();

        $mission_visions = MissionVision::where('status', 1)->get();

        $counters = Counter::where('status', 1)
                    ->orderBy('order')
                    ->get();

        return view('pages.about', compact(
            'page',
            'teams',
            'mission_visions',
            'counters'
        ));
    }
}