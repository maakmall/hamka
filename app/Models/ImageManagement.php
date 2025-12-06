<?php

namespace App\Models;

use CodeIgniter\Model;

class ImageManagement extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'image_managements';
    protected $useAutoIncrement = false;
    protected $allowedFields    = [];
    protected $useTimestamps    = true;
    protected $validationRules  = [];
}
