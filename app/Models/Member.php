<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Validation;

class Member extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'members';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'name', 'nim', 'class', 'majors', 'gender', 'birthplace', 'birthday', 'address', 'phone', 'email', 'photo', 'status'];

    protected $useTimestamps    = true;
    protected $beforeInsert     = ['map'];
    protected $beforeUpdate     = ['map'];
    protected $afterFind        = ['checkAvailability'];

    public function initialize(): void
    {
        $this->setValidationRules(Validation::$member);
        $this->setValidationMessages(Validation::$member_errors);
    }

    public function updateValidationRules(string $id): void
    {
        $this->validationRules['nim'] = "required|numeric|exact_length[9]|is_unique[members.nim,id,$id]";
        $this->validationRules['photo'] = 'is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]|max_size[photo,1024]';
    }

    public function checkAvailability(array $data): array
    {
        if (!$data['data'] && $data['method'] != 'findAll') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $data;
    }

    public function map(array $data): array
    {
        helper('text');

        if (isset($data['id'])) {
            // Update: the primary key comes from the WHERE clause, never overwrite it.
            unset($data['data']['id']);
        } else {
            // Insert: keep an explicitly given id (e.g. an accepted registrar keeps
            // their registration id), otherwise generate a new one.
            $data['data']['id'] ??= random_string(len: 10) . uniqid('me');
        }
        $data['data']['name'] = ucwords(strtolower($data['data']['name']));
        $data['data']['class'] = strtoupper($data['data']['class']);
        $data['data']['birthplace'] = ucwords(strtolower($data['data']['birthplace']));

        return $data;
    }

    public function getPhoto($request)
    {
        return ($_FILES['photo']['error'] == 0) ? $request->getFile('photo') : null;
    }

    public function getMembersByName($name): array
    {
        return $this->select('id, name, nim')->like('name', $name)->findAll();
    }
}
