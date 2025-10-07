<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlertResource;
use App\Models\Alerte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Alerts",
 *     description="API Endpoints for emergency alerts and announcements"
 * )
 */
class AlertController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/alerts",
     *     summary="Get list of active alerts",
     *     tags={"Alerts"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Alerts retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Alert")),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="last_page", type="integer", example=1),
     *                 @OA\Property(property="per_page", type="integer", example=15),
     *                 @OA\Property(property="total", type="integer", example=8)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Alerte::where('est_actif', true);

        $perPage = $request->input('per_page', 15);
        $alerts = $query->orderBy('priorite', 'desc')
                       ->orderBy('date_publication', 'desc')
                       ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => AlertResource::collection($alerts),
            'meta' => [
                'current_page' => $alerts->currentPage(),
                'last_page' => $alerts->lastPage(),
                'per_page' => $alerts->perPage(),
                'total' => $alerts->total(),
            ],
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/alerts/{id}",
     *     summary="Get alert details",
     *     tags={"Alerts"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Alert ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Alert details retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Alert")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Alert not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $alert = Alerte::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AlertResource($alert),
        ]);
    }
}
