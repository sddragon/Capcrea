<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nom', 'type', 'points_de_vie', 'attaque', 'description'])]
class Creature extends Model
{
    /** @use HasFactory<\Database\Factories\CreatureFactory> */
    use HasFactory;
    public const TYPES = ['Feu', 'Eau', 'Terre', 'Air', 'Foudre', 'Ombre'];

    
}
