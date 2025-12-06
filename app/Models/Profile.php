<?php

namespace App\Models;

use CodeIgniter\Model;

class Profile extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'profiles';
    protected $allowedFields    = ['description', 'vision', 'mission', 'phone', 'email', 'instagram', 'hero', 'logo'];

    protected $validationRules  = 'profile';
    
    public function initialize()
    {
        $this->setValidationMessages(\Config\Validation::$profile_errors);
    }

    public function getFile($request, $field = '')
    {
        return ($_FILES[$field]['error'] == 0) ? $request->getFile($field) : null;
    }
}
