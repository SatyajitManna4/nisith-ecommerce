<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\WishlistModel;

class Products extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products     = $productModel->findAll();

        $userId         = session()->get('users_id');
        $wishlistedIds  = [];
        $cartItemsCount = 0;

        if ($userId) {
            $wishlistModel = new WishlistModel();
            $wishlistedIds = $wishlistModel
                ->where('wishlist_userid', $userId)
                ->findColumn('wishlist_productid') ?? [];

            $cartModel = new CartModel();
            $cartSum   = $cartModel->selectSum('carts_quantity')
                ->where('carts_userid', $userId)
                ->first();
            $cartItemsCount = (int) ($cartSum['carts_quantity'] ?? 0);
        } else {
            $wishlistedIds = session()->get('guest_wishlist') ?? [];

            $guestCart = session()->get('guest_cart') ?? [];
            foreach ($guestCart as $item) {
                $cartItemsCount += (int) ($item['quantity'] ?? 0);
            }
        }

        $wishlistedIds = array_map('intval', $wishlistedIds);

        return view('products/index', [
            'products'       => $products,
            'wishlistCount'  => count($wishlistedIds),
            'wishlistedIds'  => $wishlistedIds,
            'cartItemsCount' => $cartItemsCount,
        ]);
    }
}
