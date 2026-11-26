<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'supplier_id' => 1,
                'name'        => 'PT Sumber Makmur Sejahtera',
                'phone'       => '081234567890',
                'address'     => 'Jl. Industri No. 12, Jakarta Barat',
                'description' => 'Supplier snack, biskuit, dan makanan ringan',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'supplier_id' => 2,
                'name'        => 'CV Bintang Niaga Jaya',
                'phone'       => '082198765432',
                'address'     => 'Jl. Pahlawan No. 45, Surabaya',
                'description' => 'Distributor minuman botol, kaleng, dan serbuk',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'supplier_id' => 3,
                'name'        => 'UD Harapan Sukses',
                'phone'       => '085712344321',
                'address'     => 'Jl. Sudirman No. 88, Bandung',
                'description' => 'Supplier kebutuhan perlengkapan rumah tangga dan toiletries',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('suppliers')->insertBatch($data);
    }
}

