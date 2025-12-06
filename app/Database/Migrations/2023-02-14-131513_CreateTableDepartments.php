<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableDepartments extends Migration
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
        $this->forge->createTable('departments');
    }

    public function down()
    {
        $this->forge->dropTable('departments');
    }
}
