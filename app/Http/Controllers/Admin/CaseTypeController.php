<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseType;
use Illuminate\Http\Request;

class CaseTypeController extends Controller
{
    public function index()
    {
        $caseTypes = CaseType::paginate(10);
        return view('admin.case_types.index', compact('caseTypes'));
    }

    public function create()
    {
        return view('admin.case_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_name' => 'required|unique:case_types,type_name|max:255'
        ]);

        CaseType::create($request->all());

        return redirect()->route('admin.case-types.index')->with('success', 'Case Type created successfully.');
    }

    public function edit($id)
    {
        $caseType = CaseType::findOrFail($id);
        return view('admin.case_types.edit', compact('caseType'));
    }

    public function update(Request $request, $id)
    {
        $caseType = CaseType::findOrFail($id);

        $request->validate([
            'type_name' => 'required|max:255|unique:case_types,type_name,' . $caseType->id,
        ]);

        $caseType->update($request->all());

        return redirect()->route('admin.case-types.index')->with('success', 'Case Type updated successfully.');
    }

    public function destroy($id)
    {
        CaseType::destroy($id);
        return redirect()->route('admin.case-types.index')->with('success', 'Case Type deleted successfully.');
    }
}
