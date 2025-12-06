<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Period;

class PeriodController extends BaseController
{
    private Period $period;

    public function __construct()
    {
        $this->period = new Period();
    }

    public function index()
    {
        return $this->request->isAJAX()
            ? $this->response->setJSON($this->period->findAll())
            : view('dashboard/period/index', ['title' => 'Periode']);

        // return view('dashboard/period/index', [
        //     'title' => 'Periode Kepengurusan',
        //     'periods' => $this->period->findAll(),
        // ]);
    }

    public function show($id = null)
    {
        return response()->setJSON($this->period->find($id));
    }

    public function create()
    {
        $data = $this->request->getPost();
        $data['id'] = uniqid('pe');
        
        if (!$this->period->save($data)) {
            return redirect()->back()->with('status', 'Periode gagal ditambahkan');
        }

        return redirect()->back()->with('status', 'Periode berhasil ditambahkan');
    }

    public function update($id = null)
    {
        $data = $this->request->getPost();

        if (!$this->period->update($id, $data)) {
            return redirect()->back()->with('status', 'Periode gagal diubah');
        }
        
        return redirect()->back()->with('status', 'Periode berhasil diubah');
    }
}
