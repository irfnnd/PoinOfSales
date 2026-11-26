<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'stock_id'    => 1,
                'item_id'     => 1, // Indomie Goreng
                'type'        => 'in',
                'detail'      => 'Kulakan awal dari supplier',
                'supplier_id' => 1,
                'qty'         => 100,
                'date'        => date('Y-m-d'),
                'user_id'     => 1, // Admin
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'stock_id'    => 2,
                'item_id'     => 2, // Teh Botol
                'type'        => 'in',
                'detail'      => 'Kulakan awal dari distributor minuman',
                'supplier_id' => 2,
                'qty'         => 50,
                'date'        => date('Y-m-d'),
                'user_id'     => 1,
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'stock_id'    => 3,
                'item_id'     => 3, // Chitato
                'type'        => 'in',
                'detail'      => 'Kulakan awal dari supplier snack',
                'supplier_id' => 1,
                'qty'         => 40,
                'date'        => date('Y-m-d'),
                'user_id'     => 1,
                'created_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('stocks')->insertBatch($data);
    }
}

