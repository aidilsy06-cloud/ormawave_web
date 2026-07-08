<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ormawa;
use App\Models\OrmawaMember;
use App\Models\OrmawaApplication;
use App\Models\Notification;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrmawaAdminFeatureController extends Controller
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
     * List all members of the Ormawa.
     */
    public function getMembers()
    {
        $ormawa = $this->getAssignedOrmawa();
        $members = $ormawa->members()->orderBy('is_bph', 'desc')->orderBy('name', 'asc')->get();

        return response()->json([
            'members' => $members
        ]);
    }

    /**
     * Add a new member manually.
     */
    public function storeMember(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'is_bph' => 'required|in:true,false,1,0',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('member_avatars', 'public');
        }

        $member = OrmawaMember::create([
            'ormawa_id' => $ormawa->id,
            'name' => $request->name,
            'position' => $request->position,
            'is_bph' => filter_var($request->is_bph, FILTER_VALIDATE_BOOLEAN),
            'avatar' => $avatarPath,
        ]);

        return response()->json([
            'message' => 'Anggota berhasil ditambahkan!',
            'member' => $member
        ], 201);
    }

    /**
     * Update an existing member.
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
            'is_bph' => 'required|in:true,false,1,0',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'position' => $request->position,
            'is_bph' => filter_var($request->is_bph, FILTER_VALIDATE_BOOLEAN),
        ];

        if ($request->hasFile('avatar')) {
            if ($member->avatar) {
                Storage::disk('public')->delete($member->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('member_avatars', 'public');
        }

        $member->update($data);

        return response()->json([
            'message' => 'Anggota berhasil diperbarui!',
            'member' => $member
        ]);
    }

    /**
     * Delete a member.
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

        return response()->json([
            'message' => 'Anggota berhasil dihapus!'
        ]);
    }

    /**
     * Get recruitment settings and list of applications.
     */
    public function getRecruitmentData()
    {
        $ormawa = $this->getAssignedOrmawa();

        // Get applications for this Ormawa
        $applications = OrmawaApplication::where('ormawa_id', $ormawa->id)
            ->with('user')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 1 WHEN status = 'accepted' THEN 2 ELSE 3 END")
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'recruitment_open' => (bool)$ormawa->recruitment_open,
            'recruitment_description' => $ormawa->recruitment_description,
            'applications' => $applications
        ]);
    }

    /**
     * Update recruitment settings (open/close and requirements description).
     */
    public function updateRecruitmentSettings(Request $request)
    {
        $ormawa = $this->getAssignedOrmawa();

        $request->validate([
            'recruitment_open' => 'required|in:true,false,1,0',
            'recruitment_description' => 'nullable|string|max:2000',
        ]);

        $ormawa->update([
            'recruitment_open' => filter_var($request->recruitment_open, FILTER_VALIDATE_BOOLEAN),
            'recruitment_description' => $request->recruitment_description,
        ]);

        return response()->json([
            'message' => 'Pengaturan pendaftaran berhasil diperbarui!',
            'recruitment_open' => (bool)$ormawa->recruitment_open,
            'recruitment_description' => $ormawa->recruitment_description
        ]);
    }

    /**
     * Process recruitment application (accept/reject).
     */
    public function processApplication(Request $request, OrmawaApplication $application)
    {
        $ormawa = $this->getAssignedOrmawa();

        if ($application->ormawa_id !== $ormawa->id) {
            abort(403);
        }

        if ($application->status !== 'pending') {
            return response()->json(['message' => 'Pendaftaran ini sudah diproses.'], 400);
        }

        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $application->update(['status' => $request->status]);
        $user = $application->user;

        if ($request->status === 'accepted') {
            // Add user to members list if not already there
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

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pendaftaran Diterima 🎉',
                'message' => 'Selamat! Pendaftaran Anda di ' . $ormawa->name . ' telah diterima. Anda sekarang resmi menjadi anggota!',
                'is_read' => false,
            ]);

            $msg = 'Pendaftaran mahasiswa berhasil diterima!';
        } else {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pendaftaran Ditolak ❌',
                'message' => 'Mohon maaf, pendaftaran Anda di ' . $ormawa->name . ' belum dapat diterima pada periode ini. Tetap semangat!',
                'is_read' => false,
            ]);

            $msg = 'Pendaftaran mahasiswa telah ditolak.';
        }

        return response()->json([
            'message' => $msg,
            'application' => $application->fresh('user')
        ]);
    }

    /**
     * Get transactions, totals and balance for the assigned Ormawa.
     */
    public function getTransactions(Request $request)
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
            ->get();
            
        // Calculate totals
        $totalDebit = $ormawa->transactions()->where('type', 'debit')->sum('amount');
        $totalCredit = $ormawa->transactions()->where('type', 'credit')->sum('amount');
        $balance = $totalDebit - $totalCredit;
        
        // Map asset URLs for receipts
        $transactionsData = $transactions->map(function ($t) {
            return [
                'id' => $t->id,
                'ormawa_id' => $t->ormawa_id,
                'type' => $t->type,
                'amount' => $t->amount,
                'description' => $t->description,
                'transaction_date' => $t->transaction_date,
                'receipt' => $t->receipt,
                'receipt_url' => $t->receipt ? asset('storage/' . $t->receipt) : null,
                'created_at' => $t->created_at ? $t->created_at->toIso8601String() : null,
            ];
        });

        return response()->json([
            'total_debit' => (int)$totalDebit,
            'total_credit' => (int)$totalCredit,
            'balance' => (int)$balance,
            'transactions' => $transactionsData
        ]);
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
        
        $transaction = $ormawa->transactions()->create([
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
            'receipt' => $receiptPath,
        ]);
        
        return response()->json([
            'message' => 'Transaksi berhasil ditambahkan!',
            'transaction' => $transaction
        ], 201);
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
        
        return response()->json([
            'message' => 'Transaksi berhasil diperbarui!',
            'transaction' => $transaction
        ]);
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
        
        return response()->json([
            'message' => 'Transaksi berhasil dihapus!'
        ]);
    }
}
