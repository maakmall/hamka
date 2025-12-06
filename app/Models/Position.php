<?php

namespace App\Models;

use CodeIgniter\Model;

class Position extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'positions';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'name', 'is_bph', 'is_only_one'];
    protected $useTimestamps    = true;
    protected $useSoftDeletes   = true;
    protected $validationRules  = 'position';
    protected $beforeInsert     = ['map'];
    protected $beforeUpdate     = ['map'];
    protected $afterFind        = ['checkAvailability'];

    public function initialize(): void
    {
        $this->setValidationMessages(\Config\Validation::$position_errors);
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

    public function getInListRule(): string
    {
        $positions = $this->select('id')->findAll();
        $id = implode(',', array_map(fn($e) => $e['id'], $positions));

        return "in_list[$id]";
    }
}
