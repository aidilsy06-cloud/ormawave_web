<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use App\Models\Event;
use App\Models\Documentation;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Show the application landing page.
     */
    public function index()
    {
        // Statistics
        $stats = [
            'ormawas' => Ormawa::count(),
            'events' => Event::count(),
            'students' => User::where('role', 'student')->count(),
            'photos' => Documentation::count(),
        ];

        // Featured Upcoming Events (limit to 3)
        $featuredEvents = Event::with('ormawa')
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->limit(3)
            ->get();

        // If not enough upcoming events, grab recent ones
        if ($featuredEvents->count() < 3) {
            $extraEvents = Event::with('ormawa')
                ->where('start_date', '<', now())
                ->orderBy('start_date', 'desc')
                ->limit(3 - $featuredEvents->count())
                ->get();
            $featuredEvents = $featuredEvents->merge($extraEvents);
        }

        // Latest Documentations
        $latestPhotos = Documentation::with('ormawa')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Sample list of Ormawa categories
        $categories = ['BEM', 'Himpunan', 'UKM'];

        // Brief list of Ormawas
        $featuredOrmawas = Ormawa::limit(4)->get();

        return view('home', compact('stats', 'featuredEvents', 'latestPhotos', 'categories', 'featuredOrmawas'));
    }
}
