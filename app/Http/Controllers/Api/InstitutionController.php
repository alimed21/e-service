<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InstitutionResource;
use App\Models\Institution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Institutions",
 *     description="API Endpoints for government institutions"
 * )
 */
class InstitutionController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/institutions",
     *     summary="Get list of institutions",
     *     tags={"Institutions"},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by name or description",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="Filter by institution type",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ministere", "agence", "direction", "autre"})
     *     ),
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
     *         description="Institutions retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Institution")),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="last_page", type="integer", example=5),
     *                 @OA\Property(property="per_page", type="integer", example=15),
     *                 @OA\Property(property="total", type="integer", example=67)
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Institution::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $perPage = $request->input('per_page', 15);
        $institutions = $query->orderBy('nom')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => InstitutionResource::collection($institutions),
            'meta' => [
                'current_page' => $institutions->currentPage(),
                'last_page' => $institutions->lastPage(),
                'per_page' => $institutions->perPage(),
                'total' => $institutions->total(),
            ],
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/institutions/{id}",
     *     summary="Get institution details",
     *     tags={"Institutions"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Institution ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Institution details retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Institution")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Institution not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $institution = Institution::with(['services', 'actualites'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new InstitutionResource($institution),
        ]);
    }
}
