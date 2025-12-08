<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;

class CaseTypeController extends Controller
{
    /**
     * Return DataTables JSON Data
     */
    public function data(Request $request)
    {
        $query = CaseType::select('id', 'type_name', 'created_at');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('created_at', function ($row) {
                return date('Y-m-d', strtotime($row->created_at));
            })
            ->addColumn('actions', function ($row) {
                $editUrl = route('admin.case-types.edit', Crypt::encrypt($row->id));
                $deleteUrl = route('admin.case-types.destroy', $row->id);

                return '
                    <a href="'.$editUrl.'" class="btn btn-sm btn-warning">Edit</a>

                    <form action="'.$deleteUrl.'" method="POST" 
                          style="display:inline-block;">
                          '.csrf_field().method_field('DELETE').'
                          <button type="submit" class="btn btn-sm btn-danger"
                                  onclick="return confirm(\'Are you sure?\')">
                                  Delete
                          </button>
                    </form>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    /**
     * Show listing page
     */
    public function index()
    {
        return view('admin.case_types.index');
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.case_types.create');
    }

    /**
     * Store new case type
     */
    public function store(Request $request)
    {
        $request->validate([
            'type_name' => 'required|max:255|unique:case_types,type_name'
        ]);

        CaseType::create([
            'type_name' => $request->type_name
        ]);

        return redirect()
            ->route('admin.case-types.index')
            ->with('success', 'Case Type created successfully.');
    }

    /**
     * Edit view
     */
    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $caseType = CaseType::findOrFail($id);
        return view('admin.case_types.edit', compact('caseType'));
    }

    /**
     * Update case type
     */
    public function update(Request $request, $id)
    {
        $caseType = CaseType::findOrFail($id);

        $request->validate([
            'type_name' => 'required|max:255|unique:case_types,type_name,' . $caseType->id,
        ]);

        $caseType->update([
            'type_name' => $request->type_name
        ]);

        return redirect()
            ->route('admin.case-types.index')
            ->with('success', 'Case Type updated successfully.');
    }

    /**
     * Delete case type
     */
    public function destroy($id)
    {
        CaseType::destroy($id);

        return redirect()
            ->route('admin.case-types.index')
            ->with('success', 'Case Type deleted successfully.');
    }
}
