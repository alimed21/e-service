<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    protected $fillable = [
        'titre',
        'message',
        'type',
        'date',
        'institution_id',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    /**
     * Relation avec l'institution
     */
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
}
