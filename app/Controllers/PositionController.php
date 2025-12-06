<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Position;

class PositionController extends ResourceController
{
    private Position $position;

    public function __construct()
    {
        $this->position = new Position();
    }

    public function index(): mixed
    {
        return view('dashboard/position/index', [
            'title' => 'Jabatan',
            'positions' => $this->position->findAll(),
        ]);
    }

    public function new(): mixed
    {
        return view('dashboard/position/new', [
            'title' => 'Tambah Jabatan',
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function create(): mixed
    {
        $data = $this->request->getPost();
        $data['id'] = uniqid('po');
        $data['is_bph'] = $this->request->getPost('is_bph') ?? '0';
        $data['is_only_one'] = $this->request->getPost('is_only_one') ?? '0';

        if (!$this->position->save($data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->position->errors());
        }

        return redirect()
            ->to('dashboard/jabatan')
            ->with('status', 'Jabatan berhasil ditambahkan');
    }

    public function delete($id = null): mixed
    {
        $this->position->find($id);
        $this->position->delete($id);

        return redirect()->back()->with('status', 'Jabatan berhasil dihapus');
    }

    public function edit($id = null): mixed
    {
        return view('dashboard/position/edit', [
            'title' => 'Edit Departemen',
            'position' => $this->position->find($id),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function update($id = null): mixed
    {
        $data = $this->request->getPost();
        $data['is_bph'] = $this->request->getPost('is_bph') ?? '0';
        $data['is_only_one'] = $this->request->getPost('is_only_one') ?? '0';

        if (!$this->position->update($id, $data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->position->errors());
        }

        return redirect()
            ->to('dashboard/jabatan')
            ->with('status', 'Jabatan berhasil diubah');
    }
}
