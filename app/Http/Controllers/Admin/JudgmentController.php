<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Judgment;
use App\Models\CaseModel;

class JudgmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $judgments = Judgment::orderBy('created_at', 'desc')->get();
        return view('admin.judgment.index', compact('judgments'));
    }

    /**
     * Show the form for creating a new resource.
     * If $id is provided it's the encrypted case id.
     */
    public function create($id = null)
    {
        $case = null;
        if ($id) {
            $case = CaseModel::findOrFail(decrypt($id));
        }
        return view('admin.judgment.create', compact('case', 'id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_id' => 'required|integer|exists:case_models,id',
            'judgment_date' => 'required|date',
            'title' => 'required|string',
            'summary' => 'required|string',
        ]);

        Judgment::create($validated);

        return redirect()->route('admin.judgment.index')
                         ->with('success', 'Judgment added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $judgment = Judgment::findOrFail($id);
        return view('admin.judgment.show', compact('judgment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $judgment = Judgment::findOrFail($id);
        $cases = CaseModel::all();
        return view('admin.judgment.edit', compact('judgment', 'cases'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'case_id' => 'required|integer|exists:case_models,id',
            'judgment_date' => 'required|date',
            'title' => 'required|string',
            'summary' => 'required|string',
        ]);

        $judgment = Judgment::findOrFail($id);
        $judgment->update($validated);

        return redirect()->route('admin.judgment.index')
                         ->with('success', 'Judgment updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $judgment = Judgment::findOrFail($id);
        $judgment->delete();

        return redirect()->route('admin.judgment.index')
                         ->with('success', 'Judgment deleted');
    }
}