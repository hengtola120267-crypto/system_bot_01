<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CoffeeShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name_km', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%");
        }

        $products = $query->get();
        return view('shopping.show_menu', compact('products'));
    }

    public function submitOrder(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'phone'          => 'required|string|max:50',
            'payment_method' => 'required|string',
            'items'          => 'required|array|min:1',
            'total_cups'     => 'required|integer|min:1',
            'total_price'    => 'required|numeric|min:0',
        ]);

        $locationAddress = $request->location_address ?? 'ភ្នំពេញ (ទីតាំងលើផែនទី)';
        $mapCoordinates  = $request->map_coordinates ?? '11.5564, 104.9282';

        $order = DB::transaction(function () use ($request, $locationAddress, $mapCoordinates) {
            // ១. បង្កើត Order
            $order = Order::create([
                'customer_name'    => $request->customer_name,
                'phone'            => $request->phone,
                'location_address' => $locationAddress,
                'map_coordinates'  => $mapCoordinates,
                'payment_method'   => $request->payment_method,
                'total_cups'       => $request->total_cups,
                'total_price'      => $request->total_price,
                'items'            => $request->items,
                'status'           => 'ថ្មី (New Order)',
            ]);

            // ២. រក ឬបង្កើត Customer ហើយបូកចំនួនដងកម្ម៉ង់ និងចំណាយសរុប
            $customer = Customer::where('phone', $request->phone)->first();

            if ($customer) {
                $customer->update([
                    'customer_name'    => $request->customer_name,
                    'location_address' => $locationAddress,
                    'total_orders'     => ($customer->total_orders ?? 0) + 1,
                    'total_spent'      => ($customer->total_spent ?? 0) + $request->total_price,
                ]);
            } else {
                Customer::create([
                    'customer_name'    => $request->customer_name,
                    'phone'            => $request->phone,
                    'location_address' => $locationAddress,
                    'total_orders'     => 1,
                    'total_spent'      => $request->total_price,
                ]);
            }

            // ៣. បូកចំនួនលក់តាមភេសជ្ជៈនីមួយៗ (ទាំងក្នុង order_items បើមាន និង column sold_qty បើមាន)
            foreach ($request->items as $key => $item) {
                $productId = is_array($item)
                    ? ($item['product_id'] ?? $item['id'] ?? $key)
                    : $key;
                $qty = is_array($item)
                    ? (int) ($item['quantity'] ?? $item['qty'] ?? 1)
                    : (int) $item;

                if ($qty <= 0) {
                    continue;
                }

                $product = Product::find($productId);
                if ($product && Schema::hasColumn('products', 'sold_qty')) {
                    $product->increment('sold_qty', $qty);
                }

                if ($product && Schema::hasTable('order_items')) {
                    DB::table('order_items')->insert([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $qty,
                        'price'      => is_array($item) ? ($item['price'] ?? $product->price) : $product->price,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return $order;
        });

        return response()->json([
            'success' => true,
            'message' => 'ការកម្ម៉ងទទួលបានដោយជោគជ័យ!',
            'order'   => $order,
        ]);
    }
}