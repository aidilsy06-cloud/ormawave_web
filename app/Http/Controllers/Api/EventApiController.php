<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ormawa;
use App\Models\Notification;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventApiController extends Controller
{
    /**
     * Helper to get Ormawa assigned to logged-in user.
     */
    private function getAssignedOrmawa()
    {
        $user = Auth::user();
        if (!$user || ($user->role !== 'ormawa_admin' && $user->role !== 'super_admin')) {
            abort(403, 'Unauthorized. Hanya pengurus Ormawa yang dapat mengakses fitur ini.');
        }

        $ormawa = $user->ormawa;
        if (!$ormawa) {
            abort(403, 'Anda belum diasosiasikan dengan Ormawa manapun.');
        }

        return $ormawa;
    }

    /**
     * Get all events.
     */
    public function index(Request $request)
    {
        $query = Event::with('ormawa');

        if ($request->filled('ormawa_id')) {
            $query->where('ormawa_id', $request->ormawa_id);
        }

        $events = $query->orderBy('start_date', 'desc')->get();

        $data = $events->map(function ($event) {
            return [
                'id' => $event->id,
                'ormawa_id' => $event->ormawa_id,
                'ormawa_name' => $event->ormawa ? $event->ormawa->name : '',
                'title' => $event->title,
                'description' => $event->description,
                'location' => $event->location,
                'date' => $event->start_date ? $event->start_date->toIso8601String() : null,
                'poster' => $event->image ? asset('storage/' . $event->image) : null,
                'presence_code' => $event->presence_code,
                'lpj_file' => $event->lpj_file ? asset('storage/' . $event->lpj_file) : null,
                'lpj_status' => $event->lpj_status ?? 'none',
                'lpj_note' => $event->lpj_note,
                'lpj_uploaded_at' => $event->lpj_uploaded_at ? $event->lpj_uploaded_at->toIso8601String() : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Create a new event.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ormawa_id' => 'required|exists:ormawas,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'presence_code' => 'required|string|max:50',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('poster')) {
            $imagePath = $request->file('poster')->store('event_images', 'public');
        }

        $event = Event::create([
            'ormawa_id' => $request->ormawa_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => $request->date,
            'end_date' => $request->date,
            'image' => $imagePath,
            'presence_code' => $request->presence_code,
            'presence_active' => true,
            'status' => 'upcoming',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kegiatan berhasil dibuat!',
            'data' => $event
        ], 201);
    }

    /**
     * Update presence code of an event.
     */
    public function updatePresenceCode(Request $request, Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'presence_code' => 'required|string|max:50',
        ]);

        $event->update([
            'presence_code' => $request->presence_code
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kode presensi berhasil diperbarui!',
            'presence_code' => $event->presence_code
        ]);
    }

    /**
     * Submit presence for a student.
     */
    public function submitPresence(Request $request, Event $event)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        if (strtoupper($request->code) !== strtoupper($event->presence_code)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode presensi salah.'
            ], 400);
        }

        $user = Auth::user();
        $registration = EventRegistration::updateOrCreate(
            ['event_id' => $event->id, 'user_id' => $user->id],
            ['status' => 'attended', 'attended_at' => now()]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Presensi berhasil dicatat!',
            'data' => $registration
        ]);
    }

    /**
     * Get presence report.
     */
    public function getPresenceReport(Event $event)
    {
        $registrations = EventRegistration::with('user')
            ->where('event_id', $event->id)
            ->where('status', 'attended')
            ->get();

        $data = $registrations->map(function ($reg) {
            return [
                'id' => $reg->id,
                'user_id' => $reg->user_id,
                'name' => $reg->user ? $reg->user->name : '',
                'nim' => $reg->user ? $reg->user->nim : '-',
                'status' => $reg->status,
                'attended_at' => $reg->attended_at ? $reg->attended_at->toIso8601String() : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Submit/Upload LPJ document for an event.
     */
    public function uploadLpj(Request $request, Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'lpj_file' => 'required|file|mimes:pdf|max:5120',
        ]);

        if ($event->lpj_file) {
            Storage::disk('public')->delete($event->lpj_file);
        }

        $filePath = $request->file('lpj_file')->store('lpj_reports', 'public');

        $event->update([
            'lpj_file' => $filePath,
            'lpj_status' => 'pending',
            'lpj_uploaded_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'LPJ berhasil diajukan ke MPM!',
            'lpj_file' => asset('storage/' . $filePath),
            'lpj_status' => 'pending'
        ]);
    }

    /**
     * Get all announcements.
     */
    public function announcements()
    {
        $broadcasts = Notification::where('type', 'broadcast')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $broadcasts->map(function ($b) {
            $ormawaName = 'Sistem';
            if ($b->ormawa_id) {
                $o = Ormawa::find($b->ormawa_id);
                if ($o) {
                    $ormawaName = $o->name;
                }
            }
            return [
                'id' => $b->id,
                'ormawa_id' => $b->ormawa_id ?? 0,
                'ormawa_name' => $ormawaName,
                'title' => $b->title,
                'content' => $b->message,
                'created_at' => $b->created_at ? $b->created_at->toIso8601String() : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Create/Store an announcement (as a broadcast notification to all students).
     */
    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'ormawa_id' => 'required|exists:ormawas,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $users = User::all();
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'message' => $request->content,
                'type' => 'broadcast',
                'category' => 'organisasi',
                'ormawa_id' => $request->ormawa_id,
                'is_read' => false,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pengumuman berhasil diterbitkan!',
        ], 201);
    }
}
