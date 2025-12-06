<?php

namespace App\Models;

use CodeIgniter\Model;

class Management extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'managements';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'member_id', 'position_id', 'department_id', 'period_id'];
    protected $useTimestamps    = true;
    protected $afterFind        = ['checkAvailability'];

    public function initialize()
    {
        $this->setValidationMessages(\Config\Validation::$management_errors);
    }

    public function setManagementRules(array $rules)
    {
        $id = $rules['id'] ?? '';
        $isOnlyOnePosition = $rules['is_only_one'] ? "is_position_exist[$id]" : '';

        $this->setValidationRules([
            'member_id' => "required|is_member_exist[$id]",
            'department_id' => $rules['department'],
            'position_id' => "required|{$rules['position']}|$isOnlyOnePosition",
            'period_id' => 'required|is_exist[periods.id]'
        ]);
    }

    public function checkAvailability(array $data): array
    {
        if (!$data['data'] && $data['method'] != 'findAll') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $data;
    }

    public function getAllManagements()
    {
        return $this
            ->select('managements.id, positions.name AS position, members.name AS member, departments.name AS department, periods.period')
            ->join('positions', 'positions.id = position_id')
            ->join('members', 'members.id = member_id')
            ->join('periods', 'periods.id = period_id')
            ->join('departments', 'departments.id = department_id', 'LEFT')
            ->orderBy('periods.period DESC, positions.created_at ASC')
            ->findAll();
    }

    public function findForUpdate($id)
    {
        return $this
            ->select('managements.*, members.name AS member_name, positions.is_bph, positions.is_only_one')
            ->join('members', 'member_id = members.id')
            ->join('positions', 'position_id = positions.id')
            ->find($id);
    }

    public function findPositionsByMemberId($id = null)
    {
        return $this
            ->select('positions.name AS position, departments.name AS department, periods.period')
            ->join('positions', 'positions.id = position_id')
            ->join('departments', 'departments.id = department_id', 'LEFT')
            ->join('periods', 'periods.id = period_id')
            ->where('managements.member_id', $id)
            ->orderBy('periods.period ASC')
            ->findAll();
    }
}
