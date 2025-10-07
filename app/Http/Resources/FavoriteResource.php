<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Favorite",
 *     type="object",
 *     title="Favorite",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="favoritable_type", type="string", example="service"),
 *     @OA\Property(property="favoritable_id", type="integer", example=5),
 *     @OA\Property(property="favoritable", type="object", description="The favorited item (Service or News)"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-07T14:30:00.000000Z")
 * )
 */
class FavoriteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $typeMap = [
            \App\Models\Service::class => 'service',
            \App\Models\Actualite::class => 'news',
        ];

        return [
            'id' => $this->id,
            'favoritable_type' => $typeMap[$this->favoritable_type] ?? 'unknown',
            'favoritable_id' => $this->favoritable_id,
            'favoritable' => $this->when($this->relationLoaded('favoritable'), function () {
                if ($this->favoritable instanceof \App\Models\Service) {
                    return new ServiceResource($this->favoritable);
                } elseif ($this->favoritable instanceof \App\Models\Actualite) {
                    return new NewsResource($this->favoritable);
                }
                return null;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
