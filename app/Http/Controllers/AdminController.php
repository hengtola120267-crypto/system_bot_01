<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    private function getActiveOrdersCount(): int
    {
        return (int) Order::whereNotIn(DB::raw('LOWER(COALESCE(status, ""))'), [
            'completed', 'រួចរាល់',
            'cancelled', 'canceled', 'លុប',
        ])->count();
    }

    public function dashboard()
    {
        $products = Product::all();
        $orders = Order::latest()->get();
        $customers = Customer::all();
        $ordersCount = $this->getActiveOrdersCount();

        // ចំណូលប្រចាំថ្ងៃ (ថ្ងៃនេះ)
        $dailyIncome = (float) Order::whereDate('created_at', today())->sum('total_price');
        $todayRevenue = $dailyIncome;

        // ការកម្ម៉ង់ថ្ងៃនេះ និងកំពុងរង់ចាំ
        $todayOrdersCount = (int) Order::whereDate('created_at', today())->count();
        $pendingOrdersCount = (int) $orders->filter(function ($order) {
            return strtolower((string) ($order->status ?? '')) === 'pending';
        })->count();

        // អតិថិជនថ្មីថ្ងៃនេះ
        $newCustomersCount = 0;
        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'created_at')) {
            $newCustomersCount = (int) Customer::whereDate('created_at', today())->count();
        }

        // ចំណាយប្រចាំថ្ងៃ (ថ្ងៃនេះ)
        $hasExpensesTable = Schema::hasTable('expenses');
        $dailyExpense = $hasExpensesTable
            ? (float) DB::table('expenses')->whereDate('created_at', today())->sum('amount')
            : 0.0;

        // ១. ទិន្នន័យក្រាហ្វ Sales Trend ប្រចាំថ្ងៃ (៧ ថ្ងៃចុងក្រោយ)
        $khmerDays = [
            'Mon' => 'ច័ន្ទ',
            'Tue' => 'អង្គារ',
            'Wed' => 'ពុធ',
            'Thu' => 'ព្រហស្បតិ៍',
            'Fri' => 'សុក្រ',
            'Sat' => 'សៅរ៍',
            'Sun' => 'អាទិត្យ',
        ];
        $dailyLabels = [];
        $dailyValues = [];
        foreach (range(6, 0) as $daysAgo) {
            $d = today()->subDays($daysAgo);
            $dayShort = $d->format('D');
            $dailyLabels[] = ($khmerDays[$dayShort] ?? $dayShort) . ' (' . $d->format('d/m') . ')';
            $dailyValues[] = (float) Order::whereDate('created_at', $d->toDateString())
                ->whereNotIn(DB::raw('LOWER(COALESCE(status, ""))'), ['cancelled', 'canceled'])
                ->sum('total_price');
        }
        $dailySalesChart = [
            'labels' => $dailyLabels,
            'values' => $dailyValues,
        ];

        // ២. ទិន្នន័យក្រាហ្វ Sales Trend ប្រចាំខែ (ខែ ១ ដល់ ១២ ឆ្នាំនេះ)
        $monthNames = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
        $monthlyValues = [];
        foreach (range(1, 12) as $m) {
            $monthlyValues[] = (float) Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $m)
                ->whereNotIn(DB::raw('LOWER(COALESCE(status, ""))'), ['cancelled', 'canceled'])
                ->sum('total_price');
        }
        $monthlySalesChart = [
            'labels' => $monthNames,
            'values' => $monthlyValues,
        ];

        // ៣. រាប់ចំនួនលក់តាមភេសជ្ជៈនីមួយៗ សម្រាប់ Top ភេសជ្ជៈលក់ដាច់ជាងគេ
        $soldByProduct = collect();
        if (Schema::hasTable('order_items')) {
            $soldByProduct = DB::table('order_items')
                ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
                ->groupBy('product_id')
                ->pluck('total_qty', 'product_id');
        }

        $itemsFromOrders = [];
        foreach ($orders as $order) {
            if (in_array(strtolower((string) ($order->status ?? '')), ['cancelled', 'canceled'], true)) {
                continue;
            }
            $rawItems = $order->items ?? [];
            $orderItems = is_array($rawItems)
                ? $rawItems
                : (json_decode((string) $rawItems, true) ?: []);

            foreach ($orderItems as $item) {
                $pid = is_array($item) ? ($item['product_id'] ?? $item['id'] ?? null) : null;
                $pname = is_array($item) ? ($item['name_en'] ?? $item['name_km'] ?? $item['name'] ?? null) : null;
                $qty = is_array($item) ? (int) ($item['quantity'] ?? $item['qty'] ?? 1) : (int) $item;

                if ($pid) {
                    $itemsFromOrders['id:' . $pid] = ($itemsFromOrders['id:' . $pid] ?? 0) + $qty;
                } elseif ($pname) {
                    $itemsFromOrders['name:' . strtolower(trim((string) $pname))] = ($itemsFromOrders['name:' . strtolower(trim((string) $pname))] ?? 0) + $qty;
                }
            }
        }

        $hasSoldQtyCol = Schema::hasColumn('products', 'sold_qty');
        $products = $products->map(function ($product) use ($soldByProduct, $itemsFromOrders, $hasSoldQtyCol) {
            $fromTable = (int) ($soldByProduct[$product->id] ?? 0);
            $fromOrderId = (int) ($itemsFromOrders['id:' . $product->id] ?? 0);
            $enKey = 'name:' . strtolower(trim((string) ($product->name_en ?? '')));
            $kmKey = 'name:' . strtolower(trim((string) ($product->name_km ?? '')));
            $fromOrderName = (int) ($itemsFromOrders[$enKey] ?? 0) + (int) ($itemsFromOrders[$kmKey] ?? 0);
            $fromCol = $hasSoldQtyCol ? (int) ($product->sold_qty ?? 0) : 0;

            $product->sold_qty = max($fromTable, $fromOrderId, $fromOrderName, $fromCol);
            return $product;
        })->sortByDesc('sold_qty')->values();

        $topFive = $products->take(5);
        $topProductsChart = [
            'labels' => $topFive->map(fn($p) => $p->name_km ?: ($p->name_en ?: 'ភេសជ្ជៈ'))->values()->all(),
            'values' => $topFive->map(fn($p) => (int) ($p->sold_qty ?? 0))->values()->all(),
        ];

        $topProduct = $products->first();

        return view('admin.dashboard', compact(
            'products',
            'orders',
            'customers',
            'ordersCount',
            'dailyIncome',
            'todayRevenue',
            'todayOrdersCount',
            'pendingOrdersCount',
            'newCustomersCount',
            'dailyExpense',
            'dailySalesChart',
            'monthlySalesChart',
            'topProductsChart',
            'topProduct'
        ));
    }

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $request->session()->put('admin_logged_in', true);

            return redirect()->route('admin.dashboard')->with('success', 'ស្វាគមន៍មកកាន់ Admin Dashboard!');
        }

        return back()->withInput()->with('error', 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ!');
    }

    public function products()
    {
        $products = Product::latest()->get();
        $categories = Category::all();
        $ordersCount = $this->getActiveOrdersCount();

        return view('admin.add-product', compact('products', 'categories', 'ordersCount'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name_km' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'status' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sizes' => 'nullable|array',
            'sweetness_levels' => 'nullable|array',
            'toppings' => 'nullable|array',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/products');
            File::ensureDirectoryExists($uploadDir);

            $file = $request->file('image');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/products/' . $filename;
        }

        $data = [
            'name_km' => $request->name_km,
            'name_en' => $request->name_en,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $imagePath,
        ];

        if (Schema::hasColumn('products', 'cost')) {
            $data['cost'] = $request->cost ?? 0;
        }
        if (Schema::hasColumn('products', 'stock')) {
            $data['stock'] = (int) ($request->stock ?? 0);
        } elseif (Schema::hasColumn('products', 'quantity')) {
            $data['quantity'] = (int) ($request->stock ?? 0);
        }
        if (Schema::hasColumn('products', 'status')) {
            $data['status'] = $request->status ?? 'active';
        }
        if ($request->has('sizes') && Schema::hasColumn('products', 'sizes')) {
            $data['sizes'] = json_encode($request->sizes, JSON_UNESCAPED_UNICODE);
        }
        if ($request->has('sweetness_levels') && Schema::hasColumn('products', 'sweetness_levels')) {
            $data['sweetness_levels'] = json_encode($request->sweetness_levels, JSON_UNESCAPED_UNICODE);
        }
        if ($request->has('toppings') && Schema::hasColumn('products', 'toppings')) {
            $data['toppings'] = json_encode($request->toppings, JSON_UNESCAPED_UNICODE);
        }

        Product::create($data);

        return back()->with('success', 'បានបន្ថែមភេសជ្ជៈថ្មី និងបង្ហាញលើ Homepage រួចរាល់!');
    }

    public function storeCustomer(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'phone'            => 'nullable|string|max:50',
            'email'            => 'nullable|email|max:255',
            'location_address' => 'nullable|string|max:500',
        ]);

        $data = [];

        if (Schema::hasColumn('customers', 'customer_name')) {
            $data['customer_name'] = $request->customer_name;
        }
        if (Schema::hasColumn('customers', 'name')) {
            $data['name'] = $request->customer_name;
        }
        if ($request->filled('phone') && Schema::hasColumn('customers', 'phone')) {
            $data['phone'] = $request->phone;
        }
        if ($request->filled('email') && Schema::hasColumn('customers', 'email')) {
            $data['email'] = $request->email;
        }
        if ($request->filled('location_address') && Schema::hasColumn('customers', 'location_address')) {
            $data['location_address'] = $request->location_address;
        } elseif ($request->filled('address') && Schema::hasColumn('customers', 'address')) {
            $data['address'] = $request->location_address;
        }

        if (Schema::hasColumn('customers', 'total_orders')) {
            $data['total_orders'] = 0;
        }
        if (Schema::hasColumn('customers', 'total_spent')) {
            $data['total_spent'] = 0;
        }

        Customer::create($data);

        return back()->with('success', 'បានបន្ថែមអតិថិជនថ្មីរួចរាល់!');
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name_km' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'status' => 'nullable|string|max:50',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $product->name_km = $request->name_km;
        $product->name_en = $request->name_en;
        $product->price = $request->price;
        $product->category_id = $request->category_id;

        if ($request->filled('cost') || $request->has('cost')) {
            if (Schema::hasColumn('products', 'cost')) {
                $product->cost = $request->cost ?? 0;
            }
        }

        if ($request->filled('stock') || $request->has('stock')) {
            if (Schema::hasColumn('products', 'stock')) {
                $product->stock = (int) ($request->stock ?? 0);
            } elseif (Schema::hasColumn('products', 'quantity')) {
                $product->quantity = (int) ($request->stock ?? 0);
            }
        }

        if ($request->filled('status') && Schema::hasColumn('products', 'status')) {
            $product->status = $request->status;
        }

        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/products');
            File::ensureDirectoryExists($uploadDir);

            if ($product->image && !str_starts_with((string) $product->image, 'http')) {
                $oldFullPath = public_path(ltrim((string) $product->image, '/'));
                if (file_exists($oldFullPath)) {
                    @unlink($oldFullPath);
                }
            }

            $file = $request->file('image');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $file->move($uploadDir, $filename);
            $product->image = 'uploads/products/' . $filename;
        }

        $product->save();

        return back()->with('success', 'បានកែសម្រួលភេសជ្ជៈរួចរាល់!');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && !str_starts_with((string) $product->image, 'http')) {
            $fullPath = public_path(ltrim((string) $product->image, '/'));
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        $product->delete();

        return back()->with('success', 'បានលុបភេសជ្ជៈចេញពីប្រព័ន្ធរួចរាល់!');
    }

    public function orders()
    {
        $orders = Order::latest()->get();
        $ordersCount = $this->getActiveOrdersCount();

        return view('admin.order', compact('orders', 'ordersCount'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;

        if (strtolower($request->status) === 'completed' && Schema::hasColumn('orders', 'payment_status')) {
            $order->payment_status = 'Paid';
        }

        $order->save();

        return back()->with('success', 'បានធ្វើបច្ចុប្បន្នភាពស្ថានភាពកម្ម៉ង់ #' . ($order->order_code ?? $order->id) . ' រួចរាល់!');
    }

    public function categories()
    {
        $categories = Category::withCount('products')->latest()->get();
        $ordersCount = $this->getActiveOrdersCount();

        return view('admin.categories', compact('categories', 'ordersCount'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name_km' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
        ]);

        Category::create([
            'name_km' => $request->name_km,
            'name_en' => $request->name_en,
        ]);

        return back()->with('success', 'បានបន្ថែមប្រភេទភេសជ្ជៈថ្មីរួចរាល់!');
    }

    public function customers()
    {
        $customers = Customer::latest()->get();
        $ordersCount = $this->getActiveOrdersCount();

        return view('admin.customers', compact('customers', 'ordersCount'));
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->forget('admin_logged_in');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'អ្នកបានចាកចេញពីប្រព័ន្ធ Admin រួចរាល់។');
    }
}