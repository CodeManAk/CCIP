<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use App\Models\Hearing;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

class CaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function viewCase($id)
    {

        

        $caseId = Crypt::decrypt($id);

        $case = Cases::findOrFail($caseId);

        // Get petitioner and respondent separately
        $petitioner = Party::where('case_id', $caseId)->where('party_type', 'petitioner')->get();
        $respondent = Party::where('case_id', $caseId)->where('party_type', 'respondent')->get();

        $hearings = Hearing::where('case_id', $caseId)->orderBy('hearing_date', 'desc')->get();


        // Merge data in one combined array
        $parties = [
            'petitioner' => $petitioner,
            'respondent' => $respondent,
        ];

        return view('admin.cases.view', compact('case', 'hearings','parties' ));

    }

    public function index()
    {
        $cases = Cases::with('caseType')->paginate(50);

        return view('admin.cases.index', compact('cases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $case = Cases::find(1);
        // echo $case->caseType->type_name;
        // Cases::with('caseType')->get();

        $caseTypes = \App\Models\CaseType::all();

        return view('admin.cases.create', compact('caseTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'api_token' => '',
            'case_number' => ['required', Rule::unique('cases', 'case_number')],
            'title' => 'required|string|max:255',
            'case_type_id' => 'required|integer|exists:case_types,id',
            'year' => 'required|integer|max:'.date('Y'),
            'filing_date' => 'required|date|before_or_equal:today',
            'status' => 'required|in:pending,disposed',
            'isPublic' => 'required|boolean',
            'description' => 'nullable|string',
        ]);
        // $case = new Cases();
        Cases::create($request->except('_token'));

        // Cases::create($request->all());

        return redirect()->route('admin.cases.index')->with('success', 'Case created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
