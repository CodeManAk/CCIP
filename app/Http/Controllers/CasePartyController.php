<?php

namespace App\Http\Controllers;

use App\Models\Cases;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;

class CasePartyController extends Controller
{
    public function create($id)
    {
        // dd($id);
        $caseId = Crypt::decrypt($id);
        $cases = Cases::find($caseId);

        return view('admin.cases.addParty', compact('cases'));
    }

    public function store(Request $request, $id)
    {
        // Validate the incoming request data
        $request->validate([
            'pName' => 'required|string|max:255',
            'partyType' => 'required|string',
        ]);

        // Find the case by id
        $case = Cases::find($id);   // <-- FIXED

        if (! $case) {
            return redirect()->back()->with('error', 'Case not found.');
        }

        // Create a new party associated with the case
        Party::create([
            'case_id' => $case->id,
            'party_name' => $request->pName,
            'party_type' => $request->partyType,
        ]);

        return redirect()
            ->route('admin.case.view', Crypt::encrypt($id))
            ->with('success', 'Party added successfully.');
    }

    public function index()
    {
        return view('admin.parties.index');
    }

    // public function data(Request $request)
    // {
    //     $parties = Party::leftJoin('cases', 'cases.id', '=', 'parties.case_id')
    //         ->select([
    //             'parties.id',
    //             'parties.party_name',
    //             'parties.party_type',
    //             'parties.case_id',
    //             'cases.title as case_title',
    //         ]);

    //     return DataTables::of($parties)
    //         ->addIndexColumn()

    //         ->addColumn('case_id', function ($row) {
    //             return $row->case_id;
    //         })

    //         ->addColumn('case_title', function ($row) {
    //             return $row->case->title ?? 'N/A';
    //         })

    //         ->addColumn('party_name', function ($row) {
    //             return $row->party_name;
    //         })

    //         ->addColumn('party_type', function ($row) {
    //             return ucfirst($row->party_type);
    //         })

    //         ->addColumn('action', function ($row) {
    //             return '<a href="'.route('admin.parties.show', $row->id).'"
    //                     class="btn btn-info btn-sm">View</a>';
    //         })
    //         ->rawColumns(['action'])
    //         ->make(true);
    // }

    public function data(Request $request)
    {
        $parties = Party::leftJoin('cases', 'cases.id', '=', 'parties.case_id')
            ->select(
                'parties.*',
                'cases.title as case_title'
            );

        return DataTables::of($parties)
            ->addIndexColumn()

            ->filterColumn('case_title', function ($query, $keyword) {
                $query->whereRaw('LOWER(cases.title) LIKE ?', ['%'.strtolower($keyword).'%']);
            })

            ->editColumn('party_type', fn ($row) => ucfirst($row->party_type))

            ->editColumn('case_title', fn ($row) => $row->case_title ?? 'N/A')

            ->addColumn('action', function ($row) {
                return '<a href="'.route('admin.parties.show', $row->id).'"
                     class="btn btn-info btn-sm">View</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function show($id)
    {
        $party = Party::with('case')->findOrFail($id);

        return view('admin.parties.show', compact('party'));
    }
}
