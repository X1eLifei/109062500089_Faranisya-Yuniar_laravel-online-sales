<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
    return [
        'id' => $this->id,
        'order_number' => $this->order_number,
        'status' => $this->status,
        'recipient_name' => $this->recipient_name,
        'recipient_phone' => $this->recipient_phone,
        'shipping_address' => $this->shipping_address,
        'note' => $this->note,
        'subtotal' => (float) $this->subtotal,
        'shipping_cost' => (float) $this->shipping_cost,
        'total' => (float) $this->total,
        'created_at' => $this->created_at?->toISOString(),
        'customer' => $this->whenLoaded('user', fn () => [
            'id' => $this->user->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
        ]),
        'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}