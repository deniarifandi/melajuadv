<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FormulirPemesananModel;

class Pemesanan extends BaseController
{
    public function index()
    {
        $pemesanan = (new FormulirPemesananModel())
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/pemesanan/index', [
            'title'     => 'Formulir Pemesanan',
            'pemesanan' => $pemesanan,
        ]);
    }
}
