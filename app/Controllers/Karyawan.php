<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KaryawanModel;
use App\Models\DepartemenModel;
use App\Models\LokasiModel;

class Karyawan extends BaseController
{
    protected $karyawan;
    protected $departemen;
    protected $lokasi;

    public function __construct()
    {
        $this->karyawan   = new KaryawanModel();
        $this->departemen = new DepartemenModel();
        $this->lokasi     = new LokasiModel();
    }

    public function index()
    {
        return view('karyawan/index', [
            'title' => 'Data Karyawan'
        ]);
    }

    public function list()
    {
        return $this->response->setJSON(
            $this->karyawan->getAllWithRelations()
        );
    }

    public function create()
    {
        return view('karyawan/create', [
            'title'      => 'Tambah Karyawan',
            'lokasi'     => $this->lokasi->findAll(),
            'departemen' => $this->departemen->findAll()
        ]);
    }

    public function store()
    {
        $this->karyawan->insert([
            'nomorKaryawan'   => $this->request->getPost('nomorKaryawan'),
            'karyawanName'    => $this->request->getPost('karyawanName'),
            'jenisKelamin'    => $this->request->getPost('jenisKelamin'),
            'karyawanJabatan' => $this->request->getPost('karyawanJabatan'),
            'lokasiId'        => $this->request->getPost('lokasiId'),
            'departemenId'    => $this->request->getPost('departemenId'),
        ]);

        return redirect()->to('/karyawan')
            ->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('karyawan/edit', [
            'title'      => 'Edit Karyawan',
            'data'       => $this->karyawan->find($id),
            'lokasi'     => $this->lokasi->findAll(),
            'departemen' => $this->departemen->findAll()
        ]);
    }

    public function update()
    {
        $this->karyawan->update(
            $this->request->getPost('karyawanId'),
            [
                'nomorKaryawan'   => $this->request->getPost('nomorKaryawan'),
                'karyawanName'    => $this->request->getPost('karyawanName'),
                'jenisKelamin'    => $this->request->getPost('jenisKelamin'),
                'karyawanJabatan' => $this->request->getPost('karyawanJabatan'),
                'lokasiId'        => $this->request->getPost('lokasiId'),
                'departemenId'    => $this->request->getPost('departemenId'),
            ]
        );

        return redirect()->to('/karyawan')
            ->with('success', 'Karyawan berhasil diubah');
    }

    public function delete($id)
    {
        $this->karyawan->delete($id);

        return redirect()->to('/karyawan')
            ->with('success', 'Karyawan berhasil dihapus');
    }
}
