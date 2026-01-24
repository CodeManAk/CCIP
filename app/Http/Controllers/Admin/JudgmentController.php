<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Judgment;
use App\Models\Cases;
use Illuminate\Support\Facades\Storage;

class JudgmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $judgments = Judgment::orderBy('created_at', 'desc')->get();
        return view('admin.judgment.index', compact('judgments'));
    }

    /**
     * Show the form for creating a new resource.
     * If $id is provided it's the encrypted case id.
     */
    public function create($id = null)
    {
        // If an encrypted case id is provided, show the case-specific create form
        if ($id) {
            $case = Cases::findOrFail(decrypt($id));
            return view('admin.judgment.create', compact('case', 'id'));
        }

        // Otherwise show the general judgments create form which lists all cases
        // Only list cases that do not already have a judgment and are not disposed
        $cases = Cases::whereDoesntHave('judgment')
                  ->where('status', '!=', 'disposed')
                  ->orderBy('case_number')
                  ->get();
        return view('admin.judgments.create', compact('cases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Accept either 'judgment_date' or 'delivery_date' from different forms
        $input = $request->all();
        if (isset($input['delivery_date']) && empty($input['judgment_date'])) {
            $input['judgment_date'] = $input['delivery_date'];
        }

        // Accept either 'title' or 'judgment_title'
        if (isset($input['title']) && empty($input['judgment_title'])) {
            $input['judgment_title'] = $input['title'];
        }

        $validated = validator($input, [
            'case_id' => 'required|exists:cases,id',
            'judgment_date' => 'required|date',
            'summary' => 'nullable|string',
            'judge_name' => 'nullable|string',
            'judgment_title' => 'nullable|string',
        ])->validate();

        $case = Cases::find($validated['case_id']);

        $data = [
            'case_id' => $validated['case_id'],
            'judgment_date' => $validated['judgment_date'],
            'summary' => $validated['summary'] ?? null,
            'judge_name' => $validated['judge_name'] ?? null,
            // Map to existing DB column 'title'; default to case title when not provided
            'title' => $validated['judgment_title'] ?? ($case->title ?? null),
        ];

        // Generate PDF automatically from a Blade view
        $pdfFilePath = null;
        // Try using the common Laravel Dompdf facade if available
        if (class_exists('\\Barryvdh\\DomPDF\\Facade\\Pdf') || class_exists('\\Dompdf\\Dompdf')) {
            $pdfView = view('admin.judgments.pdf', [
                'case' => $case,
                'judgment' => (object) $data,
            ])->render();

            // Use Barryvdh facade if available
            if (class_exists('\\Barryvdh\\DomPDF\\Facade\\Pdf')) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($pdfView);
                $binaryPdf = $pdf->output();
            } else {
                // Use Dompdf directly
                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($pdfView);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $binaryPdf = $dompdf->output();
            }

            $filename = 'judgments/judgment_' . time() . '_' . ($case->case_number ?? $validated['case_id']) . '.pdf';
            Storage::disk('public')->put($filename, $binaryPdf);
            $data['file_path'] = $filename;
        } else {
            abort(500, "PDF generation package not installed. Run: composer require barryvdh/laravel-dompdf");
        }

        $judgment = Judgment::create($data);

        // Mark case as disposed when judgment is added
        if ($case) {
            $case->update(['status' => 'disposed']);
        }

        return redirect()->route('admin.judgments.index')
                 ->with('success', 'Judgment added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $judgment = Judgment::findOrFail($id);
        return view('admin.judgment.show', compact('judgment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $judgment = Judgment::findOrFail($id);
        $cases = Cases::all();
        // If there's no edit view, reuse the create view as a simple editor placeholder
        if (view()->exists('admin.judgment.edit')) {
            return view('admin.judgment.edit', compact('judgment', 'cases'));
        }

        // Provide the related case and judgment to the create view so it can act as an editor
        $case = $judgment->case;
        return view('admin.judgment.create', compact('judgment', 'cases', 'case'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        // Allow updating title as well (DB column is 'title')
        $input = $request->all();
        if (isset($input['title']) && empty($input['judgment_title'])) {
            $input['judgment_title'] = $input['title'];
        }

        $validated = validator($input, [
            'case_id' => 'required|exists:cases,id',
            'judgment_date' => 'required|date',
            'summary' => 'nullable|string',
            'judge_name' => 'nullable|string',
            'judgment_title' => 'nullable|string',
        ])->validate();

        $judgment = Judgment::findOrFail($id);
        $case = Cases::find($validated['case_id']);
        // Map to DB column 'title' and default to case title if empty
        $updateData = [
            'case_id' => $validated['case_id'],
            'judgment_date' => $validated['judgment_date'],
            'summary' => $validated['summary'] ?? null,
            'judge_name' => $validated['judge_name'] ?? null,
            'title' => $validated['judgment_title'] ?? ($case->title ?? null),
        ];

        $judgment->update($updateData);

        return redirect()->route('admin.judgments.index')
                 ->with('success', 'Judgment updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $judgment = Judgment::findOrFail($id);
        $judgment->delete();

        return redirect()->route('admin.judgments.index')
                 ->with('success', 'Judgment deleted');
    }
}