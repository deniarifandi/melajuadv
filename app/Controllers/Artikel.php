<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Artikel extends BaseController
{
    public function index()
    {
        $items = (new ArtikelModel())
            ->published()
            ->orderBy('published_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('artikel/index', [
            'title'       => 'Artikel & Tips Rental Trail Bromo — MELAJU ADV',
            'description' => 'Kumpulan artikel, panduan, dan tips sewa motor trail Honda CRF 150L untuk perjalanan Malang dan Bromo bersama MELAJU ADV.',
            'canonical'   => base_url('artikel'),
            'ogImage'     => base_url('assets/img/og-image.jpg'),
            'ogType'      => 'website',
            'items'       => $items,
        ]);
    }

    public function show(string $slug)
    {
        $item = (new ArtikelModel())
            ->published()
            ->where('slug', $slug)
            ->first();

        if ($item === null) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        $metaTitle = trim((string) ($item['meta_title'] ?? '')) !== '' ? $item['meta_title'] : $item['title'] . ' — MELAJU ADV';
        $metaDesc  = trim((string) ($item['meta_description'] ?? '')) !== '' ? $item['meta_description'] : ArtikelModel::excerptOf($item, 160);
        $ogImage   = ! empty($item['image']) ? base_url($item['image']) : base_url('assets/img/og-image.jpg');

        return view('artikel/show', [
            'title'       => $metaTitle,
            'description' => $metaDesc,
            'canonical'   => base_url('artikel/' . $item['slug']),
            'ogImage'     => $ogImage,
            'ogType'      => 'article',
            'item'        => $item,
        ]);
    }
}
