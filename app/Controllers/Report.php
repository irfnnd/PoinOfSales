<?php

namespace App\Controllers;

use App\Libraries\Template;
use App\Models\SaleModel;
use App\Models\StockModel;

class Report extends BaseController
{
    protected $template;
    protected $saleModel;
    protected $stockModel;

    public function __construct()
    {
        $this->template = new Template();
        $this->saleModel = new SaleModel();
        $this->stockModel = new StockModel();
    }

    public function sales()
    {
        $db = \Config\Database::connect();
        $startDate = $this->request->getGet('start_date') ?: date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?: date('Y-m-d');

        $builder = $db->table('sales')
            ->select('sales.*, customers.name as customer_name, users.name as user_name')
            ->join('customers', 'customers.customer_id = sales.customer_id', 'left')
            ->join('users', 'users.user_id = sales.user_id', 'left')
            ->where('sales.date >=', $startDate)
            ->where('sales.date <=', $endDate)
            ->orderBy('sales.date', 'DESC')
            ->orderBy('sales.sale_id', 'DESC');

        $sales = $builder->get()->getResultArray();

        $totalOmset = 0;
        foreach ($sales as $s) {
            $totalOmset += $s['final_price'];
        }

        $data = [
            'sales'      => $sales,
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'totalOmset' => $totalOmset,
        ];

        echo $this->template->load('template', 'reports/salesReport', $data);
    }

    public function saleDetail($saleId)
    {
        $db = \Config\Database::connect();

        $sale = $db->table('sales')
            ->select('sales.*, customers.name as customer_name, users.name as user_name')
            ->join('customers', 'customers.customer_id = sales.customer_id', 'left')
            ->join('users', 'users.user_id = sales.user_id', 'left')
            ->where('sales.sale_id', $saleId)
            ->get()->getRowArray();

        if (!$sale) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }

        // Cari transaksi terkait untuk mendapatkan detail barang
        $transaction = $db->table('transactions')
            ->where('DATE(transaction_date)', $sale['date'])
            ->where('grand_total', $sale['final_price'])
            ->orderBy('transaction_id', 'DESC')
            ->get()->getRowArray();

        $items = [];
        if ($transaction) {
            $items = $db->table('transaction_items')
                ->where('transaction_id', $transaction['transaction_id'])
                ->get()->getResultArray();
        }

        return $this->response->setJSON([
            'status'      => 'success',
            'sale'        => $sale,
            'transaction' => $transaction,
            'items'       => $items,
        ]);
    }

    public function stocks()
    {
        $db = \Config\Database::connect();
        $type = $this->request->getGet('type'); // 'in', 'out', atau null (semua)
        $startDate = $this->request->getGet('start_date') ?: date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?: date('Y-m-d');

        $builder = $db->table('stocks')
            ->select('stocks.*, items.name as item_name, items.barcode, suppliers.name as supplier_name, users.name as user_name')
            ->join('items', 'items.item_id = stocks.item_id', 'left')
            ->join('suppliers', 'suppliers.supplier_id = stocks.supplier_id', 'left')
            ->join('users', 'users.user_id = stocks.user_id', 'left')
            ->where('stocks.date >=', $startDate)
            ->where('stocks.date <=', $endDate)
            ->orderBy('stocks.date', 'DESC')
            ->orderBy('stocks.stock_id', 'DESC');

        if (!empty($type)) {
            $builder->where('stocks.type', $type);
        }

        $stocks = $builder->get()->getResultArray();

        $data = [
            'stocks'     => $stocks,
            'type'       => $type,
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];

        echo $this->template->load('template', 'reports/stocksReport', $data);
    }
}

