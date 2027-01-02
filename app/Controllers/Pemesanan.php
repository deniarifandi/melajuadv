<?php

namespace App\Controllers;

use App\Models\FormulirPemesananModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Pemesanan extends BaseController
{
    private const JAMINAN_OPTIONS = [
        'KTP + MOTOR + STNK',
        'KTP + FC KK + SIM A/C (aktif)',
        'KTP + FC KK + KTM/KTA (aktif)',
        'KTP + FC KK + NPWP',
        'KTP (2) + FC KK',
    ];

    private const DURASI_OPTIONS = [
        '1 HARI (24 Jam)',
        '1 ½ Hari (36 Jam)',
        '2 Hari (48 Jam)',
        '3 Hari (72 Jam)',
        '7 Hari (168 Jam)',
    ];

    private const JUMLAH_UNIT_OPTIONS = [
        '1 Unit',
        '2 Unit',
        '3 Unit',
        '4 Unit',
        '5 Unit',
    ];

    public function index(): string
    {
        return view('pemesanan/form', [
            'jaminanOptions'      => self::JAMINAN_OPTIONS,
            'durasiOptions'       => self::DURASI_OPTIONS,
            'jumlahUnitOptions'   => self::JUMLAH_UNIT_OPTIONS,
        ]);
    }

    public function submit()
    {
        $fieldNames = [
            'nama_lengkap',
            'alamat_lengkap',
            'nomor_telepon',
            'email',
            'tanggal',
            'pukul_pengambilan',
            'tujuan_destinasi',
            'jaminan',
            'durasi_sewa',
            'jumlah_unit',
            'setuju_syarat',
        ];

        foreach ($fieldNames as $fieldName) {
            $value = $this->request->getPost($fieldName);
            if ($value !== null && ! is_string($value)) {
                return redirect()->back()->withInput()->with('error', 'Isian formulir tidak valid. Periksa kembali lalu coba lagi.');
            }
        }

        $rules = [
            'nama_lengkap'      => 'required|max_length[200]',
            'alamat_lengkap'    => 'required',
            'nomor_telepon'     => 'required|max_length[40]',
            'email'             => 'required|valid_email|max_length[254]',
            'tanggal'           => 'required|valid_date[Y-m-d]',
            'pukul_pengambilan' => 'required',
            'tujuan_destinasi'  => 'required|max_length[255]',
            'jaminan'           => 'required|in_list[' . implode(',', self::JAMINAN_OPTIONS) . ']',
            'durasi_sewa'       => 'required|in_list[' . implode(',', self::DURASI_OPTIONS) . ']',
            'jumlah_unit'       => 'required|in_list[' . implode(',', self::JUMLAH_UNIT_OPTIONS) . ']',
            'setuju_syarat'     => 'required|in_list[SETUJU]',
        ];

        $messages = [
            'nama_lengkap' => [
                'required'   => 'NAMA LENGKAP wajib diisi.',
                'max_length' => 'NAMA LENGKAP terlalu panjang.',
            ],
            'alamat_lengkap' => [
                'required' => 'ALAMAT LENGKAP wajib diisi.',
            ],
            'nomor_telepon' => [
                'required'   => 'NOMOR TELEPON wajib diisi.',
                'max_length' => 'NOMOR TELEPON terlalu panjang.',
            ],
            'email' => [
                'required'    => 'EMAIL wajib diisi.',
                'valid_email' => 'Masukkan alamat EMAIL yang valid.',
                'max_length'  => 'EMAIL terlalu panjang.',
            ],
            'tanggal' => [
                'required'   => 'TANGGAL wajib diisi.',
                'valid_date' => 'Masukkan TANGGAL yang valid.',
            ],
            'pukul_pengambilan' => [
                'required' => 'PUKUL PENGAMBILAN wajib diisi.',
            ],
            'tujuan_destinasi' => [
                'required'   => 'TUJUAN / DESTINASI wajib diisi.',
                'max_length' => 'TUJUAN / DESTINASI terlalu panjang.',
            ],
            'jaminan' => [
                'required' => 'Pilih satu JAMINAN.',
                'in_list'  => 'Pilih salah satu opsi JAMINAN yang tersedia.',
            ],
            'durasi_sewa' => [
                'required' => 'Pilih DURASI SEWA.',
                'in_list'  => 'Pilih salah satu opsi DURASI SEWA yang tersedia.',
            ],
            'jumlah_unit' => [
                'required' => 'Pilih JUMLAH UNIT.',
                'in_list'  => 'Pilih salah satu opsi JUMLAH UNIT yang tersedia.',
            ],
            'setuju_syarat' => [
                'required' => 'Persetujuan syarat dan ketentuan wajib diberikan.',
                'in_list'  => 'Pilih SETUJU untuk melanjutkan.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $time = (string) $this->request->getPost('pukul_pengambilan');
        if (preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $time) !== 1) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['pukul_pengambilan' => 'Masukkan PUKUL PENGAMBILAN yang valid.']);
        }

        $data = [
            'nama_lengkap'      => trim((string) $this->request->getPost('nama_lengkap')),
            'alamat_lengkap'    => trim((string) $this->request->getPost('alamat_lengkap')),
            'nomor_telepon'     => trim((string) $this->request->getPost('nomor_telepon')),
            'email'             => trim((string) $this->request->getPost('email')),
            'tanggal'           => (string) $this->request->getPost('tanggal'),
            'pukul_pengambilan' => $time . ':00',
            'tujuan_destinasi'  => trim((string) $this->request->getPost('tujuan_destinasi')),
            'jaminan'           => (string) $this->request->getPost('jaminan'),
            'durasi_sewa'       => (string) $this->request->getPost('durasi_sewa'),
            'jumlah_unit'       => (int) substr((string) $this->request->getPost('jumlah_unit'), 0, 1),
            'syarat_disetujui'  => 1,
        ];

        try {
            if ((new FormulirPemesananModel())->insert($data) === false) {
                log_message('error', 'Order form submission could not be saved.');

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Pemesanan belum tersimpan. Silakan coba lagi.');
            }
        } catch (DatabaseException) {
            log_message('error', 'Order form submission could not be saved because of a database error.');

            return redirect()->back()
                ->withInput()
                ->with('error', 'Pemesanan belum tersimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('pemesanan'))
            ->with('success', 'Formulir berhasil dikirim dan tersimpan. Pengiriman ini belum mengonfirmasi status booking.');
    }
}
