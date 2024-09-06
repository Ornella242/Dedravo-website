<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class ApiClientController extends Controller
{
    public function getAllClient()
    {
        $users = User::where('role_id', 2)
            ->get();
        return response()->json(['clients' => $users], 200);
    }

    public function getListClient()
    {
        $users = User::where('role_id', 2)
            ->where('typeUser', 'particulier')
            ->get();
        return response()->json(['clients' => $users], 200);
    }

    public function getListEntreprise()
    {
        $users = User::where('role_id', 2)
            ->where('typeUser', 'entreprise')
            ->get();
        return response()->json(['clients' => $users], 200);
    }
}
