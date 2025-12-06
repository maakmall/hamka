<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableManagements extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'member_id' => [
                'type'          => 'CHAR',
                'constraint'    => 25,
            ],
            'position_id' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'department_id' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
                'null'          => true,
            ],
            'period_id' => [
                'type'          => 'CHAR',
                'constraint'    => 15,
            ],
            'created_at' => [
                'type'          => 'DATETIME',
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('member_id', 'members', 'id', fkName: 'fk_member_id_members');
        $this->forge->addForeignKey('position_id', 'positions', 'id', fkName: 'fk_position_id_positions');
        $this->forge->addForeignKey('department_id', 'departments', 'id', fkName: 'fk_department_id_departments');
        $this->forge->addForeignKey('period_id', 'periods', 'id', fkName: 'fk_period_id_periods');
        $this->forge->addUniqueKey(['member_id', 'period_id'], 'unique_member_period');
        $this->forge->createTable('managements');
    }

    public function down()
    {
        $this->forge->dropTable('managements');
    }
}
