<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'item_id'     => 1,
                'barcode'     => 'A001',
                'name'        => 'Indomie Goreng Spesial',
                'category_id' => 3, // Sembako & Kebutuhan Pokok
                'unit_id'     => 1, // Pcs
                'price'       => 3500,
                'stock'       => 100,
                'image'       => null,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'item_id'     => 2,
                'barcode'     => 'A002',
                'name'        => 'Teh Botol Sosro 450ml',
                'category_id' => 2, // Minuman
                'unit_id'     => 3, // Botol
                'price'       => 6000,
                'stock'       => 50,
                'image'       => null,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'item_id'     => 3,
                'barcode'     => 'A003',
                'name'        => 'Chitato Sapi Panggang 68g',
                'category_id' => 1, // Makanan Ringan
                'unit_id'     => 2, // Pack
                'price'       => 11500,
                'stock'       => 40,
                'image'       => null,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'item_id'     => 4,
                'barcode'     => 'A004',
                'name'        => 'Aqua Air Mineral 600ml',
                'category_id' => 2, // Minuman
                'unit_id'     => 3, // Botol
                'price'       => 4000,
                'stock'       => 80,
                'image'       => null,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'item_id'     => 5,
                'barcode'     => 'A005',
                'name'        => 'Sabun Mandi Lifebuoy Total 10',
                'category_id' => 4, // Kebutuhan Rumah Tangga
                'unit_id'     => 1, // Pcs
                'price'       => 4500,
                'stock'       => 60,
                'image'       => null,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('items')->insertBatch($data);
    }
}

