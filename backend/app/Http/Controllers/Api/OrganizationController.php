<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrganizationResource;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        return OrganizationResource::collection(Organization::query()->latest()->paginate());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
        ]);

        $org = Organization::create($data);
        return new OrganizationResource($org);
    }

    public function show(Organization $organization)
    {
        return new OrganizationResource($organization);
    }

    public function update(Request $request, Organization $organization)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
        ]);
        $organization->fill($data)->save();
        return new OrganizationResource($organization);
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();
        return response()->json();
    }
}

