<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourtJudge;
use App\Models\Judge;
use App\Models\Court;
use Illuminate\Http\Request;

class JudgeController extends Controller
{
    public function index()
    {
        $judges = Judge::with('courts')->paginate(10);
        $courts = Court::all();
        
        return view('admin.judges.index', compact('judges','courts'));
    }

    public function create()
    {
        $courts = Court::all();
        return view('admin.judges.create', compact('courts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'court_id' => 'required',
            'name' => 'required',
        ]);

        Judge::create($request->all());
        $judgeId = Judge::latest()->first()->id;
        CourtJudge::create([
            'case_id' => $request->court_id,
            'judge_id' => $judgeId,
        ]);
        
        return redirect()->route('admin.judges.index')->with('success', 'Judge added successfully.');
    }

    public function edit(Judge $judge)
    {
        $courts = Court::all();
        return view('admin.judges.edit', compact('judge', 'courts'));
    }

    public function update(Request $request, Judge $judge)
    {
        $request->validate([
            'court_id' => 'required',
            'name' => 'required',
        ]);

        $judge->update($request->all());
        return redirect()->route('admin.judges.index')->with('success', 'Judge updated successfully.');
    }

    public function destroy(Judge $judge)
    {
        $judge->delete();
        return redirect()->route('admin.judges.index')->with('success', 'Judge deleted.');
    }
}

