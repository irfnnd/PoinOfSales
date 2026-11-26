<?php

namespace App\Controllers;

use App\Libraries\Template;
use App\Models\SaleModel;
use App\Models\CustomerModel;
use App\Models\ItemModel;
use App\Models\TransactionModel;

class Sale extends BaseController
{
    protected $template;
    protected $saleModel;
    protected $customerModel;
    protected $itemModel;
    protected $transactionModel;

    public function __construct()
    {
        // Load the Template library and Models
        $this->template = new Template();
        $this->saleModel = new SaleModel();
        $this->customerModel = new CustomerModel();
        $this->itemModel = new ItemModel();
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        // Load the template and view
        $customers = $this->customerModel->getCustomers();
        $items = $this->itemModel->getItems();

        $data = [
            'items'     => $items,
            'customers' => $customers,
            'invoice'   => $this->saleModel->invoice_no()
        ];
        echo $this->template->load('template', 'trancactions/sale/saleForm', $data);
    }

    public function addCart()
    {
        if ($this->request->isAJAX()) {
            $no        = $this->request->getPost('no');
            $item_id   = $this->request->getPost('item_id');
            $item_name = $this->request->getPost('item_name');
            $unit_name = $this->request->getPost('unit_name');
            $barcode   = $this->request->getPost('barcode');
            $price     = (float) $this->request->getPost('price');
            $qty       = (int) $this->request->getPost('qty');

            if ($qty < 1) {
                $qty = 1;
            }

            // Hitung total harga
            $total = $price * $qty;

            // Buat output baris baru dengan struktur atribut class & data yang rapi
            $output = '
                <tr data-item-id="' . esc($item_id) . '">
                    <td class="text-center">' . esc($no) . '</td>
                    <input type="hidden" class="item_id" value="' . esc($item_id) . '">
                    <td class="barcode">' . esc($barcode) . '</td>
                    <td class="item_name">' . esc($item_name) . '</td>
                    <td class="unit_name">' . esc($unit_name) . '</td>
                    <td class="price">' . esc($price) . '</td>
                    <td class="qty">' . esc($qty) . '</td>
                    <td class="discount">0</td>
                    <td class="total">' . esc($total) . '</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-xs btn-info edit_cart mr-1" data-item-id="' . esc($item_id) . '">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" class="btn btn-xs btn-danger delete_cart" data-item-id="' . esc($item_id) . '">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            ';

            return $this->response->setJSON([
                'status' => 'success',
                'output' => $output
            ]);
        }
    }

    public function removeCart()
    {
        return $this->response->setJSON(['status' => 'success']);
    }

    public function processPayment()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $customer_id    = $this->request->getPost('customer_id') ?: null;
        $sub_total      = (float) ($this->request->getPost('sub_total') ?? 0);
        $discount       = (float) ($this->request->getPost('discount') ?? 0);
        $grand_total    = (float) ($this->request->getPost('grand_total') ?? 0);
        $cash           = (float) ($this->request->getPost('cash') ?? 0);
        $remaining      = (float) ($this->request->getPost('remaining') ?? 0);
        $note           = $this->request->getPost('note') ?? '';
        $date           = $this->request->getPost('date') ?: date('Y-m-d');
        $payment_method = $this->request->getPost('payment_method') ?: 'Cash';
        $status         = $this->request->getPost('status') ?: 'Paid';
        $cart_items     = $this->request->getPost('cart_items');

        if (empty($cart_items) || !is_array($cart_items)) {
            return $this->response->setJSON([
                'status'  => 'failure',
                'message' => 'Keranjang belanja kosong! Silakan tambahkan item terlebih dahulu.'
            ]);
        }

        if ($cash < $grand_total) {
            return $this->response->setJSON([
                'status'  => 'failure',
                'message' => 'Uang cash kurang dari Grand Total!'
            ]);
        }

        $userId = session()->get('user_id') ?: 1;
        $invoice = $this->saleModel->invoice_no();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Catat ke tabel transactions
            $transactionData = [
                'customer_id'      => $customer_id,
                'transaction_date' => date('Y-m-d H:i:s'),
                'sub_total'        => $sub_total,
                'discount'         => $discount,
                'grand_total'      => $grand_total,
                'payment_method'   => $payment_method,
                'status'           => $status,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];
            $transaction_id = $this->transactionModel->insertTransaction($transactionData);

            // 2. Catat ke tabel sales
            $saleData = [
                'invoice'     => $invoice,
                'customer_id' => $customer_id,
                'total_price' => $sub_total,
                'discount'    => $discount,
                'final_price' => $grand_total,
                'cash'        => $cash,
                'remaining'   => $remaining,
                'note'        => $note,
                'date'        => $date,
                'user_id'     => $userId,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];
            $this->saleModel->insert($saleData);

            // 3. Simpan item transaksi dan kurangi stok item
            foreach ($cart_items as $item) {
                $itemId = $item['item_id'] ?? null;
                $qty    = (int) ($item['qty'] ?? 1);

                $itemData = [
                    'transaction_id' => $transaction_id,
                    'item_id'        => $itemId,
                    'item_name'      => $item['item_name'] ?? '',
                    'unit_name'      => $item['unit_name'] ?? '',
                    'barcode'        => $item['barcode'] ?? '',
                    'price'          => $item['price'] ?? 0,
                    'quantity'       => $qty,
                    'total'          => $item['total'] ?? 0,
                    'created_at'     => date('Y-m-d H:i:s'),
                    'updated_at'     => date('Y-m-d H:i:s'),
                ];
                $this->transactionModel->insertTransactionItem($itemData);

                // Kurangi stok barang
                if ($itemId) {
                    $this->itemModel->update_stock_out([
                        'item_id' => $itemId,
                        'qty'     => $qty
                    ]);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'status'  => 'failure',
                    'message' => 'Terjadi kesalahan transaksi database.'
                ]);
            }

            return $this->response->setJSON([
                'status'         => 'success',
                'message'        => 'Transaksi penjualan berhasil diproses! Invoice: ' . $invoice,
                'invoice'        => $invoice,
                'transaction_id' => $transaction_id
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'status'  => 'failure',
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function printReceipt($transactionId)
    {
        $db = \Config\Database::connect();

        $transaction = $db->table('transactions')
            ->select('transactions.*, customers.name as customer_name')
            ->join('customers', 'customers.customer_id = transactions.customer_id', 'left')
            ->where('transactions.transaction_id', $transactionId)
            ->get()->getRowArray();

        if (!$transaction) {
            return redirect()->to('transactions/sales')->with('error', 'Transaksi tidak ditemukan');
        }

        $sale = $db->table('sales')
            ->select('sales.*, users.name as user_name')
            ->join('users', 'users.user_id = sales.user_id', 'left')
            ->where('sales.date', date('Y-m-d', strtotime($transaction['transaction_date'])))
            ->where('sales.final_price', $transaction['grand_total'])
            ->orderBy('sale_id', 'DESC')
            ->get()->getRowArray();

        $items = $db->table('transaction_items')
            ->where('transaction_id', $transactionId)
            ->get()->getResultArray();

        $data = [
            'transaction' => $transaction,
            'sale'        => $sale,
            'items'       => $items,
        ];

        return view('trancactions/sale/receiptPrint', $data);
    }
}

