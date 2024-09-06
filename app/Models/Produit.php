<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = [
        'nomProduit',
        'quantite',
        'montant',
        'lienProduit',
        'facture_id'
    ];

    public function facture()
{
    return $this->belongsTo(Facture::class);
}
}
