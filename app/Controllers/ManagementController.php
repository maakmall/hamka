<?php

namespace App\Controllers;

use App\Models\Department;
use App\Models\Management;
use App\Models\Period;
use App\Models\Position;
use CodeIgniter\RESTful\ResourceController;

class ManagementController extends ResourceController
{
    private Period $period;
    private Position $position;
    private Department $department;
    private Management $management;

    public function __construct()
    {
        $this->period = new Period();
        $this->position = new Position();
        $this->department = new Department();
        $this->management = new Management();
    }

    public function index(): mixed
    {
        return view('dashboard/management/index', [
            'title' => 'Kepengurusan',
            'managements' => $this->management->getAllManagements()
        ]);
    }

    public function show($id = null)
    {
        //
    }

    public function new(): mixed
    {
        return view('dashboard/management/new', [
            'title' => 'Tambah Kepengurusan',
            'periods' => $this->period->findAll(),
            'positions' => $this->position->findAll(),
            'departments' => $this->department->findAll(),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function create(): mixed
    {
        $data['id'] = uniqid('ma');
        $data['member_id'] = $this->request->getPost('member');
        $data['position_id'] = $this->request->getPost('position');
        $data['department_id'] = $this->request->getPost('department');
        $data['period_id'] = $this->request->getPost('period');

        $isBph = (bool) $this->request->getPost('is_bph');
        $rules['is_only_one'] = (bool) $this->request->getPost('is_only_one');
        $rules['position'] = $this->position->getInListRule();
        $rules['department'] = $this->department->getRules($isBph);

        $this->management->setManagementRules($rules);

        if ($isBph && $data['department_id'] !== null) {
            return redirect()->back()->with('status', 'Kepengurusan gagal ditambahkan');
        }

        if (!$this->management->save($data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->management->errors());
        }

        return redirect()->back()->with('status', 'Kepengurusan berhasil ditambahkan');
    }

    public function edit($id = null)
    {
        return view('dashboard/management/edit', [
            'title' => 'Tambah Kepengurusan',
            'periods' => $this->period->findAll(),
            'positions' => $this->position->findAll(),
            'departments' => $this->department->findAll(),
            'management' => $this->management->findForUpdate($id),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function update($id = null)
    {
        $data['member_id'] = $this->request->getPost('member');
        $data['position_id'] = $this->request->getPost('position');
        $data['department_id'] = $this->request->getPost('department');
        $data['period_id'] = $this->request->getPost('period');

        $isBph = (bool) $this->request->getPost('is_bph');
        
        $rules['id'] = $id;
        $rules['is_only_one'] = (bool) $this->request->getPost('is_only_one');
        $rules['position'] = $this->position->getInListRule();
        $rules['department'] = $this->department->getRules($isBph);

        $this->management->setManagementRules($rules);
        
        if ($isBph && $data['department_id'] !== null) {
            return redirect()->back()->with('status', 'Kepengurusan gagal ditambahkan');
        }

        if (!$this->management->update($id, $data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->management->errors());
        }

        return redirect()
            ->to('/dashboard/kepengurusan')
            ->with('status', 'Kepengurusan berhasil diubah');
    }

    public function delete($id = null)
    {
        $this->management->find($id);
        $this->management->delete($id);

        return redirect()
            ->to('dashboard/kepengurusan')
            ->with('status', 'Kepengurusan berhasil dihapus');
    }
}
