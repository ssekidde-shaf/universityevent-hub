<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $events = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->get();

        return view('home', compact('events'));
    }

    public function about()
    {
        return view('about');
    }
}
