<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'commandes';

    protected $fillable = [
        'user_id',
        'montantCommande',
        'commission',
        'dateCommande',
        'dateEnvoi',
        'dateArriver',
        'dateReception',
        'qrCode',
        'signature',
        'piece_id',
        'numeroPiece',
        'commissionCommande',
        'commissionLivraison',
        'statut',
        'retraitOuLivraison',
        'notes',
    ];

    protected $casts = [
        'dateCommande' => 'date',
        'dateEnvoi' => 'date',
        'dateArriver' => 'date',
        'dateReception' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function piece()
    // {
    //     return $this->belongsTo(Piece::class);
    // }

    public function facture()
    {
        return $this->hasMany(Facture::class);
    }


}
