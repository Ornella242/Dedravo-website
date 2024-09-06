<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Taux extends Model
{
    use HasFactory;
    protected $table = 'taux';

    protected $fillable = ['nom','montant','signe','montantTaux','taux'];

}
