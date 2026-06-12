<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\DeliveryZone;
use Illuminate\Support\Facades\Validator;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    //
    public function zones()
    {
        $zones = DeliveryZone::where('is_active', true)->get();
        return response()->json($zones);
    }

    public function initializeOrder(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'delivery_zone_id' => 'required|exists:delivery_zones,id',
            'delivery_address' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $zone = DeliveryZone::find($request->delivery_zone_id);
        $delivery_fee = $zone->delivery_fee;

        $foodSubtotal = 0;
        $itemsToProcess = [];

        // 1. Double-check your calculation loop to ensure keys are explicitly set
        foreach ($request->items as $itemData) {
            $menuItem = MenuItem::find($itemData['menu_item_id']);
            
            if (!$menuItem || !$menuItem->is_available) {
                return response()->json([
                    'message' => "Sorry, item is currently out of stock."
                ], 400);
            }

            $itemCost = $menuItem->price * $itemData['quantity'];
            $foodSubtotal += $itemCost;

            // CRITICAL: Ensure 'price_at_purchase' matches your column naming exactly
            $itemsToProcess[] = [
                'menu_item_id' => $menuItem->id,
                'quantity' => $itemData['quantity'],
                'price_at_purchase' => $menuItem->price // <--- Double-check this line!
            ];
        }

        $totalAmmount = $foodSubtotal + $delivery_fee;
        $paymentReference = 'PAY_' . Str::upper(Str::random(10));

        DB::beginTransaction();
        try {
            $order = Order::create([
                'customer_id' => $request->user()->id,
                'delivery_zone_id' => $zone->id,
                'delivery_address' => $request->delivery_address,
                'food_subtotal' => $foodSubtotal,
                'delivery_fee' => $delivery_fee,
                'total_amount' => $totalAmmount,
                'payment_reference' => $paymentReference,
                'status' => 'pending_payment',
            ]);

            foreach ($itemsToProcess as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            DB::commit();

            return response()->json([
                'message' => 'Order initialized successfully',
                'order_id' => $order->id,
                'payment_reference' => $paymentReference,
                'breakdown' => [
                    'food_subtotal' => $foodSubtotal,
                    'delivery_fee' => $delivery_fee,
                    'total_amount' => $totalAmmount,
                ],
                'checkout_details' => [
                    'delivery_zone' => $zone->zone_name,
                    'delivery_address' => $order->delivery_address,
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'An error occurred while initializing the order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
