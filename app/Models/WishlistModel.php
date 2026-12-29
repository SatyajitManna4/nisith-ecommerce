<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table = 'wishlist';
    protected $primaryKey = 'wishlist_id';

    protected $allowedFields = ['wishlist_userid','wishlist_productid'];

    protected $useTimestamps = false;
}