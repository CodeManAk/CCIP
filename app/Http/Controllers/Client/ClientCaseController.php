<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientCaseController extends Controller
{
     public function index()
    {
        return view('client.cases.index'); // create this blade file later
    }
}
