<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expedition;

class ExpeditionsClientController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $expeditions = $user->expedition->all();
        return view('dashboard.expeditionsClient', [
            'expeditions' => $expeditions,
        ]);
    }
}
