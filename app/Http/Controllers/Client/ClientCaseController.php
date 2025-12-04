<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cases;

class ClientCaseController extends Controller
{
    public function index()
    {
        $cases = Cases::with('caseType')->paginate(10);
        return view('client.cases.index', compact('cases'));
    }

    public function show($id)
    {
        $case = Cases::with(['caseType', 'hearings'])->findOrFail($id);
        return view('client.cases.show', compact('case'));
    }

}
