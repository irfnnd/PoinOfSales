<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'customer_id' => 1,
                'name'        => 'Umum',
                'gender'      => 'L',
                'phone'       => '-',
                'address'     => 'Pelanggan Umum / Non-Member',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'customer_id' => 2,
                'name'        => 'Budi Santoso',
                'gender'      => 'L',
                'phone'       => '081377889900',
                'address'     => 'Jl. Mawar No. 5, Jakarta Timur',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'customer_id' => 3,
                'name'        => 'Siti Aminah',
                'gender'      => 'P',
                'phone'       => '085211223344',
                'address'     => 'Jl. Kenanga No. 17, Depok',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'customer_id' => 4,
                'name'        => 'Ahmad Kurniawan',
                'gender'      => 'L',
                'phone'       => '087855667788',
                'address'     => 'Jl. Dahlia No. 23, Tangerang',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('customers')->insertBatch($data);
    }
}

