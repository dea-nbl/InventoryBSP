<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DepartemenModel;

class Departemen extends BaseController
{
    protected $departemen;

    public function __construct()
    {
        $this->departemen = new DepartemenModel();
    }

    public function index()
    {
        return view('departemen/index', [
            'title' => 'Data Departemen'
        ]);
    }

    public function list()
    {
        return $this->response->setJSON(
            $this->departemen->orderBy('departemenName', 'ASC')->findAll()
        );
    }

    public function create()
    {
        return view('departemen/create', [
            'title' => 'Tambah Departemen'
        ]);
    }

    public function store()
    {
        $this->departemen->insert([
            'departemenName' => $this->request->getPost('departemenName')
        ]);

        return redirect()->to('/departemen')
            ->with('success', 'Departemen berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('departemen/edit', [
            'title'      => 'Edit Departemen',
            'departemen' => $this->departemen->find($id)
        ]);
    }

    public function update()
    {
        $this->departemen->update(
            $this->request->getPost('departemenId'),
            [
                'departemenName' => $this->request->getPost('departemenName')
            ]
        );

        return redirect()->to('/departemen')
            ->with('success', 'Departemen berhasil diupdate');
    }

    public function delete($id)
    {
        $this->departemen->delete($id);
        return redirect()->to('/departemen')
            ->with('success', 'Departemen berhasil dihapus');
    }
}
