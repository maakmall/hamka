<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableImageManagements extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'image' => [
                'type'           => 'VARCHAR',
                'constraint'     => 50,
            ],
            'created_at' => [
                'type'          => 'DATETIME',
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('image_managements');
    }

    public function down()
    {
        $this->forge->dropTable('image_managements');
    }
}
