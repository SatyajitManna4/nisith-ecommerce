<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\WishlistModel;

class CartController extends BaseController
{
    public function add($productId)
    {
        $size = $this->request->getPost('size');
        $quantity = max(1, (int) ($this->request->getPost('quantity') ?? 1));
        $maxLimit = 10;
        $userId = session()->get('users_id');

        $alreadyAtMax = false;
        $limitReached = false;

        if ($userId) {
            $cartModel = new CartModel();

            $existing = $cartModel->where([
                'carts_userid' => $userId,
                'carts_productid' => $productId,
                'carts_size' => $size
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
                    'carts_userid' => $userId,
                    'carts_productid' => $productId,
                    'carts_size' => $size,
                    'carts_quantity' => $quantity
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
                    'size' => $size,
                    'quantity' => $quantity
                ];
            }

            session()->set('guest_cart', $guestCart);
        }

        if ($this->request->isAJAX()) {
            $summary = $this->getCartSummary();

            if ($alreadyAtMax) {
                $message = "Maximum limit of {$maxLimit} items already in your cart.";
            } elseif ($limitReached) {
                $message = "Product added, up to the maximum limit of {$maxLimit} items.";
            } else {
                $message = 'Product added to cart.';
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => $message,
                'cartCount' => $summary['cartCount'],
                'totalAmount' => $summary['totalAmount'],
                'csrfHash' => csrf_hash()
            ]);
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

            $wishlistCount = $wishlistModel
                ->where('wishlist_userid', $userId)
                ->countAllResults();

            $cartModel = new CartModel();

            $rows = $cartModel
                ->select('carts.*, products.products_name, products.products_price, products.products_imageaddress')
                ->join('products', 'products.products_id = carts.carts_productid')
                ->where('carts.carts_userid', $userId)
                ->findAll();

            foreach ($rows as $row) {
                $subtotal = $row['products_price'] * $row['carts_quantity'];
                $totalAmount += $subtotal;

                $cartItems[] = [
                    'cart_id' => $row['carts_id'],
                    'product_id' => $row['carts_productid'],
                    'name' => $row['products_name'],
                    'price' => $row['products_price'],
                    'image' => $row['products_imageaddress'] ?? '',
                    'size' => $row['carts_size'],
                    'quantity' => $row['carts_quantity'],
                    'subtotal' => $subtotal
                ];
            }
        } else {
            $wishlistCount = count(session()->get('guest_wishlist') ?? []);
            $guestCart = session()->get('guest_cart') ?? [];

            foreach ($guestCart as $key => $item) {
                $product = $productModel->find($item['product_id']);

                if ($product) {
                    $quantity = (int) ($item['quantity'] ?? 1);
                    $subtotal = $product['products_price'] * $quantity;
                    $totalAmount += $subtotal;

                    $cartItems[] = [
                        'cart_id' => $key,
                        'product_id' => $product['products_id'],
                        'name' => $product['products_name'],
                        'price' => $product['products_price'],
                        'image' => $product['products_imageaddress'] ?? '',
                        'size' => $item['size'] ?? null,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal
                    ];
                }
            }
        }

        $cartCount = array_sum(array_column($cartItems, 'quantity'));

        return view('cart/index', [
            'cartItems'      => $cartItems,
            'cartItemsCount' => $cartCount,
            'cartCount'      => $cartCount,
            'wishlistCount'  => $wishlistCount,
            'totalAmount'    => $totalAmount
        ]);
    }

    public function remove($id)
    {
        $userId = session()->get('users_id');
        $removed = false;

        if ($userId) {
            $cartModel = new CartModel();
            $existing = $cartModel->where([
                'carts_id' => $id,
                'carts_userid' => $userId
            ])->first();

            if ($existing) {
                $removed = (bool) $cartModel->delete($id);
            }
        } else {
            $guestCart = session()->get('guest_cart') ?? [];

            if (isset($guestCart[$id])) {
                unset($guestCart[$id]);
                session()->set('guest_cart', $guestCart);
                $removed = true;
            }
        }

        if ($this->request->isAJAX()) {
            $summary = $this->getCartSummary();

            return $this->response->setJSON([
                'success' => $removed,
                'message' => $removed ? 'Item removed from cart.' : 'Item could not be found.',
                'cartCount' => $summary['cartCount'],
                'totalAmount' => $summary['totalAmount'],
                'csrfHash' => csrf_hash()
            ]);
        }

        return redirect()->to('/cart')->with(
            $removed ? 'info' : 'error',
            $removed ? 'Item removed from cart.' : 'Item could not be found.'
        );
    }

    public function update($id)
    {
        $quantity = (int) $this->request->getPost('quantity');
        $action = $this->request->getPost('action');
        $userId = session()->get('users_id');
        $maxLimit = 10;

        if ($userId) {
            $cartModel = new CartModel();

            $item = $cartModel->where([
                'carts_id' => $id,
                'carts_userid' => $userId
            ])->first();

            if ($item) {
                $newQty = $action
                    ? ($action === 'increase' ? $item['carts_quantity'] + 1 : $item['carts_quantity'] - 1)
                    : $quantity;

                if ($newQty > $maxLimit) {
                    return $this->quantityLimitResponse($maxLimit);
                }

                if ($newQty > 0) {
                    $cartModel->update($id, ['carts_quantity' => $newQty]);
                } else {
                    $cartModel->delete($id);
                }
            }
        } else {
            $guestCart = session()->get('guest_cart') ?? [];

            if (isset($guestCart[$id])) {
                $newQty = $action
                    ? ($action === 'increase' ? $guestCart[$id]['quantity'] + 1 : $guestCart[$id]['quantity'] - 1)
                    : $quantity;

                if ($newQty > $maxLimit) {
                    return $this->quantityLimitResponse($maxLimit);
                }

                if ($newQty > 0) {
                    $guestCart[$id]['quantity'] = $newQty;
                } else {
                    unset($guestCart[$id]);
                }

                session()->set('guest_cart', $guestCart);
            }
        }

        if ($this->request->isAJAX()) {
            $summary = $this->getCartSummary();
            $subtotal = 0;

            if ($userId) {
                $cartModel = new CartModel();

                $row = $cartModel
                    ->select('products.products_price, carts.carts_quantity')
                    ->join('products', 'products.products_id = carts.carts_productid')
                    ->where('carts.carts_id', $id)
                    ->where('carts.carts_userid', $userId)
                    ->first();

                if ($row) {
                    $subtotal = $row['products_price'] * $row['carts_quantity'];
                }
            } else {
                $guestCart = session()->get('guest_cart') ?? [];

                if (isset($guestCart[$id])) {
                    $product = (new ProductModel())->find($guestCart[$id]['product_id']);

                    if ($product) {
                        $subtotal = $product['products_price'] * $guestCart[$id]['quantity'];
                    }
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Cart updated.',
                'subtotal' => $subtotal,
                'totalAmount' => $summary['totalAmount'],
                'cartCount' => $summary['cartCount'],
                'csrfHash' => csrf_hash()
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Cart updated.');
    }

    private function quantityLimitResponse($maxLimit)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Maximum limit of {$maxLimit} items reached.",
                'csrfHash' => csrf_hash()
            ]);
        }

        return redirect()->to('/cart')->with('info', "Maximum limit of {$maxLimit} items reached.");
    }

    private function getCartSummary()
    {
        $userId = session()->get('users_id');
        $cartCount = 0;
        $totalAmount = 0;

        if ($userId) {
            $rows = (new CartModel())
                ->select('carts.carts_quantity, products.products_price')
                ->join('products', 'products.products_id = carts.carts_productid')
                ->where('carts.carts_userid', $userId)
                ->findAll();

            foreach ($rows as $row) {
                $quantity = (int) $row['carts_quantity'];
                $cartCount += $quantity;
                $totalAmount += $row['products_price'] * $quantity;
            }
        } else {
            $guestCart = session()->get('guest_cart') ?? [];
            $productModel = new ProductModel();

            foreach ($guestCart as $item) {
                $quantity = (int) $item['quantity'];
                $cartCount += $quantity;

                $product = $productModel->find($item['product_id']);

                if ($product) {
                    $totalAmount += $product['products_price'] * $quantity;
                }
            }
        }

        return [
            'cartCount' => $cartCount,
            'totalAmount' => $totalAmount
        ];
    }
}