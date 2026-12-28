<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UlasanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Ulasan extends BaseController
{
    protected UlasanModel $model;

    public function __construct()
    {
        $this->model = new UlasanModel();
    }

    public function index()
    {
        return view('admin/ulasan/index', [
            'title'  => 'Kelola Ulasan',
            'ulasan' => $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/ulasan/form', [
            'title'  => 'Tambah Ulasan',
            'ulasan' => null,
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert($this->payload());

        return redirect()->to(base_url('admin/ulasan'))->with('success', 'Ulasan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $ulasan = $this->model->find($id);

        if ($ulasan === null) {
            throw PageNotFoundException::forPageNotFound('Ulasan tidak ditemukan.');
        }

        return view('admin/ulasan/form', [
            'title'  => 'Edit Ulasan',
            'ulasan' => $ulasan,
        ]);
    }

    public function update(int $id)
    {
        $ulasan = $this->model->find($id);

        if ($ulasan === null) {
            throw PageNotFoundException::forPageNotFound('Ulasan tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->payload());

        return redirect()->to(base_url('admin/ulasan'))->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $ulasan = $this->model->find($id);

        if ($ulasan === null) {
            throw PageNotFoundException::forPageNotFound('Ulasan tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to(base_url('admin/ulasan'))->with('success', 'Ulasan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name'       => 'required|max_length[150]',
            'text'       => 'required',
            'rating'     => 'required|in_list[1,2,3,4,5]',
            'sort_order' => 'permit_empty|is_natural',
        ];
    }

    private function payload(): array
    {
        return [
            'name'       => (string) $this->request->getPost('name'),
            'text'       => (string) $this->request->getPost('text'),
            'rating'     => (int) $this->request->getPost('rating'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) ($this->request->getPost('sort_order') ?? 0),
        ];
    }
}
