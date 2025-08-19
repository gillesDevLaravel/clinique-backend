<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'genre',
        'adresse',
        'telephone',
        'email',
        'antecedents_medicaux',
        'groupe_sanguin',
        'numero_securite_sociale'
    ];

    protected  $casts = [
        'date_naissance' => 'date',
    ];

    
}
