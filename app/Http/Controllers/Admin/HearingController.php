<?php
namespace App\Http\Controllers\Admin;

use App\Models\Hearing;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class HearingController extends Controller
{
    //
public function index(Request $request)
    {
        if ($request->ajax()) {

            $hearing = Hearing::with('cases')->select('hearing.*');

            return datatables()->of($hearing)
                ->addColumn('title', function ($row) {
                    return $row->case->title ?? '-';
                })
                ->addColumn('action', function ($row) {
                    return '
                    <a href="'.route('admin.hearing.edit', $row->id).'" 
                        class="btn btn-warning btn-sm">Edit</a>

                    <button onclick="deleteJudge('.$row->id.')" 
                        class="btn btn-danger btn-sm">Delete</button>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.hearing.index');
    }
    public function show(Hearing $hearing){

    }
    public function edit(Hearing $hearing){

    }
    public function destroy($id){
        Hearing::find($id)->delete();
        return redirect()->route('admin.hearing.index')->with('success', 'Hearing deleted successfully.');
    }


}