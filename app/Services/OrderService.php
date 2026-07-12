<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function list(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Order::with('items')->where('user_id', $user->id);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $perPage = $filters['per_page'] ?? 15;
        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function show(User $user, Order $order): Order
    {
        if ($order->user_id !== $user->id && !$user->isAdmin()) {
            throw ValidationException::withMessages([
                'order' => ['Order not found.'],
            ]);
        }

        return $order->load(['items', 'address', 'user']);
    }

    public function store(User $user, array $data): Order
    {
        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => ['Your cart is empty.'],
            ]);
        }

        // Validate stock availability before creating order
        foreach ($cartItems as $cartItem) {
            if (!$cartItem->product->is_active) {
                throw ValidationException::withMessages([
                    'cart' => ['Product "' . $cartItem->product->name . '" is no longer available.'],
                ]);
            }

            if ($cartItem->product->stock_quantity < $cartItem->quantity) {
                throw ValidationException::withMessages([
                    'cart' => ['Insufficient stock for "' . $cartItem->product->name . '". Available: ' . $cartItem->product->stock_quantity],
                ]);
            }
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shippingCost = 0;
        $tax = $subtotal * 0.10;
        $discount = 0;
        $total = $subtotal + $shippingCost + $tax - $discount;

        $order = Order::create([
            'user_id'        => $user->id,
            'address_id'     => $data['address_id'],
            'status'         => Order::STATUS_PENDING,
            'subtotal'       => $subtotal,
            'shipping_cost'  => $shippingCost,
            'tax'            => $tax,
            'discount'       => $discount,
            'total'          => $total,
            'notes'          => $data['notes'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'payment_status' => Order::PAYMENT_PENDING,
            'shipping_method' => $data['shipping_method'] ?? null,
        ]);

        foreach ($cartItems as $cartItem) {
            $order->items()->create([
                'product_id'   => $cartItem->product_id,
                'product_name' => $cartItem->product->name,
                'price'        => $cartItem->product->price,
                'quantity'     => $cartItem->quantity,
                'subtotal'     => $cartItem->product->price * $cartItem->quantity,
            ]);

            // Decrease stock
            $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
        }

        // Clear cart
        Cart::where('user_id', $user->id)->delete();

        return $order->load('items');
    }

    public function cancel(User $user, Order $order): Order
    {
        if ($order->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'order' => ['Order not found.'],
            ]);
        }

        // Only pending orders may be cancelled per documentation
        if ($order->status !== Order::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'order' => ['Order cannot be cancelled in its current status.'],
            ]);
        }

        $order->update(['status' => Order::STATUS_CANCELLED]);

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
        }

        return $order->fresh('items');
    }
}