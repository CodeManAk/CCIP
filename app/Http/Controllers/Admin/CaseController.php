<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use App\Models\CaseType;
use App\Models\Court;
use App\Models\Hearing;
use App\Models\Judge;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;

class CaseController extends Controller
{
    /** ------------------------------------------------------------
     *  DATATABLES
     * ------------------------------------------------------------ */
    public function data(Request $request)
    {
        $query = Cases::with('caseType')
            ->select('cases.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('case_type', function ($row) {
                return $row->caseType->type_name ?? 'N/A';
            })
            ->addColumn('action', function ($row) {
                return '
                    <a href="'.route('admin.case.view', Crypt::encrypt($row->id)).'"
                        class="btn btn-info btn-sm">View</a>

                    <a href="'.route('admin.cases.edit', Crypt::encrypt($row->id)).'"
                        class="btn btn-warning btn-sm">Edit</a>
                ';
            })
            ->filterColumn('case_type', function ($query, $keyword) {
                $query->whereHas('caseType', function ($q) use ($keyword) {
                    $q->where('type_name', 'LIKE', "%$keyword%");
                });
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /** ------------------------------------------------------------
     *  INDEX
     * ------------------------------------------------------------ */
    public function index()
    {
        return view('admin.cases.index');
    }

    /** ------------------------------------------------------------
     *  CREATE
     * ------------------------------------------------------------ */
    public function create()
    {
        $caseTypes = CaseType::all();
        $courts = Court::all(); // IMPORTANT FOR DROPDOWN

        return view('admin.cases.create', compact('caseTypes', 'courts'));
    }

    //show added by km
    public function show($id)
{
    try {
        $id = Crypt::decrypt($id);
    } catch (\Exception $e) {
        // ID is already normal integer, so ignore decrypt
    }

    $case = Cases::with(['caseType','judges.court','parties','hearings'])->findOrFail($id);

    return view('admin.cases.show', compact('case'));
}






    /** ------------------------------------------------------------
     *  STORE
     * ------------------------------------------------------------ */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'case_number' => 'required|unique:cases,case_number',
            'title' => 'required|string|max:255',
            'case_type_id' => 'required|exists:case_types,id',
            'year' => 'required|integer',
            'filing_date' => 'required|date',
            'status' => 'required|in:pending,disposed',
            'isPublic' => 'required|in:on,off',
            'description' => 'nullable|string',

            'court_id' => 'required|exists:courts,id',
            'judge_ids' => 'required|array',
        ]);

        // CREATE CASE
        $case = Cases::create($request->except('_token', 'judge_ids'));

        // SAVE PIVOT
        foreach ($request->judge_ids as $judgeId) {
            $case->judges()->attach($judgeId, [
                'court_id' => $request->court_id,
            ]);
        }

        return redirect()->route('admin.cases.index')
            ->with('success', 'Case added successfully');
    }

    /** ------------------------------------------------------------
     *  EDIT PAGE
     * ------------------------------------------------------------ */
    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $case = Cases::findOrFail($id);
        $caseTypes = CaseType::all();
        $courts = Court::all();
        $judges = Judge::where('court_id', $case->judges->first()->pivot->court_id ?? null)->get();

        $selectedJudges = $case->judges->pluck('id')->toArray();
        $selectedCourt = $case->judges->first()->pivot->court_id ?? null;

        return view('admin.cases.edit', compact(
            'case',
            'caseTypes',
            'courts',
            'judges',
            'selectedJudges',
            'selectedCourt'
        ));
    }

    /** ------------------------------------------------------------
     *  UPDATE CASE + PIVOT
     * ------------------------------------------------------------ */
    public function update(Request $request, $id)
    {
        $request->validate([
            'case_number' => 'required|unique:cases,case_number,'.$id,
            'title' => 'required|string|max:255',
            'case_type_id' => 'required|exists:case_types,id',
            'year' => 'required|integer',
            'filing_date' => 'required|date',
            'status' => 'required|in:pending,disposed',
            'isPublic' => 'required|in:on,off',
            'description' => 'nullable|string',
            'court_id' => 'required|exists:courts,id',
            'judge_ids' => 'required|array',
        ]);

        $case = Cases::findOrFail($id);

        // UPDATE CASE
        $case->update($request->except('judge_ids'));

        // UPDATE PIVOT
        $syncData = [];
        foreach ($request->judge_ids as $judgeId) {
            $syncData[$judgeId] = ['court_id' => $request->court_id];
        }

        $case->judges()->sync($syncData);

        return redirect()->route('admin.cases.index')
            ->with('success', 'Case updated successfully');
    }

    /** ------------------------------------------------------------
     *  VIEW PAGE
     * ------------------------------------------------------------ */
    public function viewCase($encryptedId)
    {
        $caseId = Crypt::decrypt($encryptedId);

        $case = Cases::with(['caseType', 'judges.court'])->findOrFail($caseId);

        $parties = [
            'petitioner' => Party::where('case_id', $caseId)->where('party_type', 'petitioner')->get(),
            'respondent' => Party::where('case_id', $caseId)->where('party_type', 'respondent')->get(),
        ];

        $hearings = Hearing::where('case_id', $caseId)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.cases.view', compact('case', 'parties', 'hearings'));
    }

    /** ------------------------------------------------------------
     * AJAX: GET JUDGES BY COURT
     * ------------------------------------------------------------ */
    public function getJudges($courtId)
    {
        return Judge::where('court_id', $courtId)->get();
    }

    public function getParty($id)
    {
        return Party::findOrFail($id);
    }

    public function updateParty(Request $request, $id)
    {
        $request->validate([
            'party_name' => 'required|string|max:255',
            'party_type' => 'required|string',
        ]);

        Party::where('id', $id)->update([
            'party_name' => $request->party_name,
            'party_type' => $request->party_type,
        ]);

        return back()->with('success', 'Party updated successfully.');
    }

    public function destroy( $party_id)
{
    // Delete only if the party belongs to this case
    $party = Party::where('id', $party_id)
                  ->firstOrFail();

    $party->delete();

    return redirect()->back()->with('success', 'Party deleted successfully');
}

}
