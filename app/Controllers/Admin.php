<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use App\Models\GaleriModel;
use App\Models\PaketTarifModel;
use App\Models\UlasanModel;

class Admin extends BaseController
{
    public function index()
    {
        $tarifModel   = new PaketTarifModel();
        $galeriModel  = new GaleriModel();
        $ulasanModel  = new UlasanModel();
        $artikelModel = new ArtikelModel();

        return view('admin/index', [
            'title'    => 'Dashboard',
            'username' => session()->get('username'),
            'stats'    => [
                'tarif_total'    => $tarifModel->countAllResults(),
                'tarif_active'   => $tarifModel->where('is_active', 1)->countAllResults(),
                'galeri_total'   => $galeriModel->countAllResults(),
                'galeri_active'  => $galeriModel->where('is_active', 1)->countAllResults(),
                'ulasan_total'   => $ulasanModel->countAllResults(),
                'ulasan_active'  => $ulasanModel->where('is_active', 1)->countAllResults(),
                'artikel_total'  => $artikelModel->countAllResults(),
                'artikel_publish' => (new ArtikelModel())->published()->countAllResults(),
            ],
        ]);
    }
}
