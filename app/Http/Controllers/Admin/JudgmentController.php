<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Judgment;
use App\Models\Cases as CaseModel;
use Illuminate\Http\Request;

class JudgmentController extends Controller
{
    public function index()
    {
        $judgments = Judgment::with('case')->latest()->get();
        return view('admin.judgments.index', compact('judgments'));
    }

    public function create()
    {
        $cases = CaseModel::all();
        return view('admin.judgments.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required',
            'judgment_date' => 'required|date',
            'title' => 'required',
            'summary' => 'required'
        ]);

        Judgment::create($request->all());

        return redirect()->route('admin.judgments.index')
                         ->with('success', 'Judgment added successfully');
    }

    public function edit(Judgment $judgment)
    {
        $cases = CaseModel::all();
        return view('admin.judgments.edit', compact('judgment','cases'));
    }

    public function update(Request $request, Judgment $judgment)
    {
        $judgment->update($request->all());

        return redirect()->route('admin.judgments.index')
                         ->with('success', 'Judgment updated');
    }

    public function destroy(Judgment $judgment)
    {
        $judgment->delete();
        return back()->with('success','Judgment deleted');
    }
}
