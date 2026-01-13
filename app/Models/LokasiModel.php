<?php

namespace App\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table         = 'lokasi';
    protected $primaryKey    = 'lokasiId';
    protected $returnType    = 'array';
    protected $allowedFields = ['lokasiName', 'lokasiParent'];
    protected $useTimestamps = false;

    // Ambil semua lokasi beserta nama parentnya
    public function getWithParent()
    {
        return $this->select('a.*, b.lokasiName AS parentName')
                    ->from('lokasi a')
                    ->join('lokasi b', 'a.lokasiParent = b.lokasiId', 'left')
                    ->orderBy('a.lokasiName', 'ASC')
                    ->findAll();
    }
}
