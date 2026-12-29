<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateProducts extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'products_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'products_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150
            ],
            'products_description' => [
                'type' => 'TEXT'
            ],
            'products_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2'
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ]
        ]);

        $this->forge->addPrimaryKey('products_id');
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}