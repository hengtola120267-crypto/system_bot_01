<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $orders = Order::latest()->get();
        $ordersCount = $orders->count();

        return view('admin.categories', compact('categories', 'orders', 'ordersCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_km' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
        ]);

        Category::create([
            'name_km' => $request->name_km,
            'name_en' => $request->name_en,
        ]);

        return redirect()->route('admin.category.index')->with('success', 'បន្ថែមប្រភេទភេសជ្ជៈបានជោគជ័យ');
    }

    public function edit(Category $category)
    {
        $orders = Order::latest()->get();
        $ordersCount = $orders->count();

        return view('admin.categories_edit', compact('category', 'orders', 'ordersCount'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name_km' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
        ]);

        $category->update([
            'name_km' => $request->name_km,
            'name_en' => $request->name_en,
        ]);

        return redirect()->route('admin.category.index')->with('success', 'កែប្រែប្រភេទភេសជ្ជៈបានជោគជ័យ');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.category.index')->with('success', 'លុបប្រភេទភេសជ្ជៈបានជោគជ័យ');
    }
}