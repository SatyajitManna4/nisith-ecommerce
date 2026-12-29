<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewColumnproductsImageaddressToProducts extends Migration
{
    public function up()
    {
        $fields = [
            'products_imageaddress' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true, 
            ],
        ];

        $this->forge->addColumn('products', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'products_imageaddress');
    }
}
