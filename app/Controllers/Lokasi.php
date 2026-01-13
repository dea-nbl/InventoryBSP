<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LokasiModel;

class Lokasi extends BaseController
{
    protected $lokasi;

    public function __construct()
    {
        $this->lokasi = new LokasiModel();
    }

    public function index()
    {
        return view('lokasi/index', [
            'title' => 'Data Master Lokasi'
        ]);
    }

    public function list()
    {
        return $this->response->setJSON($this->lokasi->getWithParent());
    }

    public function create()
    {
        return view('lokasi/create', [
            'title'  => 'Tambah Lokasi',
            'parent' => $this->lokasi->findAll()
        ]);
    }

    public function store()
    {
        $this->lokasi->insert([
            'lokasiName'   => $this->request->getPost('lokasiName'),
            'lokasiParent' => $this->request->getPost('lokasiParent') ?: null,
        ]);

        return redirect()->to('/lokasi')->with('success', 'Lokasi berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('lokasi/edit', [
            'title'  => 'Edit Lokasi',
            'data'   => $this->lokasi->find($id),
            'parent' => $this->lokasi->findAll()
        ]);
    }

    public function update()
    {
        $this->lokasi->update(
            $this->request->getPost('lokasiId'),
            [
                'lokasiName'   => $this->request->getPost('lokasiName'),
                'lokasiParent' => $this->request->getPost('lokasiParent') ?: null,
            ]
        );

        return redirect()->to('/lokasi')->with('success', 'Lokasi berhasil diubah');
    }

    public function delete($id)
    {
        $this->lokasi->delete($id);
        return redirect()->to('/lokasi')->with('success', 'Lokasi berhasil dihapus');
    }
}
