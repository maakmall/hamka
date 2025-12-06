<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Validation;

class User extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'users';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'username', 'password'];

    public function initialize()
    {
        $this->setValidationRules(Validation::$user);
        $this->setValidationMessages(Validation::$user_errors);
    }

    public function updateValidationRule($id)
    {
        $this->validationRules['username'] = "required|is_unique[users.username,id,$id]";
    }

    // public function updateProfile($data)
    // {
    //     $result = $this->find($data['id']);

    //     $this->set('username', $data['username']);
    //     $this->set('password', $result['password']);

    //     if ($data['new_password'] || $data['repeat_password']) {
    //         if (password_verify($data['password'], $result['password'])) {
    //             $newPassword = password_hash($data['new_password'], PASSWORD_DEFAULT);
    //             $this->set('password', $newPassword);
    //         }
    //     }

    //     return $this->update($data['id']);
    // }
}
