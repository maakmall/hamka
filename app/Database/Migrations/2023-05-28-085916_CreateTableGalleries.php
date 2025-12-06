<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableGalleries extends Migration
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
            'department' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'description' => [
                'type'           => 'TEXT',
            ],
            'created_at' => [
                'type'          => 'DATETIME',
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('department', 'departments', 'id', fkName: 'fk_department_departments');
        $this->forge->createTable('galleries');
    }

    public function down()
    {
        $this->forge->dropTable('galleries');
    }
}
