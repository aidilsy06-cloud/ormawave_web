<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicEventController extends Controller
{
    /**
     * Display a listing of events.
     */
    public function index(Request $request)
    {
        $query = Event::with('ormawa');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('ormawa_id')) {
            $query->where('ormawa_id', $request->input('ormawa_id'));
        }

        $events = $query->orderBy('start_date', 'desc')->paginate(9);

        // Fetch list of ormawas for filtering dropdown
        $ormawas = \App\Models\Ormawa::select('id', 'name')->orderBy('name', 'asc')->get();

        return view('events.index', compact('events', 'ormawas'));
    }

    /**
     * Display the specified event.
     */
    public function show(string $slug)
    {
        $event = Event::with(['ormawa', 'registrations.user'])->where('slug', $slug)->firstOrFail();
        
        $isRegistered = false;
        $registrationStatus = null;

        if (Auth::check()) {
            $registration = EventRegistration::where('event_id', $event->id)
                ->where('user_id', Auth::id())
                ->first();
            
            if ($registration) {
                $isRegistered = true;
                $registrationStatus = $registration->status;
            }
        }

        // Count active registrations
        $participantsCount = $event->registrations()->where('status', 'registered')->count();

        // Get other upcoming events
        $otherEvents = Event::where('id', '!=', $event->id)
            ->where('start_date', '>=', now())
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'isRegistered', 'registrationStatus', 'participantsCount', 'otherEvents'));
    }

    /**
     * Register for the event.
     */
    public function register(Request $request, string $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mendaftar event.');
        }

        $user = Auth::user();
        if (!$user->isStudent()) {
            return back()->with('error', 'Hanya mahasiswa yang dapat mendaftar event.');
        }

        $event = Event::where('slug', $slug)->firstOrFail();

        // Check if event is already completed
        if ($event->end_date->isPast() || $event->status === 'completed') {
            return back()->with('error', 'Event ini sudah selesai dan pendaftaran telah ditutup.');
        }

        // Check if already registered
        $existing = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'registered') {
                return back()->with('info', 'Anda sudah terdaftar dalam event ini.');
            }
            
            // Re-register if cancelled
            $existing->update(['status' => 'registered']);
            return back()->with('success', 'Pendaftaran Anda berhasil diaktifkan kembali.');
        }

        EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => 'registered',
            'notes' => $request->input('notes'),
        ]);

        return back()->with('success', 'Selamat, Anda berhasil mendaftar untuk event ini!');
    }

    /**
     * Cancel registration for the event.
     */
    public function cancel(string $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $event = Event::where('slug', $slug)->firstOrFail();
        
        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($registration) {
            $registration->delete(); // delete or change status to cancelled
            return back()->with('success', 'Pendaftaran Anda untuk event ini telah dibatalkan.');
        }

        return back()->with('error', 'Pendaftaran tidak ditemukan.');
    }
}
