<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class CourtController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $courts = Court::with('judges');

            return datatables()->of($courts)
                ->addColumn('judges', function ($row) {
                    return $row->judges->pluck('name')->map(function ($name) {
                        return "<span class='badge bg-info'>$name</span>";
                    })->implode(' ');
                })
                ->addColumn('action', function ($row) {
                    return '
                    <a href="'.route('admin.courts.edit', Crypt::encrypt($row->id)).'" class="btn btn-warning btn-sm">Edit</a>
                    <button onclick="deleteCourt('.$row->id.')" class="btn btn-danger btn-sm">Delete</button>
                ';
                })
                ->rawColumns(['judges', 'action'])
                ->make(true);
        }

        return view('admin.courts.index');
    }

    public function create()
    {
        return view('admin.courts.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
    ]);

    Court::create($request->all());

    return redirect()->route('admin.courts.index')->with('success', 'Court added successfully.');
}
    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $court = Court::findOrFail($id);
        return view('admin.courts.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $court->update($request->all());

        return redirect()->route('admin.courts.index')->with('success', 'Court updated successfully.');
    }

    public function destroy($id)
{
    Court::findOrFail($id)->delete();
    return response()->json(['status' => 'success']);
}

}
