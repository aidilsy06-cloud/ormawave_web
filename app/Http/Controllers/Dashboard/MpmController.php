<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\DocumentRequest;
use App\Models\Notification;
use App\Models\ActivityPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MpmController extends Controller
{
    /**
     * Display the MPM audit dashboard listing completed events and their LPJ status.
     */
    public function index()
    {
        // Get completed events, prioritized by pending LPJ approvals
        $events = Event::with('ormawa')
            ->where('status', 'completed')
            ->orderByRaw("CASE 
                WHEN lpj_status = 'pending' THEN 1 
                WHEN lpj_status = 'rejected' THEN 2 
                WHEN lpj_status = 'approved' THEN 3 
                ELSE 4 
            END")
            ->orderByDesc('lpj_uploaded_at')
            ->paginate(10);

        // Stats summary
        $stats = [
            'total_completed' => Event::where('status', 'completed')->count(),
            'pending_count' => Event::where('status', 'completed')->where('lpj_status', 'pending')->count(),
            'approved_count' => Event::where('status', 'completed')->where('lpj_status', 'approved')->count(),
            'rejected_count' => Event::where('status', 'completed')->where('lpj_status', 'rejected')->count(),
        ];

        return view('dashboard.mpm.index', compact('events', 'stats'));
    }

    /**
     * Approve an LPJ submission.
     */
    public function approveLpj(Event $event)
    {
        if ($event->lpj_status !== 'pending') {
            return redirect()->back()->with('error', 'LPJ tidak sedang dalam status menunggu persetujuan.');
        }

        $event->update([
            'lpj_status' => 'approved',
            'lpj_note' => null,
        ]);

        return redirect()->route('dashboard.mpm')->with('success', 'LPJ untuk kegiatan "' . $event->title . '" berhasil disetujui.');
    }

    /**
     * Reject an LPJ submission and request revisions.
     */
    public function rejectLpj(Request $request, Event $event)
    {
        if ($event->lpj_status !== 'pending') {
            return redirect()->back()->with('error', 'LPJ tidak sedang dalam status menunggu persetujuan.');
        }

        $request->validate([
            'lpj_note' => 'required|string|max:1000',
        ]);

        $event->update([
            'lpj_status' => 'rejected',
            'lpj_note' => $request->lpj_note,
        ]);

        return redirect()->route('dashboard.mpm')->with('success', 'LPJ untuk kegiatan "' . $event->title . '" ditolak dan dikembalikan untuk revisi.');
    }

    /**
     * Display the document requests index for MPM.
     */
    public function documentsIndex()
    {
        $requests = DocumentRequest::where('type', 'izin_kegiatan')
            ->with(['ormawa', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('dashboard.mpm.documents.index', compact('requests'));
    }

    /**
     * Process (approve/reject) an Ormawa's document request to MPM.
     */
    public function processDocumentRequest(Request $request, DocumentRequest $documentRequest)
    {
        if ($documentRequest->type !== 'izin_kegiatan') {
            abort(403);
        }
        
        if ($documentRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan surat ini sudah diproses.');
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
                'title' => 'Surat Kegiatan Disetujui 📄',
                'message' => 'Pengajuan surat kegiatan "' . $documentRequest->purpose . '" telah disetujui oleh MPM. Silakan cetak di menu E-Surat.',
                'is_read' => false,
            ]);
            
            $msg = 'Pengajuan surat berhasil disetujui!';
        } else {
            $updateData['status_note'] = $request->status_note;
            
            Notification::create([
                'user_id' => $documentRequest->user_id,
                'title' => 'Surat Kegiatan Ditolak ❌',
                'message' => 'Pengajuan surat kegiatan "' . $documentRequest->purpose . '" ditolak oleh MPM dengan alasan: ' . $request->status_note,
                'is_read' => false,
            ]);
            
            $msg = 'Pengajuan surat telah ditolak.';
        }
        
        $documentRequest->update($updateData);
        
        return redirect()->route('mpm.documents.index')->with('success', $msg);
    }

    /**
     * Display unique broadcasts index.
     */
    public function broadcastsIndex()
    {
        $broadcasts = Notification::where('type', 'broadcast')
            ->select('title', 'message', 'category', 'ormawa_id', 'created_at')
            ->distinct()
            ->orderBy('created_at', 'desc')
            ->get();

        $postRoute = route('mpm.broadcasts.store');
        $deleteRoute = route('mpm.broadcasts.destroy');
        $isBem = true;

        return view('dashboard.broadcasts.index', compact('broadcasts', 'postRoute', 'deleteRoute', 'isBem'));
    }

    /**
     * Send broadcast notification to all users.
     */
    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category' => 'required|string|in:akademik,organisasi,beasiswa,perlombaan,lainnya',
        ]);

        $users = \App\Models\User::all();
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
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
        $request->validate([
            'title' => 'required|string',
            'message' => 'required|string',
        ]);

        Notification::where('type', 'broadcast')
            ->where('title', $request->title)
            ->where('message', $request->message)
            ->delete();

        return redirect()->back()->with('success', 'Pengumuman / Broadcast berhasil ditarik/dihapus.');
    }

    /**
     * Display activity points audit dashboard.
     */
    public function pointsIndex()
    {
        $pendingClaims = ActivityPoint::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        $processedClaims = ActivityPoint::where('status', '!=', 'pending')
            ->with(['user', 'processor'])
            ->orderBy('processed_at', 'desc')
            ->paginate(15);

        $routePrefix = 'mpm';

        return view('dashboard.points.audit', compact('pendingClaims', 'processedClaims', 'routePrefix'));
    }

    /**
     * Process (approve/reject) a student's point claim.
     */
    public function processPointClaim(Request $request, ActivityPoint $activityPoint)
    {
        if ($activityPoint->status !== 'pending') {
            return back()->with('error', 'Klaim poin ini sudah diproses.');
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'status_note' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $activityPoint->update([
            'status' => $request->status,
            'status_note' => $request->status_note,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        // Send a notification to the student
        $statusText = $request->status === 'approved' ? 'DISETUJUI ✅' : 'DITOLAK ❌';
        $msgText = $request->status === 'approved' 
            ? 'Klaim poin keaktifan Anda untuk "' . $activityPoint->title . '" sebesar ' . $activityPoint->points . ' poin telah disetujui.'
            : 'Klaim poin keaktifan Anda untuk "' . $activityPoint->title . '" ditolak. Alasan: ' . $request->status_note;

        Notification::create([
            'user_id' => $activityPoint->user_id,
            'title' => 'Klaim Poin Keaktifan ' . $statusText,
            'message' => $msgText,
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Klaim poin keaktifan berhasil diproses.');
    }
}
