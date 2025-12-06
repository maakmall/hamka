<?php

namespace App\Models;

use CodeIgniter\Model;

class Recruitment extends Model
{
    protected $DBGroup              = 'default';
    protected $table                = 'recruitments';
    protected $allowedFields        = ['open', 'close'];
    protected $validationRules      = 'recruitment';

    public function initialize()
    {
        $this->setValidationMessages(\Config\Validation::$recruitment_errors);
    }

    public function getAll()
    {
        return $this
            ->select("id, DATE_FORMAT(open, '%d-%m-%Y') AS open, DATE_FORMAT(close, '%d-%m-%Y') AS close, IF(open <= NOW() AND close >= NOW(), 'Dibuka', 'Ditutup') AS status")
            ->findAll();
    }

    public function get($id = null)
    {
        return $this
            ->select("id, open AS open_edit, close AS close_edit, DATE_FORMAT(open, 'Pukul %H:%i <br> %d-%m-%Y') AS open, DATE_FORMAT(close, 'Pukul %H:%i <br> %d-%m-%Y') AS close, IF(open <= NOW() AND close >= NOW(), 'Dibuka', 'Ditutup') AS status")
            ->find($id);
    }

    public function getLastId()
    {
        return $this->selectMax('id')->first()['id'];
    }

    public function getStatus($id) 
    {
        return $this
            ->select("IF(open <= NOW() AND close >= NOW(), 'Dibuka', 'Ditutup') AS status")
            ->find($id)['status'] ?? 'Ditutup';
    }
}
