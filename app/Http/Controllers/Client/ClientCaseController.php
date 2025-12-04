<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use Illuminate\Http\Request;

class ClientCaseController extends Controller
{
    public function index()
    {
        $cases = Cases::with('caseType')->paginate(10);

        return view('client.cases.index', compact('cases'));
    }
}
