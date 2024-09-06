<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;
    protected $table = 'factures';
    protected $fillable = ['numero','type_reglement','user_id','commande_id', 'expedition_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function expedition()
    {
        return $this->belongsTo(Expedition::class);
    }

    public function produit()
    {
        return $this->hasMany(Produit::class);
    }
    
}
