<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreFavoriteRequest;
use App\Http\Resources\FavoriteResource;
use App\Models\Favorite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Favorites",
 *     description="API Endpoints for user favorites (authenticated)"
 * )
 */
class FavoriteController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/favorites",
     *     summary="Get user's favorites",
     *     tags={"Favorites"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Favorites retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Favorite"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $favorites = $request->user()
                            ->favorites()
                            ->with('favoritable')
                            ->latest()
                            ->get();

        return response()->json([
            'success' => true,
            'data' => FavoriteResource::collection($favorites),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/favorites",
     *     summary="Add item to favorites",
     *     tags={"Favorites"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"favoritable_type","favoritable_id"},
     *             @OA\Property(property="favoritable_type", type="string", enum={"service", "news"}, example="service"),
     *             @OA\Property(property="favoritable_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Item added to favorites successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Item added to favorites successfully"),
     *             @OA\Property(property="data", ref="#/components/schemas/Favorite")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error or item already in favorites")
     * )
     */
    public function store(StoreFavoriteRequest $request): JsonResponse
    {
        $typeMap = [
            'service' => \App\Models\Service::class,
            'news' => \App\Models\Actualite::class,
        ];

        $modelClass = $typeMap[$request->favoritable_type];

        // Check if item exists
        $item = $modelClass::findOrFail($request->favoritable_id);

        // Check if already favorited
        $exists = $request->user()->favorites()
                         ->where('favoritable_type', $modelClass)
                         ->where('favoritable_id', $request->favoritable_id)
                         ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Item is already in favorites',
            ], 422);
        }

        $favorite = $request->user()->favorites()->create([
            'favoritable_type' => $modelClass,
            'favoritable_id' => $request->favoritable_id,
        ]);

        $favorite->load('favoritable');

        return response()->json([
            'success' => true,
            'message' => 'Item added to favorites successfully',
            'data' => new FavoriteResource($favorite),
        ], 201);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/favorites/{id}",
     *     summary="Remove item from favorites",
     *     tags={"Favorites"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Favorite ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Item removed from favorites successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Item removed from favorites successfully")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Favorite not found")
     * )
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $favorite = $request->user()->favorites()->findOrFail($id);
        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from favorites successfully',
        ]);
    }
}
