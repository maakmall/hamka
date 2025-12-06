<?php

namespace App\Models;

use CodeIgniter\Model;

class Department extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'departments';
    protected $useAutoIncrement = false;
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['id', 'name'];
    protected $useTimestamps    = true;
    protected $validationRules  = 'department';
    protected $beforeInsert     = ['map'];
    protected $beforeUpdate     = ['map'];
    protected $afterFind        = ['checkAvailability'];

    public function initialize(): void
    {
        $this->setValidationMessages(\Config\Validation::$department_errors);
    }

    public function map(array $data): array
    {
        $data['data']['name'] = ucwords($data['data']['name']);
        return $data;
    }

    public function checkAvailability(array $data): array
    {
        if (!$data['data'] && $data['method'] != 'findAll') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $data;
    }

    public function getRules(bool $isBph = false): string
    {
        $departments = $this->select('id')->findAll();
        $id = implode(',', array_map(fn($e) => $e['id'], $departments));
        
        return $isBph ? "permit_empty|not_in_list[$id]" : "required|in_list[$id]";
    }
}
