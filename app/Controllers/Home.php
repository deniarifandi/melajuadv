<?php

namespace App\Controllers;

use App\Models\GaleriModel;
use App\Models\PaketTarifModel;
use App\Models\UlasanModel;

class Home extends BaseController
{
    public function index(): string
    {
        $assets = [
            'logo'      => base_url('assets/img/logo.png'),
            'bike'      => base_url('assets/img/bike.jpg'),
            'bromoHero' => base_url('assets/img/hero-bromo.jpg'),
        ];

        for ($i = 1; $i <= 9; $i++) {
            $assets[sprintf('p%02d', $i)] = base_url(sprintf('assets/img/gallery-%02d.webp', $i));
        }

        $paket = (new PaketTarifModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $galeriRows = (new GaleriModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $ulasanRows = (new UlasanModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $galeri = array_map(static function (array $row): array {
            return [
                'caption' => $row['caption'],
                'image'   => base_url($row['image']),
                'link'    => $row['link_url'] ?: '#',
            ];
        }, $galeriRows);

        $ulasan = array_map(static function (array $row): array {
            return [
                'name'   => $row['name'],
                'text'   => $row['text'],
                'rating' => (int) $row['rating'],
            ];
        }, $ulasanRows);

        return view('home', [
            'assets' => $assets,
            'paket'  => $paket,
            'galeri' => $galeri,
            'ulasan' => $ulasan,
        ]);
    }
}
