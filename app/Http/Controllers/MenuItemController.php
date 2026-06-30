<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;

class MenuItemController extends Controller
{
    public function index(): JsonResponse
    {
        $items = MenuItem::with('category')
            ->get()
            ->map(function ($item) {
                return [
                    'menu_item_id'   => $item->menu_item_id,
                    'menu_item_name' => $item->menu_item_name,
                    'type'           => $item->type,
                    'price'          => number_format($item->price, 2),
                    'category_name'  => $item->category->category_name ?? 'N/A',
                ];
            });

        return response()->json($items);
    }
}