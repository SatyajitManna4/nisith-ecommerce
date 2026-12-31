<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\WishlistModel;

class CartController extends BaseController
{
    public function add($productId)
{
    $size = $this->request->getPost('size');
    $maxLimit = 10;
    $quantity = max(1, (int) ($this->request->getPost('quantity') ?? 1));
    $userId = session()->get('users_id');
    
    $limitReached = false;
    $alreadyAtMax = false;

    if ($userId) {
        $cartModel = new CartModel();
        $existing = $cartModel->where([
            'carts_userid'    => $userId,
            'carts_productid' => $productId,
            'carts_size'      => $size
        ])->first();

        if ($existing) {
            if ($existing['carts_quantity'] >= $maxLimit) {
                $alreadyAtMax = true;
            } else {
                $newQuantity = $existing['carts_quantity'] + $quantity;
                if ($newQuantity >= $maxLimit) {
                    $newQuantity = $maxLimit;
                    $limitReached = true;
                }
                $cartModel->update($existing['carts_id'], [
                    'carts_quantity' => $newQuantity
                ]);
            }
        } else {
            if ($quantity >= $maxLimit) {
                $quantity = $maxLimit;
                $limitReached = true;
            }
            $cartModel->insert([
                'carts_userid'    => $userId,
                'carts_productid' => $productId,
                'carts_size'      => $size,
                'carts_quantity'  => $quantity
            ]);
        }
    } else {
        $guestCart = session()->get('guest_cart') ?? [];
        $key = $productId . '_' . $size;

        if (isset($guestCart[$key])) {
            if ($guestCart[$key]['quantity'] >= $maxLimit) {
                $alreadyAtMax = true;
            } else {
                $newQuantity = $guestCart[$key]['quantity'] + $quantity;
                if ($newQuantity >= $maxLimit) {
                    $newQuantity = $maxLimit;
                    $limitReached = true;
                }
                $guestCart[$key]['quantity'] = $newQuantity;
            }
        } else {
            if ($quantity >= $maxLimit) {
                $quantity = $maxLimit;
                $limitReached = true;
            }
            $guestCart[$key] = [
                'product_id' => (int) $productId,
                'size'       => $size,
                'quantity'   => $quantity
            ];
        }
        session()->set('guest_cart', $guestCart);
    }

   
    if ($alreadyAtMax) {
        return redirect()->back()->with('info', "Maximum limit of {$maxLimit} items already in your cart.");
    }

    if ($limitReached) {
        return redirect()->back()->with('info', "Product added, up to the maximum limit of {$maxLimit} items.");
    }

    return redirect()->back()->with('success', 'Product added to cart.');
}



    public function index()
    {
        $userId = session()->get('users_id');
        $productModel = new ProductModel();
        $cartItems = [];
        $wishlistCount = 0;
        $totalAmount = 0;

        if ($userId) {

            $wishlistModel = new WishlistModel();
            $wishlistCount = $wishlistModel->where('wishlist_userid', $userId)->countAllResults();


            $cartModel = new CartModel();
            $rows = $cartModel->select('carts.*, products.products_name, products.products_price, products.products_imageaddress')
                ->join('products', 'products.products_id = carts.carts_productid')
                ->where('carts.carts_userid', $userId)
                ->findAll();

            foreach ($rows as $row) {
                $subtotal = $row['products_price'] * $row['carts_quantity'];
                $totalAmount += $subtotal;

                $cartItems[] = [
                    'cart_id'    => $row['carts_id'],
                    'product_id' => $row['carts_productid'],
                    'name'       => $row['products_name'],
                    'price'      => $row['products_price'],
                    'image'      => $row['products_imageaddress'] ?? '',
                    'size'       => $row['carts_size'],
                    'quantity'   => $row['carts_quantity'],
                    'subtotal'   => $subtotal,
                ];
            }
        } else {
            $wishlistedIds = session()->get('guest_wishlist') ?? [];
            $wishlistCount = count($wishlistedIds);


            $guestCart = session()->get('guest_cart') ?? [];
            foreach ($guestCart as $key => $item) {
                $product = $productModel->find($item['product_id']);
                if ($product) {
                    $qty = (int) ($item['quantity'] ?? 1);
                    $subtotal = $product['products_price'] * $qty;
                    $totalAmount += $subtotal;
                    $cartItems[] = [
                        'cart_id'    => $key,
                        'product_id' => $product['products_id'],
                        'name'       => $product['products_name'],
                        'price'      => $product['products_price'],
                        'image'      => $product['products_imageaddress'] ?? '',
                        'size'       => $item['size'] ?? null,
                        'quantity'   => $qty,
                        'subtotal'   => $subtotal,
                    ];
                }
            }
        }

        return view('cart/index', [
            'cartItems'     => $cartItems,
            'wishlistCount' => $wishlistCount,
            'totalAmount'   => $totalAmount,
        ]);
    }


    public function remove($id)
    {
        $userId = session()->get('users_id');

        if ($userId) {
            $cartModel = new CartModel();
            $cartModel->where(['carts_id' => $id, 'carts_userid' => $userId])->delete();
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            unset($guestCart[$id]);
            session()->set('guest_cart', $guestCart);
        }

        return redirect()->to('/cart')->with('info', 'Item removed from cart.');
    }

    public function update($id)
{
    $quantity = (int) $this->request->getPost('quantity');
    $action   = $this->request->getPost('action');
    $userId   = session()->get('users_id');
    $maxLimit = 10;

    if ($userId) {
        $cartModel = new CartModel();
        $item = $cartModel->where(['carts_id' => $id, 'carts_userid' => $userId])->first();

        if ($item) {
            if ($action) {
                $newQty = ($action === 'increase') ? $item['carts_quantity'] + 1 : $item['carts_quantity'] - 1;
            } else {
                $newQty = $quantity;
            }

            
            if ($newQty > $maxLimit) {
                return redirect()->to('/cart')->with('info', "Maximum limit of {$maxLimit} items reached.");
            }

            if ($newQty > 0) {
                $cartModel->update($id, ['carts_quantity' => $newQty]);
            } else {
                $cartModel->delete($id);
            }
        }
    } else {
        $guestCart = session()->get('guest_cart');
        if (isset($guestCart[$id])) {
            if ($action) {
                $newQty = ($action === 'increase') ? $guestCart[$id]['quantity'] + 1 : $guestCart[$id]['quantity'] - 1;
            } else {
                $newQty = $quantity;
            }

            
            if ($newQty > $maxLimit) {
                return redirect()->to('/cart')->with('info', "Maximum limit of {$maxLimit} items reached.");
            }

            if ($newQty > 0) {
                $guestCart[$id]['quantity'] = $newQty;
            } else {
                unset($guestCart[$id]);
            }
            session()->set('guest_cart', $guestCart);
        }
    }

    return redirect()->to('/cart')->with('success', 'Cart updated.');
}

}
