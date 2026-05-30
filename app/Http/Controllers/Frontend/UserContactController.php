<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Contact;
use App\Models\Setting;
use App\Models\Counter;

class UserContactController extends Controller
{
    public function index()
    {
        $page = Page::where('title', 'Contact')
                    ->where('status', 1)
                    ->first();

        $counters = Counter::latest()->get();

        return view('pages.contact', compact(
            'page',
            'counters'
        ));
    }

}