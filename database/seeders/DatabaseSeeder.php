<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catCoffee = Category::create(['name_km' => 'កាហ្វេ', 'name_en' => 'Coffee']);
        $catTea = Category::create(['name_km' => 'តែ និង ភេសជ្ជៈពិសេស', 'name_en' => 'Tea & Special']);

        $drinks = [
            ['category_id' => $catCoffee->id, 'name_km' => 'កាហ្វេខ្មៅទឹកកក', 'name_en' => 'Iced Black Coffee', 'price' => 1.50, 'image' => 'images/drinks/iced_black.jpg'],
            ['category_id' => $catCoffee->id, 'name_km' => 'អាយឡាតេ', 'name_en' => 'Iced Latte', 'price' => 2.00, 'image' => 'images/drinks/iced_latte.jpg'],
            ['category_id' => $catCoffee->id, 'name_km' => 'កាហ្វេទឹកដោះគោ', 'name_en' => 'Iced Milk Coffee', 'price' => 1.75, 'image' => 'images/drinks/milk_coffee.jpg'],
            ['category_id' => $catCoffee->id, 'name_km' => 'អាយកាពូឈីណូ', 'name_en' => 'Iced Cappuccino', 'price' => 2.25, 'image' => 'images/drinks/cappuccino.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'ជាសិនសូដា', 'name_en' => 'Passion Soda', 'price' => 2.00, 'image' => 'images/drinks/passion_soda.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'ជាសិនទឹកដោះគោ', 'name_en' => 'Passion Milk', 'price' => 2.25, 'image' => 'images/drinks/passion_milk.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'ជាសិនគ្រីម', 'name_en' => 'Passion Cream', 'price' => 2.50, 'image' => 'images/drinks/passion_cream.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'សូកូឡាទឹកដោះគោ', 'name_en' => 'Iced Chocolate Milk', 'price' => 2.25, 'image' => 'images/drinks/chocolate_milk.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'តែបៃតងទឹកដោះគោ', 'name_en' => 'Green Milk Tea', 'price' => 2.00, 'image' => 'images/drinks/green_tea.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'តែមេអំបៅក្រូចឆ្មា', 'name_en' => 'Butterfly Pea Lemon Tea', 'price' => 1.75, 'image' => 'images/drinks/butterfly_lemon.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'តែក្រហមក្រូចឆ្មា', 'name_en' => 'Red Lemon Tea', 'price' => 1.75, 'image' => 'images/drinks/red_lemon.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'តែគុជត្រាវ', 'name_en' => 'Taro Bubble Tea', 'price' => 2.50, 'image' => 'images/drinks/taro_tea.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'សារ៉ូទឹកដោះគោ', 'name_en' => 'Syrup Milk', 'price' => 1.75, 'image' => 'images/drinks/syrup_milk.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'ម៉ាឆាគ្រីម', 'name_en' => 'Matcha Cream', 'price' => 2.75, 'image' => 'images/drinks/matcha_cream.jpg'],
            ['category_id' => $catTea->id, 'name_km' => 'តែមេអំបៅទឹកដោះគោ', 'name_en' => 'Butterfly Pea Milk Tea', 'price' => 2.00, 'image' => 'images/drinks/butterfly_milk.jpg'],
        ];

        foreach ($drinks as $drink) {
            Product::create($drink);
        }
    }
}