<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableMembers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'          => 'CHAR',
                'constraint'    => 25,
            ],
            'name' => [
                'type'          => 'VARCHAR',
                'constraint'    => 100,
            ],
            'nim' => [
                'type'          => 'CHAR',
                'constraint'    => 9,
            ],
            'class' => [
                'type'          => 'VARCHAR',
                'constraint'    => 10,
            ],
            'majors' => [
                'type'          => 'ENUM',
                'constraint'    => [
                    'Teknik Informatika',
                    'Sistem Informasi',
                    'Manajemen Informatika',
                    'Komputerisasi Akuntansi',
                ],
            ],
            'gender' => [
                'type'          => 'ENUM',
                'constraint'    => ['Laki-Laki', 'Perempuan'],
            ],
            'birthplace' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'birthday' => [
                'type'          => 'DATE',
            ],
            'address' => [
                'type'          => 'TEXT',
            ],
            'phone' => [
                'type'          => 'VARCHAR',
                'constraint'    => 15,
            ],
            'email' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'photo' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'status' => [
                'type'          => 'ENUM',
                'constraint'    => ['Aktif', 'Tidak Aktif'],
                'default'       => 'Tidak Aktif',
            ],
            'created_at' => [
                'type'          => 'DATETIME',
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('members');
    }

    public function down()
    {
        $this->forge->dropTable('members');
    }
}
