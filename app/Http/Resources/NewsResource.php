<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="News",
 *     type="object",
 *     title="News",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="titre", type="string", example="Nouvelle réforme administrative"),
 *     @OA\Property(property="contenu", type="string", example="Le gouvernement annonce une nouvelle réforme..."),
 *     @OA\Property(property="date_publication", type="string", format="date", example="2025-10-07"),
 *     @OA\Property(property="institution", ref="#/components/schemas/Institution"),
 *     @OA\Property(property="image_url", type="string", format="url", example="https://www.shutterstock.com/image-photo/public-sector-government-education-health-600nw-1797190885.jpg"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-07T14:30:00.000000Z")
 * )
 */
class NewsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'contenu' => $this->contenu,
            'date_publication' => $this->date_publication?->format('Y-m-d'),
            'institution' => new InstitutionResource($this->whenLoaded('institution')),
            'image_url' => $this->getFirstMediaUrl('image'),
            'images' => $this->getMedia('image')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'name' => $media->name,
                    'url' => $media->getUrl(),
                    'thumbnail_url' => $media->getUrl('thumb'),
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
