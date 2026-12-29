<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'products_id';

    protected $allowedFields = ['products_name','products_imageaddress','products_description','products_price'];

    protected $useTimestamps = false;
}