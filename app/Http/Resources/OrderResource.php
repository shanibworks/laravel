<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'order_number'    => $this->order_number,
            'user_id'         => $this->user_id,
            'user'            => new UserResource($this->whenLoaded('user')),
            'address_id'      => $this->address_id,
            'address'         => new AddressResource($this->whenLoaded('address')),
            'status'          => $this->status,
            'subtotal'        => (float) $this->subtotal,
            'shipping_cost'   => (float) $this->shipping_cost,
            'tax'             => (float) $this->tax,
            'discount'        => (float) $this->discount,
            'total'           => (float) $this->total,
            'notes'           => $this->notes,
            'payment_method'  => $this->payment_method,
            'payment_status'  => $this->payment_status,
            'shipping_method' => $this->shipping_method,
            'tracking_number' => $this->tracking_number,
            'items'           => OrderItemResource::collection($this->whenLoaded('items')),
            'shipped_at'      => $this->shipped_at,
            'delivered_at'    => $this->delivered_at,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}