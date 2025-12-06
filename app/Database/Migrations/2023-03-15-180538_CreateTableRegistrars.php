<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableRegistrars extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'          => 'CHAR',
                'constraint'    => 25,
            ],
            'recruitment_id' => [
                'type'          => 'INT',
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
            'talent' => [
                'type'          => 'VARCHAR',
                'constraint'    => '255'
            ],
            'reason' => [
                'type'          => 'TEXT',
            ],
            'interested_department' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'photo' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'moriest' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'amt' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'lkm' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
            ],
            'status' => [
                'type'          => 'ENUM',
                'constraint'    => ['Diterima', 'Tidak Diterima', 'Review'],
                'default'       => 'Review',
            ],
            'created_at' => [
                'type'          => 'DATETIME',
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('recruitment_id', 'recruitments', 'id', fkName: 'fk_recruitment_id_recruitments');
        $this->forge->addForeignKey('interested_department', 'departments', 'id', fkName: 'fk_interested_department_departments');
        $this->forge->createTable('registrars');
    }

    public function down()
    {
        $this->forge->dropTable('registrars');
    }
}
