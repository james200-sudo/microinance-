<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'type',
        'numero_document',
        'chemin_fichier',
        'date_expiration',
        'statut_verification',
        'raison_rejet',
    ];

    protected $casts = [
        'date_expiration' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
