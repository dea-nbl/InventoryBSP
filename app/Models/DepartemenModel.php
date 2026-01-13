<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartemenModel extends Model
{
    protected $table         = 'departemen';
    protected $primaryKey    = 'departemenId';
    protected $returnType    = 'array';
    protected $allowedFields = ['departemenName'];
    protected $useTimestamps = false;
}
