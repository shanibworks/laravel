<?php

namespace App\Http\Controllers\Api\Address;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreAddressRequest;
use App\Http\Requests\Address\UpdateAddressRequest;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use App\Services\AddressService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AddressService $addressService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $addresses = $this->addressService->getUserAddresses($request->user());

        return $this->successResponse([
            'addresses' => AddressResource::collection($addresses),
        ]);
    }

    public function store(StoreAddressRequest $request): JsonResponse
    {
        $address = $this->addressService->store($request->user(), $request->validated());

        return $this->successResponse(
            new AddressResource($address),
            'Address created successfully.',
            201
        );
    }

    public function update(UpdateAddressRequest $request, Address $address): JsonResponse
    {
        $address = $this->addressService->update($request->user(), $address, $request->validated());

        return $this->successResponse(
            new AddressResource($address),
            'Address updated successfully.'
        );
    }

    public function destroy(Request $request, Address $address): JsonResponse
    {
        $this->addressService->destroy($request->user(), $address);

        return $this->successResponse(null, 'Address deleted successfully.');
    }
}