<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 4.50, 'stock' => 25],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 100],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 50],
            ['name' => 'Highlighter', 'price' => 2.50, 'stock' => 40],
            ['name' => 'Backpack', 'price' => 29.99, 'stock' => 10],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
