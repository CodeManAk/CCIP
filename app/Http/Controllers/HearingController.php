<?php

namespace App\Http\Controllers;

use App\Models\Hearing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class HearingController extends Controller
{
    //

    public function store(Request $request, $caseId)
    {   
        $caseId = Crypt::decrypt($caseId);
        $request->validate([
            'hearing_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Hearing::create([
            'case_id' => $caseId,
            'hearing_date' => $request->hearing_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.case.view',  Crypt::encrypt($caseId))->with('success', 'Hearing added successfully.');
        // 
            
            
    }
}
