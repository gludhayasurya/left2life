<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FoodDonationResource;
use App\Models\FoodDonation;
use App\Services\FoodDonationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class FoodDonationController extends Controller
{
    public function __construct(private readonly FoodDonationService $service)
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = FoodDonation::query()->with(['donor', 'organization', 'pickup']);
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        return FoodDonationResource::collection($query->latest()->paginate());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'food_type' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'expiry_time' => 'required|date',
        ]);

        $donation = $this->service->createDonation($request->user(), $validated);
        return new FoodDonationResource($donation->load(['donor', 'organization', 'pickup']));
    }

    public function show(FoodDonation $foodDonation)
    {
        return new FoodDonationResource($foodDonation->load(['donor', 'organization', 'pickup']));
    }

    public function update(Request $request, FoodDonation $foodDonation)
    {
        Gate::authorize('update-donation', $foodDonation);
        $validated = $request->validate([
            'food_type' => 'sometimes|string|max:255',
            'quantity' => 'sometimes|integer|min:1',
            'location' => 'sometimes|string|max:255',
            'expiry_time' => 'sometimes|date',
            'status' => 'sometimes|in:pending,assigned,picked_up,delivered,completed',
        ]);
        $donation = $this->service->updateDonation($foodDonation, $validated);
        return new FoodDonationResource($donation->load(['donor', 'organization', 'pickup']));
    }

    public function destroy(FoodDonation $foodDonation)
    {
        Gate::authorize('delete-donation', $foodDonation);
        $this->service->deleteDonation($foodDonation);
        return response()->json([], Response::HTTP_NO_CONTENT);
    }

    public function assign(Request $request, FoodDonation $foodDonation)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
        ]);
        $donation = $this->service->assignToOrganization($foodDonation, (int) $validated['organization_id']);
        return new FoodDonationResource($donation->load(['donor', 'organization', 'pickup']));
    }

    public function schedulePickup(Request $request, FoodDonation $foodDonation)
    {
        $validated = $request->validate([
            'volunteer_name' => 'required|string|max:255',
            'volunteer_phone' => 'required|string|max:50',
            'pickup_time' => 'required|date',
        ]);
        $donation = $this->service->schedulePickup($foodDonation, $validated);
        return new FoodDonationResource($donation->load(['donor', 'organization', 'pickup']));
    }

    public function updateStatus(Request $request, FoodDonation $foodDonation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,assigned,picked_up,delivered,completed',
        ]);
        $donation = $this->service->updateStatus($foodDonation, $validated['status']);
        return new FoodDonationResource($donation->load(['donor', 'organization', 'pickup']));
    }
}

