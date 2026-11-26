<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'   => 'admin',
                'password'   => sha1('admin123'),
                'name'       => 'Administrator',
                'address'    => 'Kantor Pusat',
                'level'      => 1, // 1: Admin
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'kasir',
                'password'   => sha1('kasir123'),
                'name'       => 'Kasir Toko',
                'address'    => 'Toko Cabang',
                'level'      => 2, // 2: Kasir
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        $this->db->table('users')->insertBatch($data);
    }
}

