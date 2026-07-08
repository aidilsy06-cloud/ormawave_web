<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\DocumentRequest;
use App\Models\Notification;
use App\Models\ActivityPoint;
use App\Models\User;
use App\Models\Ormawa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MpmFeatureController extends Controller
{
    /**
     * Check if user is MPM or Super Admin.
     */
    private function checkAuthorization()
    {
        $user = Auth::user();
        if (!$user || ($user->role !== 'mpm' && $user->role !== 'super_admin')) {
            abort(403, 'Unauthorized. Hanya MPM atau Super Admin yang dapat mengakses fitur ini.');
        }
    }

    /**
     * Get completed events for LPJ audit.
     */
    public function getLpjEvents()
    {
        $this->checkAuthorization();

        $events = Event::with('ormawa')
            ->where('status', 'completed')
            ->orderByRaw("CASE 
                WHEN lpj_status = 'pending' THEN 1 
                WHEN lpj_status = 'rejected' THEN 2 
                WHEN lpj_status = 'approved' THEN 3 
                ELSE 4 
            END")
            ->orderByDesc('lpj_uploaded_at')
            ->get();

        return response()->json([
            'events' => $events
        ]);
    }

    /**
     * Process LPJ (approve or reject).
     */
    public function processLpj(Request $request, Event $event)
    {
        $this->checkAuthorization();

        if ($event->lpj_status !== 'pending') {
            return response()->json([
                'message' => 'LPJ tidak sedang dalam status menunggu persetujuan.'
            ], 400);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'lpj_note' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        if ($request->status === 'approved') {
            $event->update([
                'lpj_status' => 'approved',
                'lpj_note' => null,
            ]);
            $msg = 'LPJ berhasil disetujui.';
        } else {
            $event->update([
                'lpj_status' => 'rejected',
                'lpj_note' => $request->lpj_note,
            ]);
            $msg = 'LPJ ditolak and dikembalikan untuk revisi.';
        }

        return response()->json([
            'message' => $msg,
            'event' => $event->fresh('ormawa')
        ]);
    }

    /**
     * Get document requests for audit (type: izin_kegiatan).
     */
    public function getDocumentRequests()
    {
        $this->checkAuthorization();

        $requests = DocumentRequest::where('type', 'izin_kegiatan')
            ->with(['ormawa', 'user'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 1 WHEN status = 'rejected' THEN 2 ELSE 3 END")
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'requests' => $requests
        ]);
    }

    /**
     * Process document request (approve/reject).
     */
    public function processDocumentRequest(Request $request, DocumentRequest $documentRequest)
    {
        $this->checkAuthorization();

        if ($documentRequest->type !== 'izin_kegiatan') {
            return response()->json(['message' => 'Tipe pengajuan tidak sesuai.'], 400);
        }

        if ($documentRequest->status !== 'pending') {
            return response()->json(['message' => 'Pengajuan surat ini sudah diproses.'], 400);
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

        return response()->json([
            'message' => $msg,
            'document_request' => $documentRequest->fresh(['ormawa', 'user'])
        ]);
    }

    /**
     * Get activity points claims for audit.
     */
    public function getPointClaims()
    {
        $this->checkAuthorization();

        $pendingClaims = ActivityPoint::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        $processedClaims = ActivityPoint::where('status', '!=', 'pending')
            ->with(['user', 'processor'])
            ->orderByDesc('processed_at')
            ->get();

        return response()->json([
            'pending' => $pendingClaims,
            'processed' => $processedClaims
        ]);
    }

    /**
     * Process point claim (approve/reject).
     */
    public function processPointClaim(Request $request, ActivityPoint $activityPoint)
    {
        $this->checkAuthorization();

        if ($activityPoint->status !== 'pending') {
            return response()->json(['message' => 'Klaim poin ini sudah diproses.'], 400);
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

        return response()->json([
            'message' => 'Klaim poin keaktifan berhasil diproses.',
            'claim' => $activityPoint->fresh(['user', 'processor'])
        ]);
    }

    /**
     * Get distinct broadcast notifications.
     */
    public function getBroadcasts()
    {
        $this->checkAuthorization();

        $broadcasts = Notification::where('type', 'broadcast')
            ->select('title', 'message', 'category', 'ormawa_id', 'created_at')
            ->distinct()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'broadcasts' => $broadcasts
        ]);
    }

    /**
     * Create/Send broadcast notification to all users.
     */
    public function sendBroadcast(Request $request)
    {
        $this->checkAuthorization();

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category' => 'required|string|in:akademik,organisasi,beasiswa,perlombaan,lainnya',
        ]);

        $users = User::all();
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

        return response()->json([
            'message' => 'Pengumuman / Broadcast berhasil dikirimkan ke seluruh mahasiswa.'
        ]);
    }

    /**
     * Delete/pull broadcast matching title and message.
     */
    public function deleteBroadcast(Request $request)
    {
        $this->checkAuthorization();

        $request->validate([
            'title' => 'required|string',
            'message' => 'required|string',
        ]);

        Notification::where('type', 'broadcast')
            ->where('title', $request->title)
            ->where('message', $request->message)
            ->delete();

        return response()->json([
            'message' => 'Pengumuman / Broadcast berhasil ditarik/dihapus.'
        ]);
    }

    /**
     * Get all Ormawa list.
     */
    public function getOrmawas()
    {
        $this->checkAuthorization();
        return response()->json([
            'ormawas' => Ormawa::orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Store new Ormawa.
     */
    public function storeOrmawa(Request $request)
    {
        $this->checkAuthorization();
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:ormawas,code|max:50',
            'type' => 'required|string|in:bem,mpm,ukm,himpunan',
            'description' => 'required|string',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'contact' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('ormawa_logos', 'public');
        }

        $ormawa = Ormawa::create([
            'name' => $request->name,
            'code' => $request->code,
            'type' => $request->type,
            'description' => $request->description,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'contact' => $request->contact,
            'logo' => $logoPath ? 'storage/' . $logoPath : null,
            'is_open_recruitment' => false,
        ]);

        return response()->json([
            'message' => 'Organisasi berhasil ditambahkan.',
            'ormawa' => $ormawa
        ]);
    }

    /**
     * Update Ormawa.
     */
    public function updateOrmawa(Request $request, Ormawa $ormawa)
    {
        $this->checkAuthorization();
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:ormawas,code,' . $ormawa->id,
            'type' => 'required|string|in:bem,mpm,ukm,himpunan',
            'description' => 'required|string',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'contact' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'code' => $request->code,
            'type' => $request->type,
            'description' => $request->description,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'contact' => $request->contact,
        ];

        if ($request->hasFile('logo')) {
            if ($ormawa->logo && strpos($ormawa->logo, 'storage/') !== false) {
                Storage::disk('public')->delete(str_replace('storage/', '', $ormawa->logo));
            }
            $logoPath = $request->file('logo')->store('ormawa_logos', 'public');
            $data['logo'] = 'storage/' . $logoPath;
        }

        $ormawa->update($data);

        return response()->json([
            'message' => 'Organisasi berhasil diperbarui.',
            'ormawa' => $ormawa
        ]);
    }

    /**
     * Delete Ormawa.
     */
    public function deleteOrmawa(Ormawa $ormawa)
    {
        $this->checkAuthorization();
        if ($ormawa->logo && strpos($ormawa->logo, 'storage/') !== false) {
            Storage::disk('public')->delete(str_replace('storage/', '', $ormawa->logo));
        }
        $ormawa->delete();

        return response()->json([
            'message' => 'Organisasi berhasil dihapus.'
        ]);
    }

    /**
     * Get all users list.
     */
    public function getUsers()
    {
        $this->checkAuthorization();
        return response()->json([
            'users' => User::orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Store new User.
     */
    public function storeUser(Request $request)
    {
        $this->checkAuthorization();
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|unique:users,nim|max:50',
            'email' => 'required|string|email|unique:users,email|max:255',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:student,ormawa_admin,mpm,super_admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'Pengguna berhasil ditambahkan.',
            'user' => $user
        ]);
    }

    /**
     * Update User.
     */
    public function updateUser(Request $request, User $user)
    {
        $this->checkAuthorization();
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:50|unique:users,nim,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|string|in:student,ormawa_admin,mpm,super_admin',
        ]);

        $data = [
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Pengguna berhasil diperbarui.',
            'user' => $user
        ]);
    }

    /**
     * Delete User.
     */
    public function deleteUser(User $user)
    {
        $this->checkAuthorization();
        if ($user->id === Auth::id()) {
            return response()->json(['message' => 'Anda tidak dapat menghapus akun Anda sendiri.'], 400);
        }
        $user->delete();

        return response()->json([
            'message' => 'Pengguna berhasil dihapus.'
        ]);
    }
}
