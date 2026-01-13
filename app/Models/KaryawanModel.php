<?php

namespace App\Models;

use CodeIgniter\Model;

class KaryawanModel extends Model
{
    protected $table      = 'karyawan';
    protected $primaryKey = 'karyawanId';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nomorKaryawan',
        'karyawanName',
        'jenisKelamin',
        'karyawanJabatan',
        'lokasiId',
        'departemenId'
    ];

    protected $useTimestamps = false;

    public function getAllWithRelations()
    {
        return $this->select(
                        'karyawan.*, 
                         lokasi.lokasiName, 
                         departemen.departemenName'
                    )
                    ->join('lokasi', 'lokasi.lokasiId = karyawan.lokasiId', 'left')
                    ->join('departemen', 'departemen.departemenId = karyawan.departemenId', 'left')
                    ->orderBy('karyawan.karyawanName', 'ASC')
                    ->findAll();
    }
}
