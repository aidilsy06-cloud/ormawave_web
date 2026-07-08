<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Models\Ormawa;
use Illuminate\Http\Request;

class PublicDocumentationController extends Controller
{
    /**
     * Display a listing of the documentations.
     */
    public function index(Request $request)
    {
        $query = Documentation::with('ormawa');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('ormawa_id')) {
            $query->where('ormawa_id', $request->input('ormawa_id'));
        }

        $documentations = $query->orderBy('created_at', 'desc')->paginate(12);

        $ormawas = Ormawa::select('id', 'name')->orderBy('name', 'asc')->get();

        return view('documentations.index', compact('documentations', 'ormawas'));
    }
}
