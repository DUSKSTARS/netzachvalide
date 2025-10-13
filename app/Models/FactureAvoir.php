<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactureAvoir extends Model
{
    use HasFactory;

    protected $table = 'facture_avoir';

    protected $fillable = [
        'dgi_facture_id',
        'nom_client',
        'numero_client',
        'ifuclient',
        'operator',
        'total',
        'tva',
        'total_ht',
        'uid',
        'code_MeCeF_DGI',
        'nim',
        'counters',
        'date_time',
        'qr_code',
    ];
}
