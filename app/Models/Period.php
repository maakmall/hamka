<?php

namespace App\Models;

use CodeIgniter\Model;

class Period extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'periods';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'period'];
    protected $useTimestamps    = true;
    protected $validationRules  = 'period';

    public function initialize()
    {
        $this->validationMessages = \Config\Validation::$period_errors;
    }

    public function isPeriodExist($id): bool
    {
        return $this->find($id) ? true : false;
    }
}
