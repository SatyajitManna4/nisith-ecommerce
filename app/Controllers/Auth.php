<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\WishlistModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $rules = [
            'users_name'             => 'required|alpha_space|trim|min_length[3]|max_length[30]',
            'users_email'            => 'required|trim|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/]|is_unique[users.users_email]|valid_email|is_unique[users.users_email]',
            'users_password'         => 'required|min_length[6]',
            'users_confirm_password' => 'required|matches[users_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $name      = trim((string) $this->request->getPost('users_name'));
        $email     = trim((string) $this->request->getPost('users_email'));

        $userId = $userModel->insert([
            'users_name'     => $name,
            'users_email'    => $email,
            'users_password' => password_hash(
                (string) $this->request->getPost('users_password'),
                PASSWORD_DEFAULT
            ),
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

        return redirect()->to('/')->with('success', 'Account registered successfully.');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function verify()
    {
        $rules = [
            'users_email'    => 'required|trim|valid_email|regex_match[/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/]|is_unique[users.users_email]',
            'users_password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = trim((string) $this->request->getPost('users_email'));
        $password = (string) $this->request->getPost('users_password');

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

    public function logout()
    {
        session()->remove(['users_id', 'users_name', 'isLoggedIn']);
        session()->regenerate(true);

        return redirect()->to('/')->with('info', 'Account logged out successfully.');
    }
}
