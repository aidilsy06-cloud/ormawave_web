<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use Illuminate\Http\Request;

use App\Models\OrmawaApplication;
use Illuminate\Support\Facades\Auth;

class PublicOrmawaController extends Controller
{
    /**
     * Display a listing of the Ormawas.
     */
    public function index(Request $request)
    {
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

        $ormawas = $query->orderBy('name', 'asc')->paginate(12);
        
        $categories = Ormawa::select('category')->distinct()->pluck('category');

        return view('ormawa.index', compact('ormawas', 'categories'));
    }

    /**
     * Display the specified Ormawa.
     */
    public function show(string $slug, Request $request)
    {
        $ormawa = Ormawa::where('slug', $slug)->firstOrFail();
        
        // Eager load data based on sections or load them directly
        $events = $ormawa->events()->orderBy('start_date', 'desc')->get();
        
        // Sort BPH members in structured hierarchy
        // Ketua first, then Wakil, Sekretaris, Bendahara, others
        $bph = $ormawa->bphMembers()
            ->orderByRaw("CASE 
                WHEN LOWER(position) LIKE '%ketua%' AND LOWER(position) NOT LIKE '%wakil%' THEN 1
                WHEN LOWER(position) LIKE '%wakil%' THEN 2
                WHEN LOWER(position) LIKE '%sekretaris%' THEN 3
                WHEN LOWER(position) LIKE '%bendahara%' THEN 4
                ELSE 5
            END")
            ->get();
            
        $members = $ormawa->regularMembers()->orderBy('name', 'asc')->get();
        
        $photos = $ormawa->documentations()->orderBy('created_at', 'desc')->get();
        
        // Selected tab
        $activeTab = $request->input('tab', 'about');

        // Finance Tab data loading
        $transactions = [];
        $totalDebit = 0;
        $totalCredit = 0;
        $balance = 0;
        
        if ($activeTab === 'finance') {
            $transactions = $ormawa->transactions()->orderBy('transaction_date', 'desc')->paginate(15);
            $totalDebit = $ormawa->transactions()->where('type', 'debit')->sum('amount');
            $totalCredit = $ormawa->transactions()->where('type', 'credit')->sum('amount');
            $balance = $totalDebit - $totalCredit;
        }

        // Check if student has applied
        $userApplication = null;
        if (Auth::check() && Auth::user()->isStudent()) {
            $userApplication = OrmawaApplication::where('ormawa_id', $ormawa->id)
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('ormawa.show', compact('ormawa', 'events', 'bph', 'members', 'photos', 'activeTab', 'userApplication', 'transactions', 'totalDebit', 'totalCredit', 'balance'));
    }

    /**
     * Handle student application submission.
     */
    public function apply(Request $request, string $slug)
    {
        $ormawa = Ormawa::where('slug', $slug)->firstOrFail();

        // 1. Verify recruitment is open
        if (!$ormawa->recruitment_open) {
            return back()->with('error', 'Pendaftaran untuk ormawa ini sedang ditutup.');
        }

        // 2. Verify role is student
        if (!Auth::check() || !Auth::user()->isStudent()) {
            return back()->with('error', 'Hanya mahasiswa yang dapat mendaftar.');
        }

        // 3. Verify student hasn't applied already
        $existing = OrmawaApplication::where('ormawa_id', $ormawa->id)
            ->where('user_id', Auth::id())
            ->first();
        if ($existing) {
            return back()->with('error', 'Anda sudah mendaftar ke ormawa ini sebelumnya.');
        }

        // 4. Validate input
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
            'notes' => 'nullable|string|max:1000',
        ]);

        // 5. Store file
        $path = $request->file('document')->store('recruitment_docs', 'public');

        // 6. Create application
        OrmawaApplication::create([
            'ormawa_id' => $ormawa->id,
            'user_id' => Auth::id(),
            'document_path' => $path,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('ormawa.show', ['slug' => $slug, 'tab' => 'recruitment'])
            ->with('success', 'Pendaftaran berhasil dikirim! Silakan pantau status pendaftaran di dashboard Anda.');
    }
}
