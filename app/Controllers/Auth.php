<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\UserModel;
use App\Models\WishlistModel;

class Auth extends BaseController
{
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register');
    }

    public function store()
    {
        $rules = [
            'users_name'             => 'required|trim|alpha_space|min_length[2]|max_length[30]',
            'users_email'            => 'required|trim|valid_email|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/]|is_unique[users.users_email]',
            'users_password'         => 'required|regex_match[/^\S{6,}$/]',
            'users_confirm_password' => 'required|matches[users_password]',
        ];

        $messages = [
            'users_name' => [
                'required'    => 'Please enter your full name.',
                'alpha_space' => 'Full name can only contain letters and spaces.',
                'min_length'  => 'Full name must be at least 2 characters long.',
                'max_length'  => 'Full name cannot exceed 30 characters.',
            ],
            'users_email' => [
                'required'    => 'Please enter your email address.',
                'valid_email' => 'Please enter a valid email address.',
                'regex_match' => 'Please enter a valid email with a domain extension.',
                'is_unique'   => 'This email address is already registered.',
            ],
            'users_password' => [
                'required'    => 'Please enter a password.',
                'regex_match' => 'Password must contain at least 6 characters and no spaces.',
            ],
            'users_confirm_password' => [
                'required' => 'Please confirm your password.',
                'matches'  => 'Confirm password does not match the password.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $name      = $this->request->getPost('users_name');
        $email     = $this->request->getPost('users_email');

        $userId = $userModel->insert([
            'users_name'     => $name,
            'users_email'    => $email,
            'users_password' => password_hash($this->request->getPost('users_password'), PASSWORD_DEFAULT),
        ]);

        if (! $userId) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }

        session()->regenerate();
        session()->set([
            'users_id'   => $userId,
            'users_name' => $name,
            'isLoggedIn' => true,
        ]);

        $this->mergeGuestWishlist($userId);
        $this->mergeGuestCart($userId);

        return redirect()->to('/')->with('success', 'Account registered successfully.');
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function verify()
    {
        $rules = [
            'users_email'    => 'required|trim|valid_email',
            'users_password' => 'required|min_length[6]',
        ];

        $messages = [
            'users_email' => [
                'required'    => 'Please enter your email address.',
                'valid_email' => 'Please enter a valid email address.',
            ],
            'users_password' => [
                'required'   => 'Please enter your password.',
                'min_length' => 'Password must be at least 6 characters long.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('users_email');
        $password = $this->request->getPost('users_password');

        $userModel = new UserModel();
        $user      = $userModel->where('users_email', $email)->first();

        if (! $user || ! password_verify($password, $user['users_password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        session()->regenerate();
        session()->set([
            'users_id'   => $user['users_id'],
            'users_name' => $user['users_name'],
            'isLoggedIn' => true,
        ]);

        $this->mergeGuestWishlist($user['users_id']);
        $this->mergeGuestCart($user['users_id']);

        return redirect()->to('/')->with('success', 'Logged in successfully.');
    }

    private function mergeGuestWishlist($userId)
    {
        $guestWishlist = session()->get('guest_wishlist') ?? [];

        if (empty($guestWishlist)) {
            return;
        }

        $wishlistModel = new WishlistModel();

        $existingIds = $wishlistModel
            ->where('wishlist_userid', $userId)
            ->findColumn('wishlist_productid') ?? [];

        $newIds = array_diff(array_unique($guestWishlist), $existingIds);

        if (! empty($newIds)) {
            $batchData = array_map(static fn ($productId) => [
                'wishlist_userid'    => $userId,
                'wishlist_productid' => $productId,
            ], $newIds);

            $wishlistModel->insertBatch($batchData);
        }

        session()->remove('guest_wishlist');
    }

    private function mergeGuestCart($userId)
    {
        $guestCart = session()->get('guest_cart') ?? [];

        if (empty($guestCart)) {
            return;
        }

        $cartModel = new CartModel();

        foreach ($guestCart as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $size      = $item['size'] ?? '';
            $quantity  = max(1, (int) ($item['quantity'] ?? 1));

            if ($productId <= 0) {
                continue;
            }

            $existing = $cartModel->where([
                'carts_userid'    => $userId,
                'carts_productid' => $productId,
                'carts_size'      => $size,
            ])->first();

            if ($existing) {
                $cartModel->update($existing['carts_id'], [
                    'carts_quantity' => (int) $existing['carts_quantity'] + $quantity,
                ]);
            } else {
                $cartModel->insert([
                    'carts_userid'    => $userId,
                    'carts_productid' => $productId,
                    'carts_size'      => $size,
                    'carts_quantity'  => $quantity,
                ]);
            }
        }

        session()->remove('guest_cart');
    }

    public function logout()
    {
        session()->remove(['users_id', 'users_name', 'isLoggedIn']);
        session()->regenerate(true);

        return redirect()->to('/')->with('info', 'Account logged out successfully.');
    }
}
