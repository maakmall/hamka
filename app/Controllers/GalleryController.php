<?php

namespace App\Controllers;

use App\Models\Department;
use App\Models\Gallery;
use CodeIgniter\RESTful\ResourceController;

class GalleryController extends ResourceController
{
    private Gallery $gallery;

    public function __construct() {
        $this->gallery = new Gallery();
    }

    /**
     * Return an array of resource objects, themselves in array format
     *
     * @return mixed
     */
    public function index()
    {
        return view('dashboard/gallery/index', [
            'title' => 'Galeri',
            'galleries' => $this->gallery->getAll(true)
        ]);
    }

    /**
     * Return the properties of a resource object
     *
     * @return mixed
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties
     *
     * @return mixed
     */
    public function new()
    {
        $departments = new Department();

        return view('dashboard/gallery/new', [
            'title' => 'Tambah foto galeri',
            'errors' => session()->getFlashdata('errors'),
            'departments' => $departments->findAll()
        ]);
    }

    /**
     * Create a new resource object, from "posted" parameters
     *
     * @return mixed
     */
    public function create()
    {
        $data = $this->request->getPost();
        $image = $this->request->getFile('image');
        $data['id'] = uniqid('ga');
        $data['image'] = $image->getRandomName();

        if (!$this->gallery->save($data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->gallery->errors());
        }

        $image->move('assets/images/galleries', $data['image']);

        return redirect()
            ->to('/dashboard/galeri')
            ->with('status', 'Foto berhasil ditambahkan');
    }

    /**
     * Return the editable properties of a resource object
     *
     * @return mixed
     */
    public function edit($id = null)
    {
        $departments = new Department();

        return view('dashboard/gallery/edit', [
            'title' => 'Edit foto galeri',
            'errors' => session()->getFlashdata('errors'),
            'departments' => $departments->findAll(),
            'gallery' => $this->gallery->find($id)
        ]);
    }

    /**
     * Add or update a model resource, from "posted" properties
     *
     * @return mixed
     */
    public function update($id = null)
    {
        $data = $this->request->getPost();
        $image = $this->_getImage();
        $data['image'] = $image?->getRandomName() ?? $data['old_image'];

        $this->gallery->updateValidationRules();

        if (!$this->gallery->update($id, $data)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->gallery->errors());
        }

        $image?->move('assets/images/galleries', $data['image']) && unlink("assets/images/galleries/{$data['old_image']}");

        return redirect()->to('/dashboard/galeri')->with('status', 'Foto berhasil diubah');
    }

    /**
     * Delete the designated resource object from the model
     *
     * @return mixed
     */
    public function delete($id = null)
    {
        $data = $this->gallery->find($id);

        $this->gallery->delete($id) && unlink("assets/images/galleries/{$data['image']}");

        return redirect()->to('/dashboard/galeri')->with('status', 'Foto berhasil dihapus');
    }

    public function _getImage()
    {
        return ($_FILES['image']['error'] == 0) ? $this->request->getFile('image') : null;
    }
}
