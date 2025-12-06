<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTablePositions extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'name' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'is_bph' => [
                'type'          => 'BOOLEAN',
                'default'       => false,
            ],
            'is_only_one' => [
                'type'          => 'BOOLEAN',
            ],
            'created_at' => [
                'type'          => 'DATETIME',
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
            ],
            'deleted_at' => [
                'type'          => 'DATETIME',
                'null'          => true
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('positions');
    }

    public function down()
    {
        $this->forge->dropTable('positions');
    }
}
