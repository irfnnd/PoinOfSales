<?php

namespace App\Controllers;

use App\Libraries\Template;

class Dashboard extends BaseController
{
    protected $template;

    public function __construct()
    {
        $this->template = new Template();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        $currentMonth = date('m');
        $currentYear = date('Y');

        // 1. Statistik Penjualan Hari Ini
        $todayStats = $db->table('sales')
            ->select('COUNT(sale_id) as total_trx, COALESCE(SUM(final_price), 0) as total_revenue')
            ->where('date', $today)
            ->get()
            ->getRowArray();

        // 2. Statistik Omset Bulan Ini
        $monthStats = $db->table('sales')
            ->select('COALESCE(SUM(final_price), 0) as month_revenue')
            ->where('MONTH(date)', $currentMonth)
            ->where('YEAR(date)', $currentYear)
            ->get()
            ->getRowArray();

        // 3. Produk dengan Stok Menipis (<= 10)
        $lowStockItems = $db->table('items')
            ->select('items.item_id, items.barcode, items.name, items.stock, units.name as unit_name')
            ->join('units', 'units.unit_id = items.unit_id', 'left')
            ->where('items.stock <=', 10)
            ->orderBy('items.stock', 'ASC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // 4. 5 Transaksi Penjualan Terbaru
        $recentSales = $db->table('sales')
            ->select('sales.sale_id, sales.invoice, sales.date, sales.final_price, customers.name as customer_name, users.name as user_name')
            ->join('customers', 'customers.customer_id = sales.customer_id', 'left')
            ->join('users', 'users.user_id = sales.user_id', 'left')
            ->orderBy('sales.sale_id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // 5. 5 Produk Terlaris
        $topItems = $db->table('transaction_items')
            ->select('item_name, SUM(quantity) as total_qty, SUM(total) as total_sales')
            ->groupBy('item_name')
            ->orderBy('total_qty', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // 6. Data Grafik Penjualan 7 Hari Terakhir
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $row = $db->table('sales')
                ->select('COALESCE(SUM(final_price), 0) as daily_total')
                ->where('date', $date)
                ->get()
                ->getRowArray();

            $chartLabels[] = date('d M', strtotime($date));
            $chartData[] = (int) ($row['daily_total'] ?? 0);
        }

        $data = [
            'today_trx'       => (int) ($todayStats['total_trx'] ?? 0),
            'today_revenue'   => (int) ($todayStats['total_revenue'] ?? 0),
            'month_revenue'   => (int) ($monthStats['month_revenue'] ?? 0),
            'low_stock_items' => $lowStockItems,
            'recent_sales'    => $recentSales,
            'top_items'       => $topItems,
            'chart_labels'    => json_encode($chartLabels),
            'chart_data'      => json_encode($chartData),
        ];

        echo $this->template->load('template', 'dashboard', $data);
    }
}
