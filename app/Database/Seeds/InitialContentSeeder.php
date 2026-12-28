<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialContentSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ---- Paket tarif awal ----
        if ($this->db->table('paket_tarif')->countAllResults() === 0) {
            $tarif = [
                [
                    'tag'         => 'Weekday · 24 jam',
                    'title'       => 'Hari kerja',
                    'description' => 'Minggu 21.00 – Jumat 18.00 WIB',
                    'price'       => 200000,
                    'unit'        => '/ 24 jam',
                    'is_featured' => 0,
                    'is_active'   => 1,
                    'sort_order'  => 1,
                ],
                [
                    'tag'         => 'Weekend · 24 jam',
                    'title'       => 'Akhir pekan',
                    'description' => 'Jumat 18.00 – Minggu 21.00 WIB',
                    'price'       => 250000,
                    'unit'        => '/ 24 jam',
                    'is_featured' => 1,
                    'is_active'   => 1,
                    'sort_order'  => 2,
                ],
                [
                    'tag'         => 'Long time',
                    'title'       => '36 jam',
                    'description' => '1½ hari · weekday & weekend',
                    'price'       => 350000,
                    'unit'        => null,
                    'is_featured' => 0,
                    'is_active'   => 1,
                    'sort_order'  => 3,
                ],
                [
                    'tag'         => 'Long time',
                    'title'       => '48 jam',
                    'description' => '2 hari · weekday & weekend',
                    'price'       => 400000,
                    'unit'        => null,
                    'is_featured' => 0,
                    'is_active'   => 1,
                    'sort_order'  => 4,
                ],
                [
                    'tag'         => 'Long time',
                    'title'       => '72 jam',
                    'description' => '3 hari · weekday & weekend',
                    'price'       => 550000,
                    'unit'        => null,
                    'is_featured' => 0,
                    'is_active'   => 1,
                    'sort_order'  => 5,
                ],
                [
                    'tag'         => 'Long time',
                    'title'       => '168 jam',
                    'description' => '7 hari · weekday & weekend',
                    'price'       => 1000000,
                    'unit'        => null,
                    'is_featured' => 0,
                    'is_active'   => 1,
                    'sort_order'  => 6,
                ],
            ];

            foreach ($tarif as $row) {
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('paket_tarif')->insert($row);
            }
        }

        // ---- Galeri awal ----
        if ($this->db->table('galeri')->countAllResults() === 0) {
            $galeri = [
                ['Harmoni dengan alam', 'assets/img/gallery-01.webp', 'https://www.instagram.com/p/DhLR5a9JRac/'],
                ['Simfoni dalam perjalanan', 'assets/img/gallery-02.webp', 'https://www.instagram.com/p/DgUNXd2JxEe/'],
                ['Menjejak lautan pasir', 'assets/img/gallery-03.webp', 'https://www.instagram.com/p/DgM6jZJp6B5/'],
                ['Kabut pagi, cerita baru', 'assets/img/gallery-04.webp', 'https://www.instagram.com/p/DY_kdxBpIYI/'],
                ['Bersama di Bromo', 'assets/img/gallery-05.webp', 'https://www.instagram.com/p/DX4qU9KAWtA/'],
                ['Pagi di batas cakrawala', 'assets/img/gallery-06.webp', 'https://www.instagram.com/p/DX3_fNaiSn2/'],
                ['Menembus kabut Bromo', 'assets/img/gallery-07.webp', 'https://www.instagram.com/p/DgM-PzbpsYx/'],
                ['Dibentuk oleh perjalanan', 'assets/img/gallery-08.webp', 'https://www.instagram.com/p/DXyeqEoiRS-/'],
                ['Momen bersama di Bromo', 'assets/img/gallery-09.webp', 'https://www.instagram.com/p/DXuSo3miV6Y/'],
                ['Rider di kaki Bromo', 'assets/img/gallery-03.webp', 'https://www.instagram.com/p/DgM6jZJp6B5/'],
                ['Dua pengendara di kabut', 'assets/img/gallery-07.webp', 'https://www.instagram.com/p/DgM-PzbpsYx/'],
            ];

            foreach ($galeri as $i => [$caption, $image, $link]) {
                $this->db->table('galeri')->insert([
                    'caption'    => $caption,
                    'image'      => $image,
                    'link_url'   => $link,
                    'is_active'  => 1,
                    'sort_order' => $i + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // ---- Ulasan awal ----
        if ($this->db->table('ulasan')->countAllResults() === 0) {
            $ulasan = [
                ['Jefry Juli', 'Rekomen sewa motor buat ke Bromo, harga murah, penjual ramah.'],
                ['Moh Dzulfikar Novansya', 'Motornya bagus, enak dipakai. Proses sewa cepat, harga terjangkau, dan pelayanannya ramah. Recommended!'],
                ['Kamela Dwipa', 'Pelayanannya mantap, unitnya sip semua! Rekomen buat sewa trail di sini.'],
                ['Novita Salsabila', 'Pelayanan top, motor oke, view keren.'],
                ['Putra Priwes', 'Pelayanan bagus dan sepeda motornya enak.'],
                ['Kayla Putri Ramadina', 'Harga masih ramah di kantong, kendaraan terawat, pelayanan sangat ramah dan selalu gercep. Sangat direkomendasikan buat yang mau rental, good service! 😊✨💯'],
                ['Jafin R. P. P', 'Pelayanan ramah, unit terawat, harga standar, tidak mengecewakan. Josjis! 🙌'],
                ['Bagas Ardhi', 'Unitnya josjis semua, ownernya asik, sangat puas sewa trail di sini. 👍👍👍👍'],
                ['Fransisca Mardealine', 'Worth it poll! ✨'],
                ['Coklat Susue', 'Aku rekomendasiin, rental paling epic di sini. Yang punya rental ramah banget! 🤗🤗'],
            ];

            foreach ($ulasan as $i => [$name, $text]) {
                $this->db->table('ulasan')->insert([
                    'name'       => $name,
                    'text'       => $text,
                    'rating'     => 5,
                    'is_active'  => 1,
                    'sort_order' => $i + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
