<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Service",
 *     type="object",
 *     title="Service",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="titre", type="string", example="Demande de passeport"),
 *     @OA\Property(property="description", type="string", example="Procédure pour obtenir un passeport biométrique"),
 *     @OA\Property(property="categorie", ref="#/components/schemas/Category"),
 *     @OA\Property(property="institution", ref="#/components/schemas/Institution"),
 *     @OA\Property(property="documents", type="array", @OA\Items(type="object",
 *         @OA\Property(property="name", type="string", example="Formulaire de demande"),
 *         @OA\Property(property="url", type="string", format="url", example="https://example.com/storage/documents/formulaire.pdf"),
 *         @OA\Property(property="size", type="integer", example=245678),
 *         @OA\Property(property="mime_type", type="string", example="application/pdf")
 *     )),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-07T14:30:00.000000Z")
 * )
 */
class ServiceResource extends JsonResource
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
            'description' => $this->description,
            'categorie' => new CategoryResource($this->whenLoaded('categorie')),
            'institution' => new InstitutionResource($this->whenLoaded('institution')),
            'documents' => $this->getMedia('document')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'name' => $media->name,
                    'file_name' => $media->file_name,
                    'url' => $media->getUrl(),
                    'size' => $media->size,
                    'mime_type' => $media->mime_type,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
