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
    $judgments = Judgment::orderBy('created_at', 'desc')->get();
    return view('admin.judgment.index', compact('judgments'));
}


    public function create($id)
    {
        $case = CaseModel::findOrFail(decrypt($id));
        return view('admin.judgment.create', compact('case','id'));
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

        return redirect()->route('admin.judgment.index')
                         ->with('success', 'Judgment added successfully');
    }

    public function edit(Judgment $judgment)
    {
        $cases = CaseModel::all();
        return view('admin.judgment.edit', compact('judgment','cases'));
    }

    public function update(Request $request, Judgment $judgment)
    {
        $judgment->update($request->all());

        return redirect()->route('admin.judgment.index')
                         ->with('success', 'Judgment updated');
    }

    public function destroy(Judgment $judgment)
    {
        $judgment->delete();
        return back()->with('success','Judgment deleted');
    }
}
