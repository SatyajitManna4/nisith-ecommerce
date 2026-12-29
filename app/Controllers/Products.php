<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;

class Products extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products     = $productModel->findAll();

        $wishlistedIds = [];

        if (session()->get('users_id')) {
            $wishlistModel = new WishlistModel();
            $wishlistedIds = $wishlistModel
                ->where('wishlist_userid', session()->get('users_id'))
                ->findColumn('wishlist_productid') ?? [];
        } else {
            $wishlistedIds = session()->get('guest_wishlist') ?? [];
        }

        
        $wishlistedIds = array_map('intval', $wishlistedIds);

        return view('products/index', [
            'products'      => $products,
            'wishlistCount' => count($wishlistedIds),
            'wishlistedIds' => $wishlistedIds,
        ]);
    }
}
