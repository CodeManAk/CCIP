<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use App\Models\CaseType;
use App\Models\Hearing;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class CaseController extends Controller
{
    /**
     * DataTables JSON
     */
    public function data(Request $request)
    {
        $query = Cases::with('caseType')->select('cases.*');
        dd($query);
        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('case_type', function ($row) {
                return $row->caseType->type_name ?? 'N/A';
            })
            ->addColumn('actions', function ($row) {
                $viewUrl = route('admin.case.view', Crypt::encrypt($row->id));
                $editUrl = route('admin.cases.edit', $row->id);

                return '
                    <a href="'.$viewUrl.'" class="btn btn-info btn-sm">View</a>
                    <a href="'.$editUrl.'" class="btn btn-warning btn-sm">Edit</a>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    /**
     * View Cases Listing Page
     */
    public function index()
    {
        return view('admin.cases.index');
    }

    /**
     * View single case with parties + hearings
     */
    public function viewCase($id)
    {
        $caseId = Crypt::decrypt($id);

        $case = Cases::with('caseType')->findOrFail($caseId);

        $parties = [
            'petitioner' => Party::where('case_id', $caseId)->where('party_type', 'petitioner')->get(),
            'respondent' => Party::where('case_id', $caseId)->where('party_type', 'respondent')->get(),
        ];

        $hearings = Hearing::where('case_id', $caseId)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.cases.view', compact('case', 'parties', 'hearings'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $caseTypes = CaseType::all();
        return view('admin.cases.create', compact('caseTypes'));
    }

    /**
     * Store new case
     */
    public function store(Request $request)
    {
        $request->validate([
            'case_number' => ['required', Rule::unique('cases', 'case_number')],
            'title' => 'required|string|max:255',
            'case_type_id' => 'required|exists:case_types,id',
            'year' => 'required|integer|max:' . date('Y'),
            'filing_date' => 'required|date|before_or_equal:today',
            'status' => 'required|in:pending,disposed',
            'isPublic' => 'required|boolean',
            'description' => 'nullable|string',
        ]);

        Cases::create($request->except('_token'));

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case created successfully.');
    }

    /**
     * Edit form
     */
    public function edit($id)
    {
        $case = Cases::findOrFail($id);
        $caseTypes = CaseType::all();

        return view('admin.cases.edit', compact('case', 'caseTypes'));
    }

    /**
     * Update case
     */
    public function update(Request $request, $id)
    {
        $case = Cases::findOrFail($id);

        $request->validate([
            'case_number' => ['required', Rule::unique('cases', 'case_number')->ignore($case->id)],
            'title' => 'required|string|max:255',
            'case_type_id' => 'required|exists:case_types,id',
            'year' => 'required|integer|max:' . date('Y'),
            'filing_date' => 'required|date|before_or_equal:today',
            'status' => 'required|in:pending,disposed',
            'isPublic' => 'required|boolean',
            'description' => 'nullable|string',
        ]);

        $case->update($request->except('_token'));

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case updated successfully.');
    }

    /**
     * Delete case
     */
    public function destroy($id)
    {
        Cases::destroy($id);

        return redirect()
            ->route('admin.cases.index')
            ->with('success', 'Case deleted successfully.');
    }
}
