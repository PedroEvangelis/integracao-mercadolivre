<?php

namespace App\Vehicle\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Vehicle\Models\Vehicle;
use App\Http\Requests\VehicleStoreRequest;
use App\Http\Requests\VehicleUpdateRequest;
use App\Vehicle\Services\VehicleService;
use Knuckles\Attributes\Group;
use Knuckles\Attributes\Response;

#[Group('Vehicles')]
class VehicleController extends Controller
{
    public function __construct(
        private VehicleService $vehicleService
    ) {}

    #[Response(['application/json'], 200, '{"data": [...], "current_page": 1, "per_page": 20, "total": 100}')]
    public function index(Request $request)
    {
        $query = $request->user()->vehicles()
            ->with('attributes');

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $vehicles = $query->paginate(20);

        return response()->json($vehicles);
    }

    #[Response(['application/json'], 201, '{"data": {...}, "message": "Vehicle created and publish initiated"}')]
    public function store(VehicleStoreRequest $request)
    {
        $company = $request->user();
        $validated = $request->validated();
        $validated['company_id'] = $company->id;

        $vehicle = $this->vehicleService->create($validated);

        $this->vehicleService->publish($vehicle);

        return response()->json([
            'data' => $vehicle->load('attributes'),
        ], 201);
    }

    public function show(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicle($request, $vehicle);

        return response()->json([
            'data' => $vehicle->load(['attributes', 'publications']),
        ]);
    }

    public function update(VehicleUpdateRequest $request, Vehicle $vehicle)
    {
        $this->authorizeVehicle($request, $vehicle);

        $vehicle = $this->vehicleService->update($vehicle, $request->validated());

        return response()->json([
            'data' => $vehicle->load('attributes'),
        ]);
    }

    public function destroy(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicle($request, $vehicle);

        $vehicle->delete();

        return response()->json(null, 204);
    }

    #[Response(['application/json'], 200, '{"data": {...}, "message": "Vehicle publish processed", "data": {...}}')]
    public function publish(Request $request, Vehicle $vehicle)
    {
        $this->authorizeVehicle($request, $vehicle);

        $integrationId = $request->query('integration_id');

        $result = $this->vehicleService->publish($vehicle, $integrationId);

        return response()->json([
            'message' => 'Vehicle publish processed',
            'data' => $result,
        ]);
    }

    private function authorizeVehicle(Request $request, Vehicle $vehicle): void
    {
        if ($vehicle->company_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
    }
}