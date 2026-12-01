<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Creature;
class CreatureController extends Controller
{
    public function index()
    {
        $creatures = Creature ::orderBy('nom')->get();
        return view('creatures.index', ['creatures' => $creatures]);
    }
    public function show(Creature $creature)
    {
        
        return view('creatures.show', ['creature' => $creature]);
    }
}
