<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaketTarifModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Tarif extends BaseController
{
    protected PaketTarifModel $model;

    public function __construct()
    {
        $this->model = new PaketTarifModel();
    }

    public function index()
    {
        return view('admin/tarif/index', [
            'title' => 'Kelola Tarif',
            'paket' => $this->model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/tarif/form', [
            'title' => 'Tambah Paket Tarif',
            'paket' => null,
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert($this->payload());

        return redirect()->to(base_url('admin/tarif'))->with('success', 'Paket tarif berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $paket = $this->model->find($id);

        if ($paket === null) {
            throw PageNotFoundException::forPageNotFound('Paket tarif tidak ditemukan.');
        }

        return view('admin/tarif/form', [
            'title' => 'Edit Paket Tarif',
            'paket' => $paket,
        ]);
    }

    public function update(int $id)
    {
        $paket = $this->model->find($id);

        if ($paket === null) {
            throw PageNotFoundException::forPageNotFound('Paket tarif tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->payload());

        return redirect()->to(base_url('admin/tarif'))->with('success', 'Paket tarif berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $paket = $this->model->find($id);

        if ($paket === null) {
            throw PageNotFoundException::forPageNotFound('Paket tarif tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to(base_url('admin/tarif'))->with('success', 'Paket tarif berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'tag'         => 'required|max_length[100]',
            'title'       => 'required|max_length[150]',
            'description' => 'permit_empty|max_length[255]',
            'price'       => 'required|is_natural',
            'unit'        => 'permit_empty|max_length[100]',
            'sort_order'  => 'permit_empty|is_natural',
        ];
    }

    private function payload(): array
    {
        return [
            'tag'         => (string) $this->request->getPost('tag'),
            'title'       => (string) $this->request->getPost('title'),
            'description' => (string) $this->request->getPost('description'),
            'price'       => (int) $this->request->getPost('price'),
            'unit'        => (string) $this->request->getPost('unit'),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
        ];
    }
}
