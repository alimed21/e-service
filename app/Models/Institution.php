<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Institution extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'nom',
        'description',
        'adresse',
        'telephone',
        'email',
        'site_web',
    ];

    /**
     * Relation avec les services
     */
    public function services()
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Relation avec les actualités
     */
    public function actualites()
    {
        return $this->hasMany(Actualite::class);
    }

    /**
     * Relation avec les alertes
     */
    public function alertes()
    {
        return $this->hasMany(Alerte::class);
    }

    /**
     * Configuration des collections de médias
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp']);
    }
}
