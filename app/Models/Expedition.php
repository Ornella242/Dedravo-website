<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expedition extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'expeditions';

    protected $fillable = [
        'numero_expedition',
        'numeroColis',
        'created_by',
        'depart',
        'destination',
        'descriptionProduit',
        'montantExpedition',
        'dateDepot',
        'dateEnvoi',
        'dateArriver',
        'dateReception',
        'qrCode',
        'numeroPiece',
        'signature',
        'poids',
        'statut',
        'user_id',
        'piece_id',
        'retraitOuLivraison',
        'notes'
    ];

    protected $casts = [
        'dateDepot' => 'date',
        'dateEnvoi' => 'date',
        'dateArriver' => 'date',
        'dateReception' => 'date',
        'montant_expedition' => 'decimal:2',
        'poids' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function piece()
    // {
    //     return $this->belongsTo(Piece::class, 'piece_id');
    // }

    public function facture()
    {
        return $this->hasMany(Facture::class);
    }
}
