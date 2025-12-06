<?php

namespace App\Controllers;

use App\Models\Management;
use CodeIgniter\RESTful\ResourceController;
use App\Models\Member;

class MemberController extends ResourceController
{
    private Member $member;

    public function __construct()
    {
        $this->member = new Member();
    }

    public function index(): mixed
    {
        return view('dashboard/member/index', [
            'title' => 'Anggota',
            'members' => $this->member->findAll(),
        ]);
    }

    public function show($id = null): mixed
    {
        $management = new Management();

        return view('dashboard/member/show', [
            'title' => 'Detail Anggota',
            'member' => $this->member->find($id),
            'positions' => $management->findPositionsByMemberId($id)
        ]);
    }

    public function new(): mixed
    {
        return view('dashboard/member/new', [
            'title' => 'Tambah Anggota',
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function create(): mixed
    {
        $data = $this->request->getPost();
        $photo = $this->request->getFile('photo');
        $data['photo'] = $photo->getRandomName();

        if (!$this->member->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->member->errors());
        }

        $photo->move('data/photos', $data['photo']);

        return redirect()->to('/dashboard/anggota')->with('status', 'Data berhasil ditambahkan');
    }

    public function edit($id = null): mixed
    {
        return view('dashboard/member/edit', [
            'title' => 'Edit Anggota',
            'member' => $this->member->find($id),
            'errors' => session()->getFlashdata('errors'),
        ]);
    }

    public function update($id = null): mixed
    {
        $data = $this->request->getPost();
        $photo = $this->member->getPhoto($this->request);
        $data['photo'] = $photo?->getRandomName() ?? $data['old_photo'];

        $this->member->updateValidationRules($id);

        if (!$this->member->update($id, $data)) {
            return redirect()
                ->to("/dashboard/anggota/$id/edit")
                ->withInput()
                ->with('errors', $this->member->errors());
        }

        $photo?->move('data/photos', $data['photo']) && unlink("data/photos/{$data['old_photo']}");

        return redirect()->to("/dashboard/anggota/$id")->with('status', 'Data berhasil diubah');
    }

    public function delete($id = null): mixed
    {
        $data = $this->member->find($id);

        $this->member->delete($id) && unlink("data/photos/{$data['photo']}");

        return redirect()->to('/dashboard/anggota')->with('status', 'Data berhasil dihapus');
    }

    public function search(): mixed
    {
        $name = $this->request->getVar('name') ?? '';
        $data = $this->member->getMembersByName($name);

        return response()->setJSON($data);
    }
}
