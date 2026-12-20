<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourierController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min((int) $request->query('per_page', 15), 100));
        $sortBy = $request->query('sort_by', $request->query('sort'));
        $sortDir = $request->query('sort_dir', $request->query('direction', 'asc'));

        $couriers = Courier::query()
            ->search($request->query('search'))
            ->filterByLevels($request->query('level'))
            ->sortByOption($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();

        return CourierResource::collection($couriers);
    }

    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = Courier::create($request->validated());

        return CourierResource::make($courier->refresh())
            ->response()
            ->setStatusCode(201);
    }

    public function show(Courier $courier): CourierResource
    {
        return CourierResource::make($courier);
    }

    public function update(UpdateCourierRequest $request, Courier $courier): CourierResource
    {
        $courier->update($request->validated());

        return CourierResource::make($courier->refresh());
    }

    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully.',
        ]);
    }
}
