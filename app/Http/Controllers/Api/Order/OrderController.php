<?php

namespace App\Http\Controllers\Api\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->list($request->user(), $request->all());

        return $this->successResponse([
            'orders'     => OrderResource::collection($orders),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page'    => $orders->lastPage(),
                'per_page'     => $orders->perPage(),
                'total'        => $orders->total(),
            ],
        ]);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $order = $this->orderService->show($request->user(), $order);

        return $this->successResponse(new OrderResource($order));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->store($request->user(), $request->validated());

        return $this->successResponse(
            new OrderResource($order),
            'Order placed successfully.',
            201
        );
    }

    public function cancel(Request $request, Order $order): JsonResponse
    {
        $order = $this->orderService->cancel($request->user(), $order);

        return $this->successResponse(
            new OrderResource($order),
            'Order cancelled successfully.'
        );
    }
}