<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateCart extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'carts_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'carts_userid' => [
                'type'       => 'INT', 
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'carts_productid' => [
                'type'       => 'INT', 
                'constraint' => 11,
                'unsigned'   => true,  
            ],
            'carts_size' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'carts_quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 1,
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ],
            'deleted_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ],
        ]);

        
        $this->forge->addKey('carts_id', true);

        
        $this->forge->addUniqueKey(['carts_userid', 'carts_productid', 'carts_size']);

        
        $this->forge->addForeignKey('carts_userid', 'users', 'users_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('carts_productid', 'products', 'products_id', 'CASCADE', 'CASCADE');

        
        $this->forge->createTable('carts');
    }

    public function down()
    {
        $this->forge->dropTable('carts');
    }
}
