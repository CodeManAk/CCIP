<?php

namespace App\Http\Controllers;

use App\Models\Hearing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class HearingController extends Controller
{
    public function store(Request $request, $caseId)
    {
        $caseId = Crypt::decrypt($caseId);

        $request->validate([
            'hearing_date' => 'required|date',
            'notes' => 'nullable|string',
            'is_next' => 'nullable|boolean',
        ]);

        $currentNext = Hearing::where('case_id', $caseId)
            ->where('is_next', true)
            ->first();

        if ($request->is_next) {

            if (!empty($request->notes)) {
                return back()->with('error', 'Next scheduled hearing cannot contain notes.');
            }

            if ($currentNext && empty($currentNext->notes)) {
                return back()->with('error', 'Please add notes for the current hearing before scheduling a new one.');
            }

            if ($currentNext) {
                $currentNext->update(['is_next' => false]);
            }
        }

        Hearing::create([
            'case_id' => $caseId,
            'is_next' => $request->is_next ? 1 : 0,
            'hearing_date' => $request->hearing_date,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('admin.case.view', Crypt::encrypt($caseId))
            ->with('success', 'Hearing saved successfully.');
    }
}
