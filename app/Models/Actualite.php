<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Actualite extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'titre',
        'contenu',
        'date_publication',
        'institution_id',
    ];

    protected $casts = [
        'date_publication' => 'date',
    ];

    /**
     * Relation avec l'institution
     */
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    /**
     * Configuration des collections de médias
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp']);
    }
}
