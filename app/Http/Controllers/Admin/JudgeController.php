<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\CourtJudge;
use App\Models\Judge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class JudgeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $judges = Judge::with('court')->select('judges.*');

            return datatables()->of($judges)
                ->addColumn('court_name', function ($row) {
                    return $row->court->name ?? '-';
                })
                ->addColumn('action', function ($row) {
                    return '
                    <a href="'.route('admin.judges.edit', Crypt::encrypt($row->id)).'" 
                        class="btn btn-warning btn-sm">Edit</a>

                    <button onclick="deleteJudge('.$row->id.')" 
                        class="btn btn-danger btn-sm">Delete</button>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.judges.index');
    }

    public function getByCourt($courtId)
    {
        $judges = Judge::where('court_id', $courtId)->get(['id', 'name']);

        return response()->json($judges);
    }

    public function create()
    {
        $courts = Court::all();

        return view('admin.judges.create', compact('courts'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'court_id' => 'required',
    //         'name' => 'required',
    //     ]);

    //     Judge::create($request->all());
    //     $judgeId = Judge::latest()->first()->id;
    //     CourtJudge::create([
    //         'court_id' => $request->court_id,
    //         'judge_id' => $judgeId,
    //     ]);

    //     return redirect()->route('admin.judges.index')->with('success', 'Judge added successfully.');
    // }
    public function store(Request $request)
    {
        $request->validate([
            'court_id' => 'required',
            'name' => 'required',
        ]);

        Judge::create($request->all());

        return redirect()->route('admin.judges.index')->with('success', 'Judge added successfully.');
    }

    public function edit($id)
    {
        $id=Crypt::decrypt($id);
        $judge = Judge::findOrFail($id);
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

        return view('admin.judges.index')->with('success', 'Judge Deleted successfully.');
    }
}
