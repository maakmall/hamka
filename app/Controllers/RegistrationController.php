<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Department;
use App\Models\Member;
use App\Models\Recruitment;
use App\Models\Registration;

class RegistrationController extends ResourceController
{
    private Recruitment $recruitment;
    private Department $department;
    private Registration $registration;
    private Member $member;

    public function __construct() {
        $this->recruitment = new Recruitment();
        $this->department = new Department();
        $this->registration = new Registration();
        $this->member = new Member();
    }

    public function index(): mixed
    {
        $id = $this->recruitment->getLastId();

        return view('dashboard/registration/index', [
            'title' => 'Pendaftaran',
            'status' => $this->recruitment->getStatus($id),
            'registrars' => $this->registration->getByRecruitmentId($id),
        ]);
    }

    public function new(): mixed
    {
        return view('dashboard/registration/new', [
            'title' => 'Tambah Pendaftar',
            'recruitments' => $this->recruitment->getAll(),
            'departments' => $this->department->findAll(),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function create(): mixed
    {
        $data = $this->request->getPost();
        $files = $this->request->getFiles();

        foreach ($files as $key => $file) {
            $data[$key] = $file->getRandomName();
        }

        if (!$this->registration->save($data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->registration->errors());
        }

        foreach ($files as $key => $file) {
            $path = 'data/' . ($key == 'photo' ? 'photos' : 'certificates');
            $file->move($path, $data[$key]);
        }

        return redirect()
            ->to('/dashboard/pendaftaran')
            ->with('status', 'Pendaftar berhasil ditambahkan');
    }

    public function show($id = null): mixed
    {
        return view('dashboard/registration/show', [
            'title' => 'Detail Pendaftar',
            'registrar' => $this->registration->get($id),
        ]);
    }

    public function edit($id = null): mixed
    {
        return view('dashboard/registration/edit', [
            'title' => 'Edit Pendaftar',
            'departments' => $this->department->findAll(),
            'registrar' => $this->registration->get($id),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function update($id = null): mixed
    {
        $data = $this->request->getPost();

        $fields = ['photo', 'moriest', 'amt', 'lkm'];
        $files = [];

        foreach ($fields as $field) {
            $files[$field] = $this->registration->getFile($this->request, $field);
            $data[$field] = $files[$field]?->getRandomName() ?? $data["old_$field"];
        }

        $this->registration->updateValidationRules($id);

        if (!$this->registration->update($id, $data)) {
            return redirect()
                ->to("dashboard/pendaftaran/$id/edit")
                ->withInput()
                ->with('errors', $this->registration->errors());
        }

        foreach ($files as $key => $file) {
            $path = 'data/' . ($key == 'photo' ? 'photos' : 'certificates');
            $file?->move($path, $data[$key]) && unlink("$path/{$data["old_$key"]}");
        }

        if ($data['status'] == 'Diterima') {
            $data['id'] = $id;
            $data['status'] = 'Tidak Aktif';
            $this->member->skipValidation();
            $this->member->save($data);
        } else {
            $this->member->delete($id);
        }

        return redirect()
            ->to("dashboard/pendaftaran/$id")
            ->with('status', 'Pendaftar berhasil diperbarui');
    }

    public function selection(): mixed
    {
        $id = $this->request->getVar('id');
        $status = (bool) $this->request->getVar('status');

        if (!$status) {
            $this->registration->selection($id, 'Tidak Diterima');
            $this->member->delete($id);
        } else {
            $data = $this->registration->selection($id, 'Diterima');
            $this->member->skipValidation();
            $this->member->save($data);
        }

        return redirect()->to('/dashboard/pendaftaran')->with('status', 'Seleksi berhasil');
    }
}
