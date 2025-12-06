<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Recruitment;
use App\Models\Registration;

class RecruitmentController extends BaseController
{
    private Recruitment $recruitment;
    private Registration $registration;

    public function __construct() {
        $this->recruitment = new Recruitment();
        $this->registration =  new Registration();
    }

    public function index(): mixed
    {
        return view('dashboard/recruitment/index', [
            'title' => 'Open Recruitment',
            'recruitments' => $this->recruitment->getAll(),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function create(): mixed
    {
        $data = $this->request->getPost();

        if (!$this->recruitment->save($data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->recruitment->errors());
        }

        return redirect()->back()->with('status', 'Pendaftaran berhasil dibuka');
    }

    public function show($id = null): mixed
    {
        return view('dashboard/recruitment/show', [
            'title' => 'Detail Open Recruitment',
            'recruitment' => $this->recruitment->get($id),
            'registrars' => $this->registration->getByRecruitmentId($id),
        ]);
    }

    public function update($id = null): mixed
    {
        $data = $this->request->getPost();

        if (!$this->recruitment->update($id, $data)) {
            return redirect()->back()->with('status', 'Pendaftaran gagal diperbarui');
        }

        return redirect()->back()->with('status', 'Pendaftaran berhasil diperbarui');
    }
}
