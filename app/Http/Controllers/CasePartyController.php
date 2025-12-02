<?php

namespace App\Http\Controllers;

use App\Models\Cases;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class CasePartyController extends Controller
{
    public function create($id){
        // dd($id);
        $caseId = Crypt::decrypt($id);
        $cases = Cases::find($caseId);
        

        return view('admin.cases.addParty', compact('cases'));
    }
    public function store(Request $request , $id){
        // Validate the incoming request data
        $request->validate([
            'pName' => 'required|string|max:255',
            'partyType' => 'required|',
        ]);

        // Find the case by id
        $case = Cases::find($id)->first();
        if (!$case) {
            return redirect()->back()->with('error', 'Case not found.');
        }

        // Create a new party associated with the case
        Party::create([
            'case_id'=>$case->id,
            'party_name' => $request->input('pName'),
            'party_type' => $request->input('partyType'),
        ]);

        return redirect()->route('admin.case.view',  Crypt::encrypt($id))->with('success', 'Party added successfully.');

    }

    public function index()
{
    $parties = Party::with('case')->get(); // Load related case info if needed

    return view('admin.cases.parties.index', compact('parties'));
}

public function show($id)
{
    $party = Party::with('case')->findOrFail($id);

    return view('admin.cases.parties.show', compact('party'));
}

}
