<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $clientId = session('client_id');
        $client = $clientId ? Client::with(['cases.hearings','cases.judgment','notifications'])->find($clientId) : null;

        // Fallback empty collections for the view
        $notifications = $client ? ($client->notifications ?? collect()) : collect();
        $myCases = $client ? ($client->cases ?? collect()) : collect();

        return view('client.dashboard', compact('client', 'notifications', 'myCases'));
    }
}
