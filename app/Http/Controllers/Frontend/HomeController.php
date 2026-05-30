<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Service;
use App\Models\Post;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Counter;

class HomeController extends Controller
{
public function index()
{
    $banner = Banner::where('page_name', 'home')
                    ->where('status', 1)
                    ->latest()
                    ->first();

    $services = Service::where('status', 1)->get();

    $posts = Post::latest()->take(3)->get();

    $teams = Team::where('status', 1)->orderBy('order')->get();

    $testimonials = Testimonial::where('status', 1)->get();

    $counters = Counter::where('status', 1)->orderBy('order')->get();

    return view('pages.index', compact(
        'banner',
        'services',
        'posts',
        'teams',
        'testimonials',
        'counters'
    ));
}
}


