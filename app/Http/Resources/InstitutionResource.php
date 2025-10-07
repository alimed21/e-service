<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Institution",
 *     type="object",
 *     title="Institution",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nom", type="string", example="Ministère de l'Intérieur"),
 *     @OA\Property(property="description", type="string", example="Responsable de la sécurité intérieure et de l'administration territoriale"),
 *     @OA\Property(property="type", type="string", enum={"ministere", "agence", "direction", "autre"}, example="ministere"),
 *     @OA\Property(property="adresse", type="string", example="Avenue Georges Clemenceau, Djibouti"),
 *     @OA\Property(property="telephone", type="string", example="+25321350000"),
 *     @OA\Property(property="email", type="string", format="email", example="contact@interieur.dj"),
 *     @OA\Property(property="site_web", type="string", format="url", example="https://www.interieur.dj"),
 *     @OA\Property(property="logo_url", type="string", format="url", example="https://i.pinimg.com/474x/35/b1/f3/35b1f31461c3a83ab53c5ee465fae2ce.jpg"),
 *     @OA\Property(property="services_count", type="integer", example=12),
 *     @OA\Property(property="services", type="array", @OA\Items(ref="#/components/schemas/Service")),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-07T14:30:00.000000Z")
 * )
 */
class InstitutionResource extends JsonResource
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
            'nom' => $this->nom,
            'description' => $this->description,
            'type' => $this->type,
            'adresse' => $this->adresse,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'site_web' => $this->site_web,
            'logo_url' => $this->getFirstMediaUrl('logo'),
            'services_count' => $this->whenCounted('services'),
            'services' => ServiceResource::collection($this->whenLoaded('services')),
            'actualites' => NewsResource::collection($this->whenLoaded('actualites')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
