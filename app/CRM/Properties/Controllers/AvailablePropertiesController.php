<?php

namespace App\CRM\Properties\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\CRM\Properties\Request\AvailableForOperationsRequest;
use App\CRM\Properties\Queries\AvailableForOperationsQuery;
use App\Models\Property;
use App\CRM\Properties\Resources\AvailablePropertyResource;

class AvailablePropertiesController extends Controller
{
    public function index(AvailableForOperationsRequest $request, AvailableForOperationsQuery $availableQuery)
    {

    $filters = $request->validated();
    $builder = $availableQuery->apply(Property::query(), $request->user(), $filters);
    $perPage = min((int)($filters['per_page'] ?? 20), 50);
    $paginated = $builder->paginate($perPage);

    return response()->json([
        'data' => AvailablePropertyResource::collection($paginated->items()),
        'meta' => [
            'current_page' => $paginated->currentPage(),
            'per_page' => $paginated->perPage(),
            'total' => $paginated->total(),
            'last_page' => $paginated->lastPage(),
        ],
    ]);
    }
}
