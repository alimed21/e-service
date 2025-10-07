<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Alert",
 *     type="object",
 *     title="Alert",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="titre", type="string", example="Alerte Météo"),
 *     @OA\Property(property="message", type="string", example="Fortes pluies attendues dans la région..."),
 *     @OA\Property(property="type", type="string", enum={"info", "warning", "danger", "success"}, example="warning"),
 *     @OA\Property(property="priorite", type="integer", example=2),
 *     @OA\Property(property="date_publication", type="string", format="date", example="2025-10-07"),
 *     @OA\Property(property="est_actif", type="boolean", example=true),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-07T14:30:00.000000Z")
 * )
 */
class AlertResource extends JsonResource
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
            'message' => $this->message,
            'type' => $this->type,
            'priorite' => $this->priorite,
            'date_publication' => $this->date_publication?->format('Y-m-d'),
            'est_actif' => (bool) $this->est_actif,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
