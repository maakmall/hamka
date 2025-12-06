<?php

namespace App\Controllers;

use App\Models\Department;
use App\Controllers\BaseController;

class DepartmentController extends BaseController
{
    private Department $department;

    public function __construct()
    {
        $this->department =  new Department();
    }

    public function index(): mixed
    {
        return view('dashboard/department/index', [
            'title' => 'Departemen',
            'departments' => $this->department->findAll(),
        ]);
    }

    public function show($id = null)
    {
        return response()->setJSON($this->department->find($id));
    }

    public function create(): mixed
    {
        $data['id'] = uniqid('de');
        $data['name'] = $this->request->getPost('name');

        if (!$this->department->save($data)) {
            return redirect()->back()->with('status', 'Departemen gagal ditambahkan');
        }

        return redirect()->back()->with('status', 'Departemen berhasil ditambahkan');
    }

    public function delete($id = null): mixed
    {
        $this->department->find($id);
        $this->department->delete($id);

        return redirect()->back()->with('status', 'Departemen berhasil dihapus');
    }

    public function update($id = null): mixed
    {
        $data = $this->request->getPost();

        if (!$this->department->update($id, $data)) {
            return redirect()->back()->with('status', 'Departemen gagal diubah');
        }
        
        return redirect()->back()->with('status', 'Departemen berhasil diubah');
    }

    public function history()
    {
        return view('dashboard/department/history', [
            'title' => 'Riwayat Departemen',
            'departments' => $this->department->onlyDeleted()->findAll(),
        ]);
    }

    public function restore($id = null): mixed
    {
        $data = $this->request->getPost();

        if (!$this->department->update($id, $data)) {
            return redirect()->back()->with('status', 'Departemen gagal diubah');
        }
        
        return redirect()->back()->with('status', 'Departemen berhasil diubah');
    }
}
