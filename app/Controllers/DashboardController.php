<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Department;
use App\Models\ImageManagement;
use App\Models\Instagram;
use App\Models\Member;
use App\Models\Profile;
use App\Models\Registration;
use App\Models\User;

class DashboardController extends BaseController
{
    private Profile $profile;
    private User $user;

    public function __construct() {
        $this->profile = new Profile();
        $this->user = new User();
    }

    public function index()
    {
        if ($this->request->isAJAX()) {
            $member = new Member();
            $department = new Department();
            $registration = new Registration();
            $username = $this->profile->first()['instagram'];
            $instagram = new Instagram($username);

            $id = $registration->selectMax('recruitment_id', 'r')->first()['r'];

            return response()->setJSON([
                'member' => $member->where('status', 'Aktif')->countAllResults(),
                'department' => $department->countAllResults(),
                'registrar' => $registration->where('recruitment_id', $id)->countAllResults(),
                'follower' => $instagram->getFollowersCount(),
                'instagram' => $username,
                'statistics' => $registration->statistics($id)
            ]);
        }

        return view('dashboard/index', ['title' => 'Dashboard']);
    }

    public function settings()
    {
        $imageManagement = new ImageManagement();

        return view('dashboard/settings', [
            'title' => 'Pengaturan',
            'user' => $this->user->find(session('id')),
            'profile' => $this->profile->first(),
            'errors' => session()->getFlashdata('errors'),
            'structurals' => $imageManagement->findAll(),
        ]);
    }

    public function profile()
    {
        $data = $this->request->getPost();

        $fields = ['hero', 'logo'];
        $files = [];

        foreach ($fields as $field) {
            $files[$field] = $this->profile->getFile($this->request, $field);
            $data[$field] = $files[$field]?->getRandomName() ?? $data["old_$field"];
        }
        
        if (!$this->profile->save($data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->profile->errors());
        }

        foreach ($files as $key => $file) {
            $file?->move('assets/images/', $data[$key]) && unlink("assets/images/{$data["old_$key"]}");
        }

        return redirect()->back()->with('status', 'Profil berhasil diperbarui');
    }

    public function user()
    {
        $data = $this->request->getPost();
        $result = $this->user->find(session('id'));
        
        if ($data['new_password'] || $data['repeat_password']) {
            $data['password'] = password_hash($data['new_password'], PASSWORD_DEFAULT);
        } else {
            $data['password'] = $result['password'];
        }

        $this->user->updateValidationRule($result['id']);

        if(!$this->user->update($result['id'], $data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->user->errors());
        }

        return redirect()->back()->with('status', 'User berhasil diperbarui');
    }
}
