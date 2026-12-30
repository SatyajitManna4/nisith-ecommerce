<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;

class WishlistController extends BaseController
{
    public function toggleadd($productId)
    {
        $productId    = (int) $productId;
        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if (! $product) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Product not found.']);
            }
            return redirect()->back()->with('error', 'Product not found.');
        }

        if (session()->get('users_id')) {
            $wishlistModel = new WishlistModel();
            $userId        = session()->get('users_id');

            $exists = $wishlistModel
                ->where('wishlist_userid', $userId)
                ->where('wishlist_productid', $productId)
                ->first();

            if ($exists) {
                if ($this->request->isAJAX()) {
                    $count = $wishlistModel->where('wishlist_userid', $userId)->countAllResults();
                    return $this->response->setJSON(['status' => 'info', 'message' => 'Already in wishlist.', 'count' => $count]);
                }
                return redirect()->back()->with('info', 'Product is already in your wishlist.');
            }

            $wishlistModel->insert([
                'wishlist_userid'    => $userId,
                'wishlist_productid' => $productId,
            ]);

            $count = $wishlistModel->where('wishlist_userid', $userId)->countAllResults();
        } else {
            $guestWishlist = array_map('intval', session()->get('guest_wishlist') ?? []);

            if (in_array($productId, $guestWishlist, true)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['status' => 'info', 'message' => 'Already in wishlist.', 'count' => count($guestWishlist)]);
                }
                return redirect()->back()->with('info', 'Product is already in your wishlist.');
            }

            $guestWishlist[] = $productId;
            session()->set('guest_wishlist', $guestWishlist);
            $count = count($guestWishlist);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Product added to the wishlist.',
                'count'   => $count,
            ]);
        }

        // return redirect()->back()->with('success', 'Product added to the wishlist.');
        return redirect()->to('/')->with('success', 'Product added to the wishlist.');
    }

    public function index()
    {
        $products = [];

        if (session()->get('users_id')) {
            $wishlistModel = new WishlistModel();
            $products = $wishlistModel
                ->select('products.*')
                ->join('products', 'products.products_id = wishlist.wishlist_productid')
                ->where('wishlist.wishlist_userid', session()->get('users_id'))
                ->findAll();
        } else {
            $guestWishlist = array_map('intval', session()->get('guest_wishlist') ?? []);
            if (! empty($guestWishlist)) {
                $productModel = new ProductModel();
                $products = $productModel->whereIn('products_id', $guestWishlist)->findAll();
            }
        }

        return view('wishlist/index', [
            'products'      => $products,
            'wishlistCount' => count($products),
        ]);
    }

    public function toggleremove($productId)
    {
        $productId = (int) $productId;

        if (session()->get('users_id')) {
            $wishlistModel = new WishlistModel();
            $wishlistModel
                ->where('wishlist_userid', session()->get('users_id'))
                ->where('wishlist_productid', $productId)
                ->delete();
        } else {
            $guestWishlist = array_map('intval', session()->get('guest_wishlist') ?? []);
            $guestWishlist = array_values(array_diff($guestWishlist, [$productId]));
            session()->set('guest_wishlist', $guestWishlist);
        }

        return redirect()->to('/')->with('success', 'Product removed from your wishlist.');
        // return redirect()->back()->with('success', 'Product removed from your wishlist.');
    }

    public function remove($productId)
    {
        $productId = (int) $productId;

        if (session()->get('users_id')) {
            $wishlistModel = new WishlistModel();
            $wishlistModel
                ->where('wishlist_userid', session()->get('users_id'))
                ->where('wishlist_productid', $productId)
                ->delete();
        } else {
            $guestWishlist = array_map('intval', session()->get('guest_wishlist') ?? []);
            $guestWishlist = array_values(array_diff($guestWishlist, [$productId]));
            session()->set('guest_wishlist', $guestWishlist);
        }

        // return redirect()->to('wishlist')->with('success', 'Product removed from your wishlist.');
        return redirect()->back()->with('success', 'Product removed from your wishlist.');
    }

    
}





