<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Récupérer la liste de tous les utilisateurs.
     */
    public function index()
    {
        // On récupère tous les utilisateurs en base de données
        $users = User::all();
        
        // On les renvoie au format JSON attendu par React
        return response()->json($users);
    }
}