<?php

namespace App\Http\Controllers;

use App\Models\Hearing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class HearingController extends Controller
{
    //

    // public function store(Request $request, $caseId)
    // {
    //     $caseId = Crypt::decrypt($caseId);

    //     $request->validate([
    //         'hearing_date' => 'required|date',
    //         'notes' => 'nullable|string',
    //         'is_next' => 'nullable|boolean',
    //     ]);

    //     // FIND existing next hearing (if any)
    //     $previousNext = Hearing::where('case_id', $caseId)
    //         ->where('is_next', true)
    //         ->first();

    //     // IF previous next hearing exists AND new one is marked as next
    //     if ($previousNext && $request->is_next) {

    //         // Notes are required for updating old hearing
    //         if (! $request->notes || trim($request->notes) == '') {
    //             return back()->with('error', 'Please add notes before updating next hearing.');
    //         }

    //         // Update previous next hearing → turn off next
    //         $previousNext->update([
    //             'is_next' => false,
    //             'notes' => $previousNext->notes ?? 'Updated: '.$request->notes, // optional
    //         ]);
    //     }

    //     // CREATE new hearing
    //     Hearing::create([
    //         'case_id' => $caseId,
    //         'is_next' => $request->is_next ? 1 : 0,
    //         'hearing_date' => $request->hearing_date,
    //         'notes' => $request->notes,
    //     ]);

    //     return redirect()->route('admin.case.view', Crypt::encrypt($caseId))->with('success', 'Hearing added successfully.');
    //     //

    // }

    public function storeOld(Request $request, $caseId)
    {
        $caseId = Crypt::decrypt($caseId);

        $request->validate([
            'notes' => 'required|string',
        ]);

        // Get the previous next hearing
        $oldNext = Hearing::where('case_id', $caseId)
            ->where('is_next', true)
            ->first();

        if (! $oldNext) {
            return back()->with('error', 'No pending hearing found.');
        }

        // Update old hearing
        $oldNext->update([
            'notes' => $request->notes,
            'is_next' => false,
        ]);

        return back()->with('success', 'Old hearing updated successfully.');
    }

    public function storeNew(Request $request, $caseId)
    {
        $caseId = Crypt::decrypt($caseId);

        $request->validate([
            'hearing_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Check if old "next hearing" exists
        $oldNext = Hearing::where('case_id', $caseId)
            ->where('is_next', true)
            ->first();

        if ($oldNext) {
            // new notes must be provided for old one before proceeding
            if (! $request->notes) {
                return back()->with('error', 'Please update old hearing notes first.');
            }

            $oldNext->update([
                'notes' => $request->notes,
                'is_next' => false,
            ]);
        }

        // Create NEW hearing
        Hearing::create([
            'case_id' => $caseId,
            'hearing_date' => $request->hearing_date,
            'is_next' => 1,
            'notes' => null, // new hearing notes empty
        ]);

        return back()->with('success', 'New hearing added successfully.');
    }


    //krupal
    public function store(Request $request, $caseId){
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
return redirect()
            ->route('admin.case.view', Crypt::encrypt($caseId))
            ->with('success', 'Hearing saved successfully.');
}
}
