<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;

class WishlistController extends BaseController
{
    public function toggleadd($productId)
    {
        $productId = (int) $productId;

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success'  => false,
                    'message'  => 'Product not found.',
                    'csrfHash' => csrf_hash()
                ]);
            }

            return redirect()->back()->with('error', 'Product not found.');
        }

        if (session()->get('users_id')) {
            $userId = session()->get('users_id');
            $wishlistModel = new WishlistModel();

            $exists = $wishlistModel
                ->where('wishlist_userid', $userId)
                ->where('wishlist_productid', $productId)
                ->first();

            if ($exists) {
                $count = (new WishlistModel())
                    ->where('wishlist_userid', $userId)
                    ->countAllResults();

                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success'  => true,
                        'message'  => 'Already in wishlist.',
                        'count'    => $count,
                        'csrfHash' => csrf_hash()
                    ]);
                }

                return redirect()->back()->with('info', 'Product is already in your wishlist.');
            }

            (new WishlistModel())->insert([
                'wishlist_userid'    => $userId,
                'wishlist_productid' => $productId
            ]);

            $count = (new WishlistModel())
                ->where('wishlist_userid', $userId)
                ->countAllResults();
        } else {
            $guestWishlist = array_map('intval', session()->get('guest_wishlist') ?? []);

            if (in_array($productId, $guestWishlist, true)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success'  => true,
                        'message'  => 'Already in wishlist.',
                        'count'    => count($guestWishlist),
                        'csrfHash' => csrf_hash()
                    ]);
                }

                return redirect()->back()->with('info', 'Product is already in your wishlist.');
            }

            $guestWishlist[] = $productId;
            session()->set('guest_wishlist', $guestWishlist);

            $count = count($guestWishlist);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'Product added to the wishlist.',
                'count'    => $count,
                'csrfHash' => csrf_hash()
            ]);
        }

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

            if (!empty($guestWishlist)) {
                $productModel = new ProductModel();

                $products = $productModel
                    ->whereIn('products_id', $guestWishlist)
                    ->findAll();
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
        $count = $this->deleteWishlistItem($productId);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'Product removed from your wishlist.',
                'count'    => $count,
                'csrfHash' => csrf_hash()
            ]);
        }

        return redirect()->to('/')->with('success', 'Product removed from your wishlist.');
    }

    public function remove($productId)
    {
        $productId = (int) $productId;
        $count = $this->deleteWishlistItem($productId);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'Product removed from your wishlist.',
                'count'    => $count,
                'csrfHash' => csrf_hash()
            ]);
        }

        return redirect()->back()->with('success', 'Product removed from your wishlist.');
    }

    private function deleteWishlistItem(int $productId): int
    {
        $userId = session()->get('users_id');

        if ($userId) {
            (new WishlistModel())
                ->where('wishlist_userid', $userId)
                ->where('wishlist_productid', $productId)
                ->delete();

            return (int) (new WishlistModel())
                ->where('wishlist_userid', $userId)
                ->countAllResults();
        }

        $guestWishlist = array_map('intval', session()->get('guest_wishlist') ?? []);
        $guestWishlist = array_values(array_filter(
            $guestWishlist,
            static fn (int $id): bool => $id !== $productId
        ));

        session()->set('guest_wishlist', $guestWishlist);

        return count($guestWishlist);
    }
}