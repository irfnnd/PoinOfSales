<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Urutan pemanggilan memperhatikan relasi foreign key
        $this->call('UserSeeder');
        $this->call('SupplierSeeder');
        $this->call('CustomerSeeder');
        $this->call('CategorySeeder');
        $this->call('UnitSeeder');
        $this->call('ItemSeeder');
        $this->call('StockSeeder');
    }
}

