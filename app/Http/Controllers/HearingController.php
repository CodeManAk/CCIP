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
            'is_next' => 'nullable|boolean',
        ]);

        // FIND existing next hearing (if any)
        $previousNext = Hearing::where('case_id', $caseId)
            ->where('is_next', true)
            ->first();

        // IF previous next hearing exists AND new one is marked as next
        if ($previousNext && $request->is_next) {

            // Notes are required for updating old hearing
            if (! $request->notes || trim($request->notes) == '') {
                return back()->with('error', 'Please add notes before updating next hearing.');
            }

            // Update previous next hearing → turn off next
            $previousNext->update([
                'is_next' => false,
                'notes' => $previousNext->notes ?? 'Updated: '.$request->notes, // optional
            ]);
        }

        // CREATE new hearing
        Hearing::create([
            'case_id' => $caseId,
            'is_next' => $request->is_next ? 1 : 0,
            'hearing_date' => $request->hearing_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.case.view', Crypt::encrypt($caseId))->with('success', 'Hearing added successfully.');
        //

    }
}
