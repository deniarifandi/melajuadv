<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

class Galeri extends BaseController
{
    protected GaleriModel $model;

    public function __construct()
    {
        $this->model = new GaleriModel();
    }

    public function index()
    {
        return view('admin/galeri/index', [
            'title'  => 'Kelola Galeri',
            'galeri' => $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/galeri/form', [
            'title'  => 'Tambah Foto Galeri',
            'galeri' => null,
        ]);
    }

    public function create()
    {
        $rules = [
            'caption'    => 'required|max_length[255]',
            'link_url'   => 'permit_empty|valid_url',
            'sort_order' => 'permit_empty|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');

        if (! $file instanceof UploadedFile || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->withInput()->with('error', 'Gambar wajib diunggah.');
        }

        $uploadError = $this->validateUpload($file);
        if ($uploadError !== null) {
            return $uploadError;
        }

        $path = $this->storeUpload($file);

        $this->model->insert([
            'caption'    => (string) $this->request->getPost('caption'),
            'image'      => $path,
            'link_url'   => (string) $this->request->getPost('link_url'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
        ]);

        return redirect()->to(base_url('admin/galeri'))->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $galeri = $this->model->find($id);

        if ($galeri === null) {
            throw PageNotFoundException::forPageNotFound('Foto galeri tidak ditemukan.');
        }

        return view('admin/galeri/form', [
            'title'  => 'Edit Foto Galeri',
            'galeri' => $galeri,
        ]);
    }

    public function update(int $id)
    {
        $galeri = $this->model->find($id);

        if ($galeri === null) {
            throw PageNotFoundException::forPageNotFound('Foto galeri tidak ditemukan.');
        }

        $rules = [
            'caption'    => 'required|max_length[255]',
            'link_url'   => 'permit_empty|valid_url',
            'sort_order' => 'permit_empty|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'caption'    => (string) $this->request->getPost('caption'),
            'link_url'   => (string) $this->request->getPost('link_url'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
        ];

        $file = $this->request->getFile('image');

        if ($file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $uploadError = $this->validateUpload($file);
            if ($uploadError !== null) {
                return $uploadError;
            }

            $data['image'] = $this->storeUpload($file);
            $this->removeUpload($galeri['image']);
        }

        $this->model->update($id, $data);

        return redirect()->to(base_url('admin/galeri'))->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $galeri = $this->model->find($id);

        if ($galeri === null) {
            throw PageNotFoundException::forPageNotFound('Foto galeri tidak ditemukan.');
        }

        $this->removeUpload($galeri['image']);
        $this->model->delete($id);

        return redirect()->to(base_url('admin/galeri'))->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validateUpload(UploadedFile $file)
    {
        if (! $file->isValid()) {
            return redirect()->back()->withInput()->with('error', 'Upload gambar gagal: ' . $file->getErrorString());
        }

        $rules = [
            'image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,5120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        return null;
    }

    private function storeUpload(UploadedFile $file): string
    {
        $dir = FCPATH . 'uploads/galeri';

        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        return 'uploads/galeri/' . $newName;
    }

    private function removeUpload(?string $path): void
    {
        if ($path === null || ! str_starts_with($path, 'uploads/galeri/')) {
            return;
        }

        $fullPath = FCPATH . $path;

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
