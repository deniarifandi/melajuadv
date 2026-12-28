<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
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

    public function sitemap()
    {
        $lastmod = null;

        foreach ([new PaketTarifModel(), new GaleriModel(), new UlasanModel()] as $model) {
            $row = $model->where('is_active', 1)->orderBy('updated_at', 'DESC')->first();

            if (is_array($row) && ! empty($row['updated_at']) && ($lastmod === null || $row['updated_at'] > $lastmod)) {
                $lastmod = $row['updated_at'];
            }
        }

        $url        = rtrim(base_url('/'), '/') . '/';
        $lastmodW3c = $lastmod !== null ? date('c', strtotime($lastmod)) : date('c');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n"
            . '  <url>' . "\n"
            . '    <loc>' . htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>' . "\n"
            . '    <lastmod>' . $lastmodW3c . '</lastmod>' . "\n"
            . '    <changefreq>weekly</changefreq>' . "\n"
            . '    <priority>1.0</priority>' . "\n"
            . '  </url>' . "\n";

        $artikels = (new ArtikelModel())
            ->published()
            ->orderBy('published_at', 'DESC')
            ->findAll();

        foreach ($artikels as $artikel) {
            $artikelUrl = rtrim(base_url('artikel/' . $artikel['slug']), '/');
            $artikelMod = ! empty($artikel['updated_at'])
                ? date('c', strtotime($artikel['updated_at']))
                : date('c', strtotime($artikel['published_at'] ?? 'now'));

            $xml .= '  <url>' . "\n"
                . '    <loc>' . htmlspecialchars($artikelUrl, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>' . "\n"
                . '    <lastmod>' . $artikelMod . '</lastmod>' . "\n"
                . '    <changefreq>monthly</changefreq>' . "\n"
                . '    <priority>0.7</priority>' . "\n"
                . '  </url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }
}
