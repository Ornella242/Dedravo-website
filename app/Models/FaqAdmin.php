<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqAdmin extends Model
{
    use HasFactory;
    protected $table = 'faq_admin';
    protected $fillable = ['categorie', 'question', 'reponse', 'image'];
}
