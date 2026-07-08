<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

use App\Models\Notification;
use App\Models\OrmawaApplication;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\DocumentRequest;
use App\Models\ActivityPoint;

class StudentController extends Controller
{
    /**
     * Display Student Dashboard (profile and event registrations).
     */
    public function index()
    {
        $user = Auth::user();
        $registrations = $user->registrations()->with('event.ormawa')->orderBy('created_at', 'desc')->get();
        $notifications = $user->notifications()->orderBy('created_at', 'desc')->get();

        return view('dashboard.student.index', compact('user', 'registrations', 'notifications'));
    }

    /**
     * Show Student profile edit form.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.student.profile', compact('user'));
    }

    /**
     * Update Student profile details.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20', 'unique:users,nim,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'required_with:new_password'],
            'new_password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $data = [
            'name' => $request->name,
            'nim' => $request->nim,
            'phone' => $request->phone,
            'email' => $request->email,
        ];

        // Handle password change if filled
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Password saat ini yang Anda masukkan salah.',
                ]);
            }
            $data['password'] = Hash::make($request->new_password);
        }

        $user->update($data);

        return redirect()->route('student.profile')->with('success', 'Profil Anda berhasil diperbarui!');
    }

    /**
     * Display the student's applications.
     */
    public function applications()
    {
        $user = Auth::user();
        $applications = $user->applications()->with('ormawa')->orderBy('created_at', 'desc')->get();
        return view('dashboard.student.applications', compact('user', 'applications'));
    }

    /**
     * Mark a single notification as read.
     */
    public function readNotification(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notifikasi berhasil ditandai telah dibaca.');
    }

    /**
     * Mark all notifications of the user as read.
     */
    public function readAllNotifications()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi berhasil ditandai telah dibaca.');
    }

    /**
     * Display the student's joined organizations.
     */
    public function myOrganizations()
    {
        $user = Auth::user();
        $memberships = $user->memberships()->with('ormawa')->get();
        return view('dashboard.student.my_organizations', compact('user', 'memberships'));
    }

    /**
     * Submit presence code for an event.
     */
    public function submitPresence(Request $request, \App\Models\Event $event)
    {
        $request->validate([
            'presence_code' => 'required|string',
        ]);

        if (!$event->presence_active || !$event->presence_code) {
            return back()->with('error', 'Kode kehadiran untuk event ini tidak aktif.');
        }

        if ($event->presence_expires_at && $event->presence_expires_at->isPast()) {
            return back()->with('error', 'Kode kehadiran untuk event ini telah kedaluwarsa.');
        }

        if (strtoupper($request->presence_code) !== strtoupper($event->presence_code)) {
            return back()->withErrors(['presence_code' => 'Kode kehadiran yang Anda masukkan salah.']);
        }

        // Find registration
        $registration = \App\Models\EventRegistration::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$registration) {
            return back()->with('error', 'Anda tidak terdaftar dalam event ini.');
        }

        if ($registration->status === 'attended') {
            return back()->with('info', 'Anda sudah melakukan presensi.');
        }

        // Mark attended
        $registration->update(['status' => 'attended']);

        // Auto create certificate
        $ormawa = $event->ormawa;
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
        
        $verificationHash = hash('sha256', $registration->id . '-' . time() . '-' . \Illuminate\Support\Str::random(10));

        \App\Models\Certificate::firstOrCreate([
            'event_registration_id' => $registration->id
        ], [
            'certificate_code' => $certCode,
            'verification_hash' => $verificationHash,
        ]);

        return back()->with('success', 'Presensi berhasil diverifikasi! E-Sertifikat Anda telah diterbitkan.');
    }

    /**
     * View/Print the E-Certificate.
     */
    public function viewCertificate(\App\Models\EventRegistration $registration)
    {
        if ($registration->user_id !== Auth::id()) {
            abort(403);
        }

        if ($registration->status !== 'attended') {
            return redirect()->route('dashboard.student')->with('error', 'Anda belum dikonfirmasi hadir untuk event ini.');
        }

        $certificate = $registration->certificate;
        if (!$certificate) {
            // Auto-generate if missing for some reason
            $event = $registration->event;
            $ormawa = $event->ormawa;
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
            
            $verificationHash = hash('sha256', $registration->id . '-' . time() . '-' . \Illuminate\Support\Str::random(10));

            $certificate = \App\Models\Certificate::firstOrCreate([
                'event_registration_id' => $registration->id
            ], [
                'certificate_code' => $certCode,
                'verification_hash' => $verificationHash,
            ]);
        }

        return view('dashboard.student.certificate', compact('registration', 'certificate'));
    }

    /**
     * Display the list of elections for students.
     */
    public function electionsIndex()
    {
        $user = Auth::user();
        
        $elections = Election::with('ormawa')->orderBy('start_date', 'desc')->paginate(10);
        
        $votedElectionIds = Vote::where('user_id', $user->id)->pluck('election_id')->toArray();

        return view('dashboard.student.elections.index', compact('elections', 'votedElectionIds'));
    }

    /**
     * Display a specific election's voting/details page.
     */
    public function electionShow(Election $election)
    {
        $user = Auth::user();
        
        $election->load(['candidates', 'ormawa']);
        
        $hasVoted = Vote::where('election_id', $election->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($election->status === 'completed' || $election->end_date->isPast()) {
            $candidates = $election->candidates()->withCount('votes')->get();
            $totalVotes = $election->votes()->count();
            return view('dashboard.student.elections.results', compact('election', 'candidates', 'totalVotes', 'hasVoted'));
        }

        return view('dashboard.student.elections.show', compact('election', 'hasVoted'));
    }

    /**
     * Cast vote for a candidate.
     */
    public function castVote(Request $request, Election $election)
    {
        $user = Auth::user();

        if ($election->status !== 'active') {
            return back()->with('error', 'Pemilu ini sedang tidak aktif atau belum dimulai.');
        }

        if (now()->lt($election->start_date) || now()->gt($election->end_date)) {
            return back()->with('error', 'Waktu pemilihan belum dimulai atau sudah berakhir.');
        }

        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $candidate = Candidate::where('id', $request->candidate_id)
            ->where('election_id', $election->id)
            ->first();

        if (!$candidate) {
            return back()->with('error', 'Kandidat tidak valid untuk pemilihan ini.');
        }

        $alreadyVoted = Vote::where('election_id', $election->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyVoted) {
            return back()->with('error', 'Anda sudah menyalurkan hak suara Anda pada pemilihan ini.');
        }

        Vote::create([
            'election_id' => $election->id,
            'candidate_id' => $request->candidate_id,
            'user_id' => $user->id,
        ]);

        return redirect()->route('student.elections.show', $election->id)->with('success', 'Hak suara Anda berhasil disalurkan! Terima kasih atas partisipasi Anda.');
    }

    /**
     * Display the document requests page for students.
     */
    public function documentsIndex()
    {
        $user = Auth::user();
        
        $requests = DocumentRequest::where('user_id', $user->id)
            ->with(['ormawa', 'processor'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        // Get Ormawas the student is joined in
        $memberships = $user->memberships()->with('ormawa')->get();
        $joinedOrmawas = $memberships->pluck('ormawa')->filter();
        
        return view('dashboard.student.documents.index', compact('requests', 'joinedOrmawas'));
    }

    /**
     * Store a new student document request.
     */
    public function storeDocumentRequest(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'ormawa_id' => 'required|exists:ormawas,id',
            'purpose' => 'required|string|max:255',
            'content' => 'nullable|string|max:1000',
        ]);
        
        // Verify student is actually a member of the selected ormawa
        $isMember = $user->memberships()
            ->where('ormawa_id', $request->ormawa_id)
            ->exists();
            
        if (!$isMember) {
            return back()->with('error', 'Anda hanya dapat mengajukan Surat Keterangan Aktif pada organisasi tempat Anda terdaftar sebagai pengurus/anggota.');
        }
        
        DocumentRequest::create([
            'user_id' => $user->id,
            'ormawa_id' => $request->ormawa_id,
            'type' => 'aktif_organisasi',
            'purpose' => $request->purpose,
            'content' => $request->content ?? 'Pengajuan Surat Keterangan Aktif Organisasi',
            'status' => 'pending',
        ]);
        
        return redirect()->route('student.documents.index')->with('success', 'Permohonan surat berhasil diajukan! Harap tunggu persetujuan dari Admin Ormawa.');
    }

    /**
     * Display student activity points and claim form.
     */
    public function pointsIndex()
    {
        $user = Auth::user();
        $claims = $user->activityPoints()->orderBy('created_at', 'desc')->paginate(10);
        $totalPoints = $user->totalApprovedPoints();

        return view('dashboard.student.points.index', compact('user', 'claims', 'totalPoints'));
    }

    /**
     * Store student point claim submission.
     */
    public function storePointClaim(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:pengurus,kepanitiaan,seminar,pelatihan,prestasi',
            'proof' => 'required|file|mimes:pdf,png,jpg,jpeg|max:2048',
        ]);

        $pointsMatrix = [
            'pengurus' => 20,
            'kepanitiaan' => 15,
            'seminar' => 5,
            'pelatihan' => 10,
            'prestasi' => 25,
        ];

        $points = $pointsMatrix[$request->category] ?? 0;

        $proofPath = $request->file('proof')->store('proofs', 'public');

        ActivityPoint::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'points' => $points,
            'proof_path' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Klaim poin keaktifan berhasil diajukan! Menunggu audit dari MPM.');
    }
}
