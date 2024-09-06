<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PieceIdentite extends Model
{
    protected $table = 'pieces_identite';

    protected $fillable = [
        'nom_piece',
    ];
}
