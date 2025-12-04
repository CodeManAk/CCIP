<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use App\Models\CaseType;
use App\Models\Hearing;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;

class CaseController extends Controller
{
    /** ------------------------
     *  DATATABLES API
     * ------------------------ */
    public function data(Request $request)
    {
        $query = Cases::with('caseType')
            ->select('cases.*');

        return DataTables::of($query)

            // Set Index Column
            ->addIndexColumn()

            // Case Type Name
            ->addColumn('case_type', function ($row) {
                return $row->caseType->type_name ?? 'N/A';
            })

            // Action Buttons
            ->addColumn('action', function ($row) {
                return '
                    <a href="' . route('admin.case.view', Crypt::encrypt($row->id)) . '" 
                        class="btn btn-info btn-sm">View</a>

                    <a href="' . route('admin.cases.edit', $row->id) . '" 
                        class="btn btn-warning btn-sm">Edit</a>
                ';
            })

            // Search Case Type also
            ->filterColumn('case_type', function ($query, $keyword) {
                $query->whereHas('caseType', function ($q) use ($keyword) {
                    $q->where('type_name', 'LIKE', "%$keyword%");
                });
            })

            ->rawColumns(['action'])
            ->make(true);
    }



    /** ------------------------
     *  INDEX PAGE
     * ------------------------ */
    public function index()
    {
        return view('admin.cases.index');
    }


    /** ------------------------
     *  CREATE
     * ------------------------ */
    public function create()
    {
        $caseTypes = CaseType::all();
        return view('admin.cases.create', compact('caseTypes'));
    }


    /** ------------------------
     *  STORE
     * ------------------------ */
    public function store(Request $request)
    {
        $request->validate([
            'case_number'   => 'required|unique:cases,case_number',
            'title'         => 'required|string|max:255',
            'case_type_id'  => 'required|exists:case_types,id',
            'year'          => 'required|integer',
            'filing_date'   => 'required|date',
            'status'        => 'required|in:pending,disposed',
            'isPublic'      => 'required|boolean',
            'description'   => 'nullable|string',
        ]);

        Cases::create($request->except('_token'));

        return redirect()->route('admin.cases.index')
            ->with('success', 'Case added successfully');
    }



    /** ------------------------
     *  VIEW PAGE
     * ------------------------ */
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
}
