<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableRecruitment extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'open' => [
                'type'          => 'DATETIME',
            ],
            'close' => [
                'type'          => 'DATETIME',
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('recruitments');
    }

    public function down()
    {
        $this->forge->dropTable('recruitments');
    }
}
