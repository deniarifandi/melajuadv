<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

class Artikel extends BaseController
{
    protected ArtikelModel $model;

    public function __construct()
    {
        $this->model = new ArtikelModel();
    }

    public function index()
    {
        return view('admin/artikel/index', [
            'title'   => 'Kelola Artikel',
            'artikel' => $this->model->orderBy('published_at', 'DESC')->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/artikel/form', [
            'title'   => 'Tulis Artikel',
            'artikel' => null,
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->payload(null);

        $file = $this->request->getFile('image');
        if ($file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $uploadError = $this->validateUpload($file);
            if ($uploadError !== null) {
                return $uploadError;
            }
            $data['image'] = $this->storeUpload($file);
        }

        $this->model->insert($data);

        return redirect()->to(base_url('admin/artikel'))->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $artikel = $this->model->find($id);

        if ($artikel === null) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        return view('admin/artikel/form', [
            'title'   => 'Edit Artikel',
            'artikel' => $artikel,
        ]);
    }

    public function update(int $id)
    {
        $artikel = $this->model->find($id);

        if ($artikel === null) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->payload($id);

        $file = $this->request->getFile('image');
        if ($file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $uploadError = $this->validateUpload($file);
            if ($uploadError !== null) {
                return $uploadError;
            }
            $data['image'] = $this->storeUpload($file);
            $this->removeUpload($artikel['image']);
        }

        $this->model->update($id, $data);

        return redirect()->to(base_url('admin/artikel'))->with('success', 'Artikel berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $artikel = $this->model->find($id);

        if ($artikel === null) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        $this->removeUpload($artikel['image']);
        $this->model->delete($id);

        return redirect()->to(base_url('admin/artikel'))->with('success', 'Artikel berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title'            => 'required|max_length[200]',
            'slug'             => 'permit_empty|max_length[220]',
            'excerpt'          => 'permit_empty',
            'content'          => 'required',
            'meta_title'       => 'permit_empty|max_length[200]',
            'meta_description' => 'permit_empty|max_length[320]',
            'published_at'     => 'permit_empty',
        ];
    }

    private function payload(?int $ignoreId): array
    {
        $title = trim((string) $this->request->getPost('title'));
        $slugInput = trim((string) $this->request->getPost('slug'));
        $slug = $this->uniqueSlug($this->slugify($slugInput !== '' ? $slugInput : $title), $ignoreId);

        $isPublished = $this->request->getPost('is_published') ? 1 : 0;
        $publishedRaw = trim((string) $this->request->getPost('published_at'));
        $publishedAt = $this->normalizeDateTime($publishedRaw);

        if ($publishedAt === null) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        return [
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => trim((string) $this->request->getPost('excerpt')),
            'content'          => (string) $this->request->getPost('content'),
            'meta_title'       => trim((string) $this->request->getPost('meta_title')),
            'meta_description' => trim((string) $this->request->getPost('meta_description')),
            'is_published'     => $isPublished,
            'published_at'     => $publishedAt,
        ];
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';
        $text = trim($text, '-');

        return $text !== '' ? $text : 'artikel-' . date('YmdHis');
    }

    private function uniqueSlug(string $slug, ?int $ignoreId): string
    {
        $base = $slug;
        $i = 2;

        while (true) {
            $builder = $this->model->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder = $builder->where('id !=', $ignoreId);
            }

            if ($builder->countAllResults() === 0) {
                return $slug;
            }

            $slug = $base . '-' . $i;
            $i++;
        }
    }

    private function normalizeDateTime(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $value = str_replace('T', ' ', $value);

        foreach (['Y-m-d H:i:s', 'Y-m-d H:i'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date !== false) {
                return $date->format('Y-m-d H:i:s');
            }
        }

        $timestamp = strtotime($value);

        return $timestamp !== false ? date('Y-m-d H:i:s', $timestamp) : null;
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
        $dir = FCPATH . 'uploads/artikel';

        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        return 'uploads/artikel/' . $newName;
    }

    private function removeUpload(?string $path): void
    {
        if ($path === null || ! str_starts_with($path, 'uploads/artikel/')) {
            return;
        }

        $fullPath = FCPATH . $path;

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
