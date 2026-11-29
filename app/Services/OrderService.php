<?php

namespace App\Services;

use App\Enums\Currency;
use App\Enums\Order\DeliveryMethod;
use App\Enums\Order\OrderStatus;
use App\Enums\Payment\PaymentStatus;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\NpCity;
use App\Models\NpWarehouse;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(Cart $cart, array $data, ?Customer $customer): Order
    {
        return DB::transaction(function () use ($cart, $data, $customer) {
            $totalAmount = $cart->getTotalPrice();

            $payment = Payment::query()->create([
                'provider' => $data['payment_method'],
                'amount' => $totalAmount,
                'currency' => Currency::UAH,
                'status' => PaymentStatus::PENDING,
            ]);

            $order = Order::query()->create([
                'customer_id' => $customer?->id,
                'payment_id' => $payment->id,
                'cart_id' => $cart->id,
                'status' => OrderStatus::PENDING,
                'delivery_method' => $data['delivery_method'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'total_amount' => $totalAmount,
                'shipping_address' => $this->buildShippingAddress($data),
            ]);

            foreach ($cart->cartItems as $cartItem) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_variant_id' => $cartItem->productVariant->id,
                    'product_name' => $cartItem->productVariant->product->name,
                    'sku' => $cartItem->productVariant->sku,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->productVariant->product->price,
                ]);
            }

            return $order;
        });
    }

    protected function buildShippingAddress(array $data): array
    {
        return match (DeliveryMethod::from($data['delivery_method'])) {
            DeliveryMethod::NOVA_POST => $this->buildNovaPostAddress($data),
            DeliveryMethod::PICKUP => ['address' => 'Kyiv, Baseina 12']
        };
    }

    protected function buildNovaPostAddress(array $data): array
    {
        $city = NpCity::query()->where('ref', $data['city_ref'])->first();
        $warehouse = NpWarehouse::query()->where('ref', $data['warehouse_ref'])->first();

        return [
            'city' => $city->name,
            'city_ref' => $city->ref,
            'warehouse' => $warehouse->name,
            'warehouse_number' => $warehouse->number,
            'warehouse_ref' => $warehouse->ref,
        ];
    }
}
