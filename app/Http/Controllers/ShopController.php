<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Shop::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $shops = $query->with('foods')->get();
        return view('shops.index', compact('shops'));
    }

    public function show(Shop $shop)
    {
        $shop->load('foods');
        return view('shops.show', compact('shop'));
    }
}
