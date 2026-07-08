<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ormawa;
use App\Models\OrmawaMember;
use App\Models\Event;
use App\Models\Documentation;
use App\Models\OrmawaApplication;
use App\Models\Notification;
use App\Models\EventRegistration;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Transaction;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrmawaAdminController extends Controller
{
    /**
     * Get the Ormawa instance assigned to the current Ormawa Admin.
     */
    private function getAssignedOrmawa()
    {
        $ormawa = Auth::user()->ormawa;
        if (!$ormawa) {
            abort(403, 'Anda belum diasosiasikan dengan Ormawa manapun. Silakan hubungi Super Admin.');
        }
        return $ormawa;
    }

    /**
     * Display Ormawa Admin Dashboard.
     */
    public function index()
    {
        $ormawa = $this->getAssignedOrmawa();

        $stats = [
            'members' => $ormawa->members()->count(),
            'events' => $ormawa->events()->count(),
            'photos' => $ormawa->documentations()->count(),
        ];

        $recentEvents = $ormawa->events()->orderBy('created_at', 'desc')->limit(3)->get();
        $recentMembers = $ormawa->members()->orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard.ormawa.index', compact('ormawa', 'stats', 'recentEvents', 'recentMembers'));
    }

    /**
     * Update Ormawa profile details.
     */
    public function updateProfile(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'website' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['description', 'vision', 'mission', 'instagram', 'facebook', 'website']);

        if ($request->hasFile('logo')) {
            if ($ormawa->logo) {
                Storage::disk('public')->delete($ormawa->logo);
            }
            $data['logo'] = $request->file('logo')->store('ormawa_logos', 'public');
        }

        $ormawa->update($data);

        return redirect()->route('ormawa.dashboard')->with('success', 'Profil Ormawa berhasil diperbarui!');
    }

    /**
     * Manage Members of the Ormawa.
     */
    public function members()
    {
        $ormawa = $this->getAssignedOrmawa();
        $members = $ormawa->members()->orderBy('is_bph', 'desc')->orderBy('name', 'asc')->paginate(15);
        return view('dashboard.ormawa.members', compact('ormawa', 'members'));
    }

    /**
     * Store a new Member.
     */
    public function storeMember(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'is_bph' => 'required|boolean',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('member_avatars', 'public');
        }

        OrmawaMember::create([
            'ormawa_id' => $ormawa->id,
            'name' => $request->name,
            'position' => $request->position,
            'is_bph' => $request->is_bph,
            'avatar' => $avatarPath,
        ]);

        return redirect()->route('ormawa.members')->with('success', 'Anggota berhasil ditambahkan!');
    }

    /**
     * Update an existing Member.
     */
    public function updateMember(Request $request, OrmawaMember $member)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($member->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'is_bph' => 'required|boolean',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);

        $data = [
            'name' => $request->name,
            'position' => $request->position,
            'is_bph' => $request->is_bph,
        ];

        if ($request->hasFile('avatar')) {
            if ($member->avatar) {
                Storage::disk('public')->delete($member->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('member_avatars', 'public');
        }

        $member->update($data);

        return redirect()->route('ormawa.members')->with('success', 'Anggota berhasil diperbarui!');
    }

    /**
     * Delete a Member.
     */
    public function destroyMember(OrmawaMember $member)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($member->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        if ($member->avatar) {
            Storage::disk('public')->delete($member->avatar);
        }
        $member->delete();

        return redirect()->route('ormawa.members')->with('success', 'Anggota berhasil dihapus!');
    }

    /**
     * Manage Events.
     */
    public function events()
    {
        $ormawa = $this->getAssignedOrmawa();
        $events = $ormawa->events()->orderBy('start_date', 'desc')->paginate(10);
        return view('dashboard.ormawa.events', compact('ormawa', 'events'));
    }

    /**
     * Store a new Event.
     */
    public function storeEvent(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:upcoming,ongoing,completed',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('event_banners', 'public');
        }

        Event::create([
            'ormawa_id' => $ormawa->id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('ormawa.events')->with('success', 'Event berhasil ditambahkan!');
    }

    /**
     * Update an existing Event.
     */
    public function updateEvent(Request $request, Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:upcoming,ongoing,completed',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
        ];

        // Only update slug if title changed (adding a random string for uniqueness check safety)
        if ($event->title !== $request->title) {
            $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);
        }

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')->store('event_banners', 'public');
        }

        $event->update($data);

        return redirect()->route('ormawa.events')->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Delete an Event.
     */
    public function destroyEvent(Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        $event->delete();

        return redirect()->route('ormawa.events')->with('success', 'Event berhasil dihapus!');
    }

    /**
     * Manage Documentations/Gallery.
     */
    public function documentations()
    {
        $ormawa = $this->getAssignedOrmawa();
        $documentations = $ormawa->documentations()->orderBy('created_at', 'desc')->paginate(12);
        $events = $ormawa->events()->orderBy('title', 'asc')->get();
        return view('dashboard.ormawa.documentations', compact('ormawa', 'documentations', 'events'));
    }

    /**
     * Store a new Documentation photo.
     */
    public function storeDocumentation(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_id' => 'nullable|exists:events,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096', // allow up to 4MB for high-res doc photos
        ]);

        $imagePath = $request->file('image')->store('documentations', 'public');

        Documentation::create([
            'ormawa_id' => $ormawa->id,
            'event_id' => $request->event_id,
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('ormawa.documentations')->with('success', 'Dokumentasi berhasil ditambahkan!');
    }

    /**
     * Delete a Documentation photo.
     */
    public function destroyDocumentation(Documentation $documentation)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($documentation->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        Storage::disk('public')->delete($documentation->image_path);
        $documentation->delete();

        return redirect()->route('ormawa.documentations')->with('success', 'Dokumentasi berhasil dihapus!');
    }

    /**
     * Display the LPJ management page for Ormawa Admins.
     */
    public function lpjIndex()
    {
        $ormawa = $this->getAssignedOrmawa();
        
        // Get all completed events for this Ormawa
        $events = $ormawa->events()
            ->where('status', 'completed')
            ->orderBy('start_date', 'desc')
            ->paginate(10);
            
        return view('dashboard.ormawa.lpj', compact('ormawa', 'events'));
    }

    /**
     * Handle the upload/submission of an LPJ report.
     */
    public function uploadLpj(Request $request, Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'lpj_file' => 'required|file|mimes:pdf|max:5120', // Max 5MB PDF
            'actual_budget' => 'required|integer|min:0',
        ]);

        // Delete old LPJ file if exists
        if ($event->lpj_file) {
            Storage::disk('public')->delete($event->lpj_file);
        }

        $filePath = $request->file('lpj_file')->store('lpj_reports', 'public');

        $event->update([
            'lpj_file' => $filePath,
            'lpj_status' => 'pending',
            'actual_budget' => $request->actual_budget,
            'lpj_uploaded_at' => now(),
        ]);

        return redirect()->route('ormawa.lpj')->with('success', 'LPJ untuk kegiatan "' . $event->title . '" berhasil diunggah dan diajukan ke MPM.');
    }

    /**
     * Display the recruitment panel.
     */
    public function recruitmentIndex()
    {
        $ormawa = $this->getAssignedOrmawa();
        $applications = $ormawa->applications()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('dashboard.ormawa.recruitment', compact('ormawa', 'applications'));
    }

    /**
     * Update Ormawa recruitment status and requirements description.
     */
    public function updateRecruitmentSettings(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'recruitment_open' => 'required|boolean',
            'recruitment_description' => 'nullable|string|max:2000',
        ]);

        $ormawa->update([
            'recruitment_open' => $request->recruitment_open,
            'recruitment_description' => $request->recruitment_description,
        ]);

        return redirect()->route('ormawa.recruitment')->with('success', 'Pengaturan pendaftaran berhasil diperbarui!');
    }

    /**
     * Accept a student's application.
     */
    public function acceptApplication(OrmawaApplication $application)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($application->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        if ($application->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        // 1. Update application status
        $application->update(['status' => 'accepted']);

        // 2. Add user to members list if not already there
        $user = $application->user;
        $exists = OrmawaMember::where('ormawa_id', $ormawa->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$exists) {
            OrmawaMember::create([
                'ormawa_id' => $ormawa->id,
                'user_id' => $user->id,
                'name' => $user->name,
                'position' => 'Anggota',
                'is_bph' => false,
            ]);
        }

        // 3. Create a website notification for the student
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Pendaftaran Diterima 🎉',
            'message' => 'Selamat! Pendaftaran Anda di ' . $ormawa->name . ' telah diterima. Anda sekarang resmi menjadi anggota!',
            'is_read' => false,
        ]);

        return redirect()->route('ormawa.recruitment')->with('success', 'Pendaftaran mahasiswa berhasil diterima!');
    }

    /**
     * Reject a student's application.
     */
    public function rejectApplication(OrmawaApplication $application)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($application->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        if ($application->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        // 1. Update application status
        $application->update(['status' => 'rejected']);

        // 2. Create a website notification for the student
        $user = $application->user;
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Pendaftaran Ditolak',
            'message' => 'Mohon maaf, pendaftaran Anda di ' . $ormawa->name . ' belum dapat diterima pada periode ini. Tetap semangat!',
            'is_read' => false,
        ]);

        return redirect()->route('ormawa.recruitment')->with('success', 'Pendaftaran mahasiswa telah ditolak.');
    }

    /**
     * Display the event presence control page.
     */
    public function presenceIndex(Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        return view('dashboard.ormawa.presence', compact('ormawa', 'event'));
    }

    /**
     * Update/Generate presence code for the event.
     */
    public function updatePresenceCode(Request $request, Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'presence_active' => 'required|boolean',
            'presence_code' => 'required_if:presence_active,1|nullable|string|min:4|max:20',
            'presence_expires_at' => 'nullable|date',
        ]);

        $event->update([
            'presence_active' => $request->presence_active,
            'presence_code' => $request->presence_active ? strtoupper($request->presence_code) : null,
            'presence_expires_at' => $request->presence_active ? $request->presence_expires_at : null,
        ]);

        return redirect()->route('ormawa.events.presence', $event->id)
            ->with('success', 'Pengaturan kode kehadiran berhasil diperbarui!');
    }

    /**
     * List all registered participants and their attendance status.
     */
    public function eventParticipants(Event $event)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $registrations = $event->registrations()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('dashboard.ormawa.participants', compact('ormawa', 'event', 'registrations'));
    }

    /**
     * Toggle manual participant attendance status.
     */
    public function toggleParticipantAttendance(Request $request, Event $event, EventRegistration $registration)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($event->ormawa_id !== $ormawa->id || $registration->event_id !== $event->id) {
            abort(403);
        }

        if ($registration->status === 'attended') {
            // Toggle to registered (absent/not attended)
            $registration->update(['status' => 'registered']);
            
            // Delete associated certificate
            $registration->certificate()?->delete();

            return back()->with('success', 'Kehadiran peserta berhasil dibatalkan.');
        } else {
            // Toggle to attended
            $registration->update(['status' => 'attended']);

            // Create certificate
            $year = now()->year;
            $slug = strtoupper($ormawa->slug);
            $count = \App\Models\Certificate::whereHas('registration', function($q) use ($event) {
                $q->where('event_id', $event->id);
            })->count() + 1;
            $certCode = "CERT/{$slug}/{$year}/" . str_pad($count, 4, '0', STR_PAD_LEFT);
            
            while (\App\Models\Certificate::where('certificate_code', $certCode)->exists()) {
                $count++;
                $certCode = "CERT/{$slug}/{$year}/" . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
            
            $verificationHash = hash('sha256', $registration->id . '-' . time() . '-' . Str::random(10));

            \App\Models\Certificate::firstOrCreate([
                'event_registration_id' => $registration->id
            ], [
                'certificate_code' => $certCode,
                'verification_hash' => $verificationHash,
            ]);

            return back()->with('success', 'Kehadiran peserta berhasil dikonfirmasi dan sertifikat telah diterbitkan.');
        }
    }

    /**
     * Display elections list for this Ormawa.
     */
    public function electionsIndex()
    {
        $ormawa = $this->getAssignedOrmawa();
        $elections = $ormawa->elections()->orderBy('start_date', 'desc')->paginate(10);
        return view('dashboard.ormawa.elections.index', compact('ormawa', 'elections'));
    }

    /**
     * Store a new election.
     */
    public function storeElection(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:upcoming,active,completed',
        ]);

        $ormawa->elections()->create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
        ]);

        return redirect()->route('ormawa.elections.index')->with('success', 'Pemilu baru berhasil dibuat!');
    }

    /**
     * Update an election.
     */
    public function updateElection(Request $request, Election $election)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:upcoming,active,completed',
        ]);

        $election->update([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
        ]);

        return redirect()->route('ormawa.elections.index')->with('success', 'Pemilu berhasil diperbarui!');
    }

    /**
     * Delete an election.
     */
    public function destroyElection(Election $election)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $election->delete();

        return redirect()->route('ormawa.elections.index')->with('success', 'Pemilu berhasil dihapus!');
    }

    /**
     * Display candidates for the election.
     */
    public function candidatesIndex(Election $election)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $candidates = $election->candidates()->orderBy('nim', 'asc')->get();

        return view('dashboard.ormawa.elections.candidates', compact('ormawa', 'election', 'candidates'));
    }

    /**
     * Store a candidate.
     */
    public function storeCandidate(Request $request, Election $election)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'nullable|string|max:25',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'program_work' => 'nullable|string',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidate_photos', 'public');
        }

        $election->candidates()->create([
            'name' => $request->name,
            'nim' => $request->nim,
            'photo' => $photoPath,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'program_work' => $request->program_work,
        ]);

        return redirect()->route('ormawa.elections.candidates', $election->id)->with('success', 'Kandidat berhasil ditambahkan!');
    }

    /**
     * Update a candidate.
     */
    public function updateCandidate(Request $request, Election $election, Candidate $candidate)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id || $candidate->election_id !== $election->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'nullable|string|max:25',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'program_work' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'nim' => $request->nim,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'program_work' => $request->program_work,
        ];

        if ($request->hasFile('photo')) {
            if ($candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $data['photo'] = $request->file('photo')->store('candidate_photos', 'public');
        }

        $candidate->update($data);

        return redirect()->route('ormawa.elections.candidates', $election->id)->with('success', 'Kandidat berhasil diperbarui!');
    }

    /**
     * Delete a candidate.
     */
    public function destroyCandidate(Election $election, Candidate $candidate)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id || $candidate->election_id !== $election->id) {
            abort(403);
        }

        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }
        $candidate->delete();

        return redirect()->route('ormawa.elections.candidates', $election->id)->with('success', 'Kandidat berhasil dihapus!');
    }

    /**
     * Display results of the election.
     */
    public function electionResults(Election $election)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($election->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        $candidates = $election->candidates()->withCount('votes')->get();
        $totalVotes = $election->votes()->count();

        return view('dashboard.ormawa.elections.results', compact('ormawa', 'election', 'candidates', 'totalVotes'));
    }

    /**
     * Display the financial transparency / cash flow page.
     */
    public function financeIndex(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();
        
        $query = $ormawa->transactions();
        
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('description', 'like', '%' . $search . '%');
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }
        
        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        // Calculate totals
        $totalDebit = $ormawa->transactions()->where('type', 'debit')->sum('amount');
        $totalCredit = $ormawa->transactions()->where('type', 'credit')->sum('amount');
        $balance = $totalDebit - $totalCredit;
        
        return view('dashboard.ormawa.finance.index', compact('ormawa', 'transactions', 'totalDebit', 'totalCredit', 'balance'));
    }

    /**
     * Store a new transaction.
     */
    public function storeTransaction(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();
        
        $request->validate([
            'type' => 'required|in:debit,credit',
            'amount' => 'required|integer|min:1',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'receipt' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }
        
        $ormawa->transactions()->create([
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
            'receipt' => $receiptPath,
        ]);
        
        return redirect()->route('ormawa.finance.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    /**
     * Update an existing transaction.
     */
    public function updateTransaction(Request $request, Transaction $transaction)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($transaction->ormawa_id !== $ormawa->id) {
            abort(403);
        }
        
        $request->validate([
            'type' => 'required|in:debit,credit',
            'amount' => 'required|integer|min:1',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'receipt' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $data = [
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ];
        
        if ($request->hasFile('receipt')) {
            if ($transaction->receipt) {
                Storage::disk('public')->delete($transaction->receipt);
            }
            $data['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }
        
        $transaction->update($data);
        
        return redirect()->route('ormawa.finance.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Delete a transaction.
     */
    public function destroyTransaction(Transaction $transaction)
    {
        $ormawa = $this->getAssignedOrmawa();
        if ($transaction->ormawa_id !== $ormawa->id) {
            abort(403);
        }
        
        if ($transaction->receipt) {
            Storage::disk('public')->delete($transaction->receipt);
        }
        $transaction->delete();
        
        return redirect()->route('ormawa.finance.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    /**
     * Display E-Surat index for Ormawa Admin.
     */
    public function documentsIndex()
    {
        $ormawa = $this->getAssignedOrmawa();
        
        // Incoming requests (from Students to this Ormawa)
        $incomingRequests = DocumentRequest::where('ormawa_id', $ormawa->id)
            ->where('type', 'aktif_organisasi')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'incoming');
            
        // Outgoing requests (from this Ormawa to MPM)
        $outgoingRequests = DocumentRequest::where('ormawa_id', $ormawa->id)
            ->where('type', 'izin_kegiatan')
            ->with('processor')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'outgoing');
            
        return view('dashboard.ormawa.documents.index', compact('ormawa', 'incomingRequests', 'outgoingRequests'));
    }

    /**
     * Store a new document request to MPM.
     */
    public function storeDocumentRequest(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();
        
        $request->validate([
            'purpose' => 'required|string|max:255',
            'content' => 'required|string|max:2000',
        ]);
        
        DocumentRequest::create([
            'user_id' => Auth::id(),
            'ormawa_id' => $ormawa->id,
            'type' => 'izin_kegiatan',
            'purpose' => $request->purpose,
            'content' => $request->content,
            'status' => 'pending',
        ]);
        
        return redirect()->route('ormawa.documents.index')->with('success', 'Pengajuan surat kegiatan ke MPM berhasil dikirim!');
    }

    /**
     * Process (approve/reject) a student's document request.
     */
    public function processDocumentRequest(Request $request, DocumentRequest $documentRequest)
    {
        $ormawa = $this->getAssignedOrmawa();
        
        if ($documentRequest->ormawa_id !== $ormawa->id || $documentRequest->type !== 'aktif_organisasi') {
            abort(403);
        }
        
        if ($documentRequest->status !== 'pending') {
            return back()->with('error', 'Permohonan surat ini sudah diproses.');
        }
        
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'status_note' => 'required_if:status,rejected|nullable|string|max:1000',
            'signature' => 'required_if:status,approved|nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);
        
        $updateData = [
            'status' => $request->status,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ];
        
        if ($request->status === 'approved') {
            $path = $request->file('signature')->store('signatures', 'public');
            $updateData['signed_path'] = $path;
            
            Notification::create([
                'user_id' => $documentRequest->user_id,
                'title' => 'Surat Disetujui 📄',
                'message' => 'Permohonan surat keterangan aktif untuk "' . $documentRequest->purpose . '" telah disetujui. Silakan cetak surat di menu E-Surat.',
                'is_read' => false,
            ]);
            
            $msg = 'Permohonan surat berhasil disetujui!';
        } else {
            $updateData['status_note'] = $request->status_note;
            
            Notification::create([
                'user_id' => $documentRequest->user_id,
                'title' => 'Surat Ditolak ❌',
                'message' => 'Permohonan surat untuk "' . $documentRequest->purpose . '" ditolak dengan alasan: ' . $request->status_note,
                'is_read' => false,
            ]);
            
            $msg = 'Permohonan surat telah ditolak.';
        }
        
        $documentRequest->update($updateData);
        
        return redirect()->route('ormawa.documents.index')->with('success', $msg);
    }

    /**
     * Display unique broadcasts index.
     */
    public function broadcastsIndex()
    {
        $ormawa = $this->getAssignedOrmawa();
        $isBem = ($ormawa->category === 'BEM');

        $query = Notification::where('type', 'broadcast');
        if (!$isBem) {
            $query->where('category', 'organisasi');
        }

        $broadcasts = $query->select('title', 'message', 'category', 'ormawa_id', 'created_at')
            ->distinct()
            ->orderBy('created_at', 'desc')
            ->get();

        $postRoute = route('ormawa.broadcasts.store');
        $deleteRoute = route('ormawa.broadcasts.destroy');

        return view('dashboard.broadcasts.index', compact('broadcasts', 'postRoute', 'deleteRoute', 'isBem'));
    }

    /**
     * Send broadcast notification to all users.
     */
    public function sendBroadcast(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();
        $isBem = ($ormawa->category === 'BEM');

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category' => $isBem
                ? 'required|string|in:akademik,organisasi,beasiswa,perlombaan,lainnya'
                : 'required|string|in:organisasi',
        ]);

        $users = \App\Models\User::all();
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'ormawa_id' => $ormawa->id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => 'broadcast',
                'category' => $request->category,
                'is_read' => false,
            ]);
        }

        return redirect()->back()->with('success', 'Pengumuman / Broadcast berhasil dikirimkan ke seluruh mahasiswa.');
    }

    /**
     * Delete broadcast notification matching title and message.
     */
    public function deleteBroadcast(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();
        $isBem = ($ormawa->category === 'BEM');

        $request->validate([
            'title' => 'required|string',
            'message' => 'required|string',
        ]);

        $query = Notification::where('type', 'broadcast')
            ->where('title', $request->title)
            ->where('message', $request->message);

        // Check ownership first
        $isOwner = (clone $query)->where('ormawa_id', $ormawa->id)->exists();
        if (!$isOwner) {
            abort(403, 'Anda hanya dapat menghapus pengumuman yang dikirimkan oleh organisasi Anda sendiri.');
        }

        $query->where('ormawa_id', $ormawa->id);

        if (!$isBem) {
            $existsNonOrganisasi = (clone $query)->where('category', '!=', 'organisasi')->exists();
            if ($existsNonOrganisasi) {
                abort(403, 'Anda hanya dapat menghapus pengumuman dengan kategori Kegiatan Organisasi.');
            }
            $query->where('category', 'organisasi');
        }

        $query->delete();

        return redirect()->back()->with('success', 'Pengumuman / Broadcast berhasil ditarik/dihapus.');
    }
}
