<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Notification;
use App\Models\OrmawaApplication;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\DocumentRequest;
use App\Models\ActivityPoint;
use App\Models\Ormawa;

class StudentFeatureController extends Controller
{
    /**
     * E-Voting: List elections for students.
     */
    public function elections()
    {
        $user = Auth::user();
        $elections = Election::with('ormawa')->orderBy('start_date', 'desc')->get();
        $votedElectionIds = Vote::where('user_id', $user->id)->pluck('election_id')->toArray();

        $data = $elections->map(function ($election) use ($votedElectionIds) {
            return [
                'id' => $election->id,
                'title' => $election->title,
                'description' => $election->description,
                'start_date' => $election->start_date->toIso8601String(),
                'end_date' => $election->end_date->toIso8601String(),
                'status' => $election->status, // 'active', 'completed', 'inactive'
                'ormawa' => [
                    'id' => $election->ormawa->id,
                    'name' => $election->ormawa->name,
                    'logo' => $election->ormawa->logo,
                ],
                'has_voted' => in_array($election->id, $votedElectionIds),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * E-Voting: Show detailed election with candidate listing or results.
     */
    public function election(Election $election)
    {
        $user = Auth::user();
        $election->load(['candidates', 'ormawa']);

        $hasVoted = Vote::where('election_id', $election->id)
            ->where('user_id', $user->id)
            ->exists();

        $isCompleted = $election->status === 'completed' || $election->end_date->isPast();

        $candidatesData = $election->candidates->map(function ($candidate) use ($isCompleted) {
            $data = [
                'id' => $candidate->id,
                'name' => $candidate->name,
                'photo' => $candidate->photo,
                'vision' => $candidate->vision,
                'mission' => $candidate->mission,
                'number' => $candidate->number,
            ];

            if ($isCompleted) {
                $data['votes_count'] = $candidate->votes()->count();
            }

            return $data;
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $election->id,
                'title' => $election->title,
                'description' => $election->description,
                'start_date' => $election->start_date->toIso8601String(),
                'end_date' => $election->end_date->toIso8601String(),
                'status' => $election->status,
                'has_voted' => $hasVoted,
                'is_completed' => $isCompleted,
                'total_votes' => $isCompleted ? $election->votes()->count() : null,
                'candidates' => $candidatesData,
                'ormawa' => [
                    'id' => $election->ormawa->id,
                    'name' => $election->ormawa->name,
                ]
            ]
        ]);
    }

    /**
     * E-Voting: Cast vote.
     */
    public function castVote(Request $request, Election $election)
    {
        $user = Auth::user();

        if ($election->status !== 'active' || now()->lt($election->start_date) || now()->gt($election->end_date)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pemilu ini sedang tidak aktif atau waktu pemilihan belum dimulai/telah berakhir.'
            ], 400);
        }

        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $candidate = Candidate::where('id', $request->candidate_id)
            ->where('election_id', $election->id)
            ->first();

        if (!$candidate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kandidat tidak valid untuk pemilihan ini.'
            ], 400);
        }

        $alreadyVoted = Vote::where('election_id', $election->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyVoted) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah menyalurkan hak suara Anda pada pemilihan ini.'
            ], 400);
        }

        Vote::create([
            'election_id' => $election->id,
            'candidate_id' => $request->candidate_id,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Hak suara Anda berhasil disalurkan! Terima kasih atas partisipasi Anda.'
        ]);
    }

    /**
     * E-Surat: Get document requests list & joined ormawas.
     */
    public function documents()
    {
        $user = Auth::user();
        
        $requests = DocumentRequest::where('user_id', $user->id)
            ->with(['ormawa', 'processor'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $memberships = $user->memberships()->with('ormawa')->get();
        $joinedOrmawas = $memberships->pluck('ormawa')->filter()->map(function ($ormawa) {
            return [
                'id' => $ormawa->id,
                'name' => $ormawa->name,
                'logo' => $ormawa->logo,
            ];
        });

        $requestsData = $requests->map(function ($req) {
            return [
                'id' => $req->id,
                'ormawa_name' => $req->ormawa->name,
                'ormawa_logo' => $req->ormawa->logo,
                'type' => $req->type,
                'purpose' => $req->purpose,
                'content' => $req->content,
                'status' => $req->status,
                'created_at' => $req->created_at->toIso8601String(),
                'processed_at' => $req->processed_at ? $req->processed_at->toIso8601String() : null,
                'note' => $req->note,
                'download_url' => $req->status === 'approved' ? route('documents.print', $req->id) : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'requests' => $requestsData,
                'joined_ormawas' => $joinedOrmawas
            ]
        ]);
    }

    /**
     * E-Surat: Store new document request.
     */
    public function storeDocument(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'ormawa_id' => 'required|exists:ormawas,id',
            'purpose' => 'required|string|max:255',
            'content' => 'nullable|string|max:1000',
        ]);
        
        $isMember = $user->memberships()
            ->where('ormawa_id', $request->ormawa_id)
            ->exists();
            
        if (!$isMember) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda hanya dapat mengajukan Surat Keterangan Aktif pada organisasi tempat Anda terdaftar sebagai pengurus/anggota.'
            ], 400);
        }
        
        $doc = DocumentRequest::create([
            'user_id' => $user->id,
            'ormawa_id' => $request->ormawa_id,
            'type' => 'aktif_organisasi',
            'purpose' => $request->purpose,
            'content' => $request->content ?? 'Pengajuan Surat Keterangan Aktif Organisasi',
            'status' => 'pending',
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Permohonan surat berhasil diajukan! Harap tunggu persetujuan dari Admin Ormawa.',
            'data' => [
                'id' => $doc->id,
                'status' => $doc->status,
            ]
        ], 201);
    }

    /**
     * Activity Points: List claims & approved points.
     */
    public function points()
    {
        $user = Auth::user();
        $claims = $user->activityPoints()->orderBy('created_at', 'desc')->get();
        $totalPoints = $user->totalApprovedPoints();

        $claimsData = $claims->map(function ($claim) {
            return [
                'id' => $claim->id,
                'title' => $claim->title,
                'category' => $claim->category,
                'points' => $claim->points,
                'proof_url' => asset('storage/' . $claim->proof_path),
                'status' => $claim->status,
                'created_at' => $claim->created_at->toIso8601String(),
                'note' => $claim->note,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'claims' => $claimsData,
                'total_approved_points' => $totalPoints,
            ]
        ]);
    }

    /**
     * Activity Points: Submit point claim.
     */
    public function storePoint(Request $request)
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

        $claim = ActivityPoint::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'points' => $points,
            'proof_path' => $proofPath,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Klaim poin keaktifan berhasil diajukan! Menunggu audit dari MPM.',
            'data' => [
                'id' => $claim->id,
                'points' => $claim->points,
                'status' => $claim->status,
            ]
        ], 201);
    }

    /**
     * View user's joined organizations.
     */
    public function myOrganizations()
    {
        $user = Auth::user();
        $memberships = $user->memberships()->with('ormawa')->get();

        $data = $memberships->map(function ($membership) {
            $ormawa = $membership->ormawa;
            return [
                'id' => $membership->id,
                'role' => $membership->role ?? 'Anggota',
                'joined_at' => $membership->created_at->toIso8601String(),
                'ormawa' => [
                    'id' => $ormawa->id,
                    'name' => $ormawa->name,
                    'logo' => $ormawa->logo,
                    'slug' => $ormawa->slug,
                ]
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * View user's recruitment applications.
     */
    public function applications()
    {
        $user = Auth::user();
        $applications = $user->applications()->with('ormawa')->orderBy('created_at', 'desc')->get();

        $data = $applications->map(function ($app) {
            return [
                'id' => $app->id,
                'status' => $app->status, // 'pending', 'accepted', 'rejected'
                'created_at' => $app->created_at->toIso8601String(),
                'note' => $app->note,
                'ormawa' => [
                    'id' => $app->ormawa->id,
                    'name' => $app->ormawa->name,
                    'logo' => $app->ormawa->logo,
                ]
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Get all Ormawas with membership status for the current user.
     */
    public function ormawas(Request $request)
    {
        $user = Auth::user();
        $query = Ormawa::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $ormawas = $query->orderBy('name', 'asc')->get();

        // Get user's memberships and applications to determine status
        $memberships = $user->memberships->pluck('ormawa_id')->toArray();
        $applications = $user->applications->pluck('status', 'ormawa_id')->toArray();

        $data = $ormawas->map(function ($ormawa) use ($memberships, $applications) {
            $status = null;
            if (in_array($ormawa->id, $memberships)) {
                $status = 'approved';
            } elseif (array_key_exists($ormawa->id, $applications)) {
                $status = $applications[$ormawa->id];
            }

            return [
                'id' => $ormawa->id,
                'name' => $ormawa->name,
                'logo' => $ormawa->logo ? asset('storage/' . $ormawa->logo) : null,
                'description' => $ormawa->description,
                'vision' => $ormawa->vision,
                'mission' => $ormawa->mission,
                'structure' => $ormawa->structure,
                'contact' => $ormawa->contact,
                'member_status' => $status,
                'recruitment_open' => (bool)$ormawa->recruitment_open,
                'recruitment_description' => $ormawa->recruitment_description,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Get detail of a specific Ormawa.
     */
    public function ormawaDetail(Ormawa $ormawa)
    {
        $user = Auth::user();

        $isMember = $user->memberships()->where('ormawa_id', $ormawa->id)->exists();
        $application = $user->applications()->where('ormawa_id', $ormawa->id)->first();

        $status = null;
        if ($isMember) {
            $status = 'approved';
        } elseif ($application) {
            $status = $application->status;
        }

        $data = [
            'id' => $ormawa->id,
            'name' => $ormawa->name,
            'logo' => $ormawa->logo ? asset('storage/' . $ormawa->logo) : null,
            'description' => $ormawa->description,
            'vision' => $ormawa->vision,
            'mission' => $ormawa->mission,
            'structure' => $ormawa->structure,
            'contact' => $ormawa->contact,
            'member_status' => $status,
            'recruitment_open' => (bool)$ormawa->recruitment_open,
            'recruitment_description' => $ormawa->recruitment_description,
        ];

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Register / apply to an Ormawa.
     */
    public function registerOrmawa(Request $request, Ormawa $ormawa)
    {
        $user = Auth::user();

        // 1. Verify recruitment is open
        if (!$ormawa->recruitment_open) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pendaftaran untuk ormawa ini sedang ditutup.'
            ], 400);
        }

        // 2. Verify user is not already a member or pending
        $isMember = $user->memberships()->where('ormawa_id', $ormawa->id)->exists();
        $existingApp = $user->applications()->where('ormawa_id', $ormawa->id)->first();

        if ($isMember) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah menjadi anggota resmi organisasi ini.'
            ], 400);
        }

        if ($existingApp && $existingApp->status === 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pendaftaran Anda sebelumnya sedang dalam proses verifikasi.'
            ], 400);
        }

        // Handle document path (use placeholder if not uploaded)
        $path = 'recruitment_docs/mobile_placeholder.pdf';
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('recruitment_docs', 'public');
        }

        // Update or create application
        if ($existingApp) {
            $existingApp->update([
                'document_path' => $path,
                'notes' => $request->input('notes', 'Mendaftar via Aplikasi Mobile'),
                'status' => 'pending',
            ]);
        } else {
            OrmawaApplication::create([
                'ormawa_id' => $ormawa->id,
                'user_id' => $user->id,
                'document_path' => $path,
                'notes' => $request->input('notes', 'Mendaftar via Aplikasi Mobile'),
                'status' => 'pending',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil diajukan! Menunggu verifikasi pengurus.'
        ]);
    }

    /**
     * Get transparency finance transactions of an Ormawa.
     */
    public function ormawaFinance(Ormawa $ormawa)
    {
        $transactions = $ormawa->transactions()
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Calculate totals
        $totalDebit = $ormawa->transactions()->where('type', 'debit')->sum('amount');
        $totalCredit = $ormawa->transactions()->where('type', 'credit')->sum('amount');
        $balance = $totalDebit - $totalCredit;
        
        $transactionsData = $transactions->map(function ($t) {
            return [
                'id' => $t->id,
                'ormawa_id' => $t->ormawa_id,
                'type' => $t->type,
                'amount' => $t->amount,
                'description' => $t->description,
                'transaction_date' => $t->transaction_date,
                'receipt_url' => $t->receipt ? asset('storage/' . $t->receipt) : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_debit' => (int)$totalDebit,
                'total_credit' => (int)$totalCredit,
                'balance' => (int)$balance,
                'transactions' => $transactionsData
            ]
        ]);
    }
}
