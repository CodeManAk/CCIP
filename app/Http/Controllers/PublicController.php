<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cases;
use App\Models\Judgment;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function index()
    {
        $recentCases = Cases::orderBy('created_at', 'desc')->limit(6)->get();
        $recentJudgments = Judgment::orderBy('created_at', 'desc')->limit(6)->get();
        return view('public.index', compact('recentCases', 'recentJudgments'));
    }

    public function search(Request $request)
    {
        $q = $request->input('q');
        $cases = Cases::query()
            ->when($q, function($qBuilder) use ($q) {
                $qBuilder->where('case_number', 'like', "%{$q}%")
                         ->orWhere('title', 'like', "%{$q}%");
            })
            ->paginate(12);

        return view('public.search_results', compact('cases', 'q'));
    }

    public function caseShow($id)
    {
        $case = Cases::with(['parties', 'hearings', 'judgment'])->findOrFail($id);
        return view('public.case', compact('case'));
    }

    public function judgments()
    {
        $judgments = Judgment::orderBy('judgment_date', 'desc')->paginate(20);
        return view('public.judgments', compact('judgments'));
    }

    public function judgmentDownload($id)
    {
        // Rate limit: max 10 downloads per minute per IP
        $download = \Illuminate\Support\Facades\Cache::get('judgment_downloads_' . request()->ip(), 0);
        if ($download >= 10) {
            abort(429, 'Too many downloads. Please try again later.');
        }

        $judgment = Judgment::findOrFail($id);
        if (!$judgment->file_path || !Storage::disk('public')->exists($judgment->file_path)) {
            abort(404);
        }

        // Increment download counter (expire in 1 minute)
        \Illuminate\Support\Facades\Cache::put('judgment_downloads_' . request()->ip(), $download + 1, now()->addMinute());

        return response()->download(storage_path('app/public/' . $judgment->file_path));
    }
}
