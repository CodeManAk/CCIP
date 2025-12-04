<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Court;

class ClientCourtController extends Controller
{
    public function index()
    {
        $court = Court::paginate(10);
        return view('client.court.index', compact('court'));
    }

    public function show($id)
    {
        $court = Court::findOrFail($id);
        return view('client.court.show', compact('court'));
    }
}
