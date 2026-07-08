<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect authenticated users to their specific dashboards based on role.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return redirect()->route('dashboard.admin');
        } elseif ($user->isOrmawaAdmin()) {
            return redirect()->route('dashboard.ormawa');
        } elseif ($user->role === 'mpm') {
            return redirect()->route('dashboard.mpm');
        } else {
            return redirect()->route('dashboard.student');
        }
    }

    /**
     * View and print a specific document request letter if authorized.
     */
    public function printDocument(\App\Models\DocumentRequest $documentRequest)
    {
        $user = Auth::user();

        // Role-based authorization check
        $authorized = false;

        if ($user->isSuperAdmin()) {
            $authorized = true;
        } elseif ($user->role === 'mpm') {
            $authorized = true;
        } elseif ($user->isOrmawaAdmin() && $user->ormawa_id === $documentRequest->ormawa_id) {
            $authorized = true;
        } elseif ($documentRequest->user_id === $user->id) {
            $authorized = true;
        }

        if (!$authorized) {
            abort(403, 'Anda tidak memiliki akses untuk melihat dokumen ini.');
        }

        return view('dashboard.documents.print', compact('documentRequest'));
    }
}
