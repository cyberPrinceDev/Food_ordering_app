<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;

class MenuController extends Controller
{
    //
    public function categories()
    {
        // use two-argument where to avoid argument count mismatch
        $categories = Category::where('is_active', true)->get();
        return response()->json([
            'categories' => $categories
        ]);
    }

    public function index(Request $request)
    {
        $query = MenuItem::with('category')->where('is_available', true);

        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $menuItems = $query->paginate(10);

        return response()->json([
            'menu_items' => $menuItems
        ], 200);
    }
}
