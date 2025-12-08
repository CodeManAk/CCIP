<?php

namespace App\Http\Controllers;

use App\Models\Cases;
use App\Models\Hearing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class HearingController extends Controller
{
    //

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

    // krupal
    public function store(Request $request, $caseId)
    {
        $currentNext = Hearing::where('case_id', $caseId)
            ->where('is_next', true)
            ->first();

        if ($request->is_next) {

            if (! empty($request->notes)) {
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

    // ////////////////////////

    public function index(Request $request)
    {
        if ($request->ajax()) {

            $hearing = Hearing::with('case')->select('hearings.*');

            return datatables()->of($hearing)

                ->addColumn('title', function ($row) {
                    return $row->case->title ?? '-';
                })

                ->filterColumn('title', function ($query, $keyword) {
                    $query->whereHas('case', function ($q) use ($keyword) {
                        $q->where('title', 'LIKE', "%$keyword%");
                    });
                })

                ->orderColumn('title', function ($query, $order) {
                    $query->join('cases', 'cases.id', '=', 'hearings.case_id')
                        ->orderBy('cases.title', $order);
                })

                ->addColumn('is_next', function ($row) {
                    return $row->is_next
                        ? '<span class="badge bg-success">Next Hearing</span>'
                        : '<span class="badge bg-secondary">Past</span>';
                })

                ->filterColumn('is_next', function ($query, $keyword) {
                    $keyword = strtolower($keyword);
                    if (str_contains($keyword, 'next')) {
                        $query->where('is_next', 1);
                    } elseif (str_contains($keyword, 'past')) {
                        $query->where('is_next', 0);
                    }
                })

                ->orderColumn('is_next', function ($query, $order) {
                    $query->orderBy('is_next', $order);
                })

                ->addColumn('notes', function ($row) {
                    return '<a href="javascript:void(0);" id="description" data-id="'. $row->id. '"><i class="bi bi-chat-left-dots"></i></a>';
                })
                

                ->addColumn('action', function ($row) {
                    return '
                <a href="'.route('admin.hearing.edit', Crypt::encrypt($row->id)).'" 
                    class="btn btn-warning btn-sm">Edit</a>

                <button onclick="deleteHearing('.$row->id.')" 
                    class="btn btn-danger btn-sm">Delete</button>';
                })
                ->rawColumns(['notes', 'is_next', 'action'])
                ->make(true);
        }

        return view('admin.hearing.index');
    }

    public function show(Hearing $hearing) {}

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $hearing = Hearing::findOrFail($id);
        $cases = Cases::all();

        return view('admin.hearing.edit', compact('hearing', 'cases'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,id',
            'hearing_date' => 'required|date',
            'is_next' => 'required|boolean',
            'notes' => 'nullable|string',
        ]);

        $hearing = Hearing::findOrFail($id);

        $hearing->update([
            'case_id' => $request->case_id,
            'hearing_date' => $request->hearing_date,
            'is_next' => $request->is_next,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.hearing.index')->with('success', 'Hearing updated successfully!');
    }

    public function destroy($id)
    {
        Hearing::find($id)->delete();

        return redirect()->route('admin.hearing.index')->with('success', 'Hearing deleted successfully.');
    }

    public function getDescription(Request $request)
    {
        $hearingId = $request->input('id');
        if (isset($hearingId) && ! empty($hearingId)) {
            $hearing = Hearing::find($hearingId);
            if ($hearing) {
                return response()->json([
                    'staus' => 'success',
                    'data' => $hearing
                ]);
            } else {
                return response()->json([
                    'staus' => 'error',
                    'notes' => 'No notes found.'
                ]);
            }
        } else {
            return response()->json([
                'staus' => 'error',
                'notes' => 'Invalid hearing ID.'
            ]);
        }

    }
}
