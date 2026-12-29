<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateWishlist extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'wishlist_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'wishlist_userid' => [
                'type'     => 'INT',
                'unsigned' => true
            ],
            'wishlist_productid' => [
                'type'     => 'INT',
                'unsigned' => true
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP')
            ]
        ]);

        $this->forge->addPrimaryKey('wishlist_id');

        $this->forge->addUniqueKey([
            'wishlist_userid',
            'wishlist_productid'
        ]);

        $this->forge->addForeignKey('wishlist_userid','users','users_id','CASCADE','CASCADE');

        $this->forge->addForeignKey('wishlist_productid','products','products_id','CASCADE','CASCADE');

        $this->forge->createTable('wishlist');
    }

    public function down()
    {
        $this->forge->dropTable('wishlist');
    }
}