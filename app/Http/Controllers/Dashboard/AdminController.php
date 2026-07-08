<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ormawa;
use App\Models\User;
use App\Models\Notification;
use App\Models\ActivityPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display Super Admin Dashboard.
     */
    public function index()
    {
        $stats = [
            'ormawas' => Ormawa::count(),
            'students' => User::where('role', 'student')->count(),
            'admins' => User::where('role', 'ormawa_admin')->count(),
        ];

        $recentUsers = User::orderBy('created_at', 'desc')->limit(5)->get();
        $ormawas = Ormawa::orderBy('name', 'asc')->get();

        return view('dashboard.admin.index', compact('stats', 'recentUsers', 'ormawas'));
    }

    /**
     * List all Ormawas for management.
     */
    public function ormawas()
    {
        $ormawas = Ormawa::orderBy('name', 'asc')->paginate(10);
        return view('dashboard.admin.ormawas', compact('ormawas'));
    }

    /**
     * Store a newly created Ormawa.
     */
    public function storeOrmawa(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ormawas,name',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'website' => 'nullable|string',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('ormawa_logos', 'public');
        }

        Ormawa::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category' => $request->category,
            'description' => $request->description,
            'logo' => $logoPath,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'website' => $request->website,
        ]);

        return redirect()->route('admin.ormawas')->with('success', 'Ormawa berhasil ditambahkan!');
    }

    /**
     * Update the specified Ormawa.
     */
    public function updateOrmawa(Request $request, Ormawa $ormawa)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ormawas,name,' . $ormawa->id,
            'category' => 'required|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'instagram' => 'nullable|string',
            'facebook' => 'nullable|string',
            'website' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category' => $request->category,
            'description' => $request->description,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'instagram' => $request->instagram,
            'facebook' => $request->facebook,
            'website' => $request->website,
        ];

        if ($request->hasFile('logo')) {
            if ($ormawa->logo) {
                Storage::disk('public')->delete($ormawa->logo);
            }
            $data['logo'] = $request->file('logo')->store('ormawa_logos', 'public');
        }

        $ormawa->update($data);

        return redirect()->route('admin.ormawas')->with('success', 'Ormawa berhasil diperbarui!');
    }

    /**
     * Delete the specified Ormawa.
     */
    public function destroyOrmawa(Ormawa $ormawa)
    {
        if ($ormawa->logo) {
            Storage::disk('public')->delete($ormawa->logo);
        }
        $ormawa->delete();

        return redirect()->route('admin.ormawas')->with('success', 'Ormawa berhasil dihapus!');
    }

    /**
     * List all users for role assignment.
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('nim', 'like', '%' . $search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $ormawas = Ormawa::orderBy('name', 'asc')->get();

        return view('dashboard.admin.users', compact('users', 'ormawas'));
    }

    /**
     * Update user role / ormawa assignment.
     */
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:super_admin,ormawa_admin,student',
            'ormawa_id' => 'nullable|exists:ormawas,id|required_if:role,ormawa_admin',
        ], [
            'ormawa_id.required_if' => 'Ormawa harus dipilih jika user berperan sebagai Ormawa Admin.',
        ]);

        $user->update([
            'role' => $request->role,
            'ormawa_id' => $request->role === 'ormawa_admin' ? $request->ormawa_id : null,
        ]);

        return redirect()->route('admin.users')->with('success', 'Role user ' . $user->name . ' berhasil diperbarui!');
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

        $postRoute = route('admin.broadcasts.store');
        $deleteRoute = route('admin.broadcasts.destroy');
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

        $routePrefix = 'admin';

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
            'processed_by' => Auth::id(), // wait, is Auth imported in AdminController? Let's check!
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
