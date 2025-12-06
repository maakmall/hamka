<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Validation;

class Gallery extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'galleries';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['id', 'image', 'department', 'description'];
    protected $useTimestamps    = true;

    public function initialize(): void
    {
        $this->setValidationRules(Validation::$gallery);
        $this->setValidationMessages(Validation::$gallery_errors);
    }

    public function updateValidationRules()
    {
        $this->validationRules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]';
    }

    public function getAll($isAdmin = false)
    {
        $result = $this
            ->select('galleries.id, galleries.image, galleries.description, galleries.created_at, departments.name AS department')
            ->join('departments', 'departments.id = department');
            
        if (!$isAdmin) {
            $result->where('departments.deleted_at IS NULL');
        }

        return $result->orderBy('galleries.created_at DESC')->findAll();
    }
}
