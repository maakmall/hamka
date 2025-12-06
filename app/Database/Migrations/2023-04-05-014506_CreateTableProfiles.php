<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableProfiles extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'description' => [
                'type'           => 'TEXT',
            ],
            'vision' => [
                'type'           => 'TEXT',
            ],
            'mission' => [
                'type'           => 'TEXT',
            ],
            'phone' => [
                'type'           => 'VARCHAR',
                'constraint'     => 15,
            ],
            'email' => [
                'type'           => 'VARCHAR',
                'constraint'     => 50,
            ],
            'instagram' => [
                'type'           => 'VARCHAR',
                'constraint'     => 50,
            ],
            'hero' => [
                'type'           => 'VARCHAR',
                'constraint'     => 50,
            ],
            'logo' => [
                'type'           => 'VARCHAR',
                'constraint'     => 50,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('profiles');
    }

    public function down()
    {
        $this->forge->dropTable('profiles');
    }
}
