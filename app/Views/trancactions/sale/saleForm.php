<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Sales <small class="text-muted">| Transaksi Penjualan</small></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Transactions</a></li>
                    <li class="breadcrumb-item active">Sales</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Info Transaksi & Customer -->
            <div class="col-lg-4">
                <div class="card card-widget">
                    <div class="card-body">
                        <table style="width: 100%;">
                            <tr>
                                <td style="vertical-align:top; width: 30%;">
                                    <label for="date">Tanggal</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="date" value="<?= date('Y-m-d') ?>" name="date" id="date" class="form-control">
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align:top;">
                                    <label for="user">Kasir</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="text" name="user" id="user" class="form-control" value="<?= esc(session()->get('name') ?? 'Kasir') ?>" readonly>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align:top;">
                                    <label for="customer_name">Customer</label>
                                </td>
                                <td>
                                    <div class="form-group input-group">
                                        <input type="hidden" id="customer_id" value="1">
                                        <input type="text" value="Umum" id="customer_name" class="form-control" readonly>
                                        <span class="input-group-append">
                                            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-cus">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Form Pilih Item -->
            <div class="col-lg-4">
                <div class="card card-widget">
                    <div class="card-body">
                        <form id="formItem">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="vertical-align:top; width: 30%;">
                                        <label for="barcode">Barcode</label>
                                    </td>
                                    <td>
                                        <!-- Hidden Item Inputs -->
                                        <input type="hidden" id="item_id" name="item_id">
                                        <input type="hidden" id="item_name" name="item_name">
                                        <input type="hidden" id="price" name="price">
                                        <input type="hidden" id="stock" name="stock">
                                        <input type="hidden" id="unit_name" name="unit_name">

                                        <!-- Barcode with Search Button -->
                                        <div class="form-group input-group">
                                            <input type="text" id="barcode" name="barcode" class="form-control" placeholder="Scan / Cari item..." autocomplete="off">
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-item">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top;">
                                        <label for="qty">Qty</label>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <input type="number" id="qty" name="qty" value="1" min="1" class="form-control" required>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="d-flex justify-content-end">
                                            <button type="button" id="add_cart" class="btn btn-primary">
                                                <i class="fas fa-cart-plus mr-1"></i> Add to Cart
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Display Invoice & Total -->
            <div class="col-lg-4">
                <div class="card card-widget">
                    <div class="card-body">
                        <div class="text-right">
                            <h4>Invoice: <b><span id="invoice_val"><?= esc($invoice); ?></span></b></h4>
                            <h1><b><span id="grand_total2" style="font-size: 38pt; color: #28a745;">Rp. 0</span></b></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Keranjang Belanja -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-widget">
                    <div class="card-body table-responsive">
                        <table class="table table-sm table-bordered table-striped">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 5%;" class="text-center">No.</th>
                                    <th>Barcode</th>
                                    <th>Product Item</th>
                                    <th>Unit</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th style="width: 10%;">Discount Item</th>
                                    <th style="width: 15%;">Total</th>
                                    <th style="width: 15%;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="cart_table">
                                <tr id="empty_row">
                                    <td colspan="9" class="text-center text-muted py-3">Tidak ada item di keranjang</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pembayaran, Diskon, Kembalian, dan Catatan -->
        <div class="row">
            <div class="col-lg-3">
                <div class="card card-widget">
                    <div class="card-body">
                        <table style="width: 100%;">
                            <tr>
                                <td style="vertical-align:top; width: 40%;">
                                    <label for="sub_total">Sub Total</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="number" id="sub_total" class="form-control" value="0" readonly>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align:top;">
                                    <label for="discount">Discount (%)</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="number" id="discount" value="0" min="0" max="100" class="form-control">
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align:top;">
                                    <label for="grand_total">Grand Total</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="number" id="grand_total" class="form-control" value="0" readonly>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card card-widget">
                    <div class="card-body">
                        <table style="width: 100%;">
                            <tr>
                                <td style="vertical-align:top; width: 35%;">
                                    <label for="cash">Cash (Bayar)</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="number" id="cash" class="form-control" value="0" min="0">
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="vertical-align:top;">
                                    <label for="change">Kembalian</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="number" id="change" class="form-control" value="0" readonly>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card card-widget">
                    <div class="card-body">
                        <table style="width: 100%;">
                            <tr>
                                <td style="vertical-align:top; width: 30%;">
                                    <label for="note">Catatan</label>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <textarea id="note" rows="3" class="form-control" placeholder="Catatan transaksi..."></textarea>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card card-widget">
                    <div class="card-body text-center">
                        <button class="btn btn-flat btn-warning btn-block mb-3" id="cancel_payment" type="button">
                            <i class="fas fa-sync-alt mr-1"></i> Batal / Reset
                        </button>
                        <button class="btn btn-flat btn-success btn-block btn-lg" id="process_payment" type="button">
                            <i class="fas fa-paper-plane mr-1"></i> Proses Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Pilih Produk -->
<div class="modal fade" id="modal-item" tabindex="-1" role="dialog" aria-labelledby="modalItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalItemLabel">Pilih Produk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body table-responsive">
                <table class="table table-sm table-bordered table-striped" id="tabel-items-modal" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Barcode</th>
                            <th>Nama Item</th>
                            <th>Unit</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items) && is_array($items)): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= esc($item['barcode']); ?></td>
                                    <td><?= esc($item['name']); ?></td>
                                    <td><?= esc($item['unit_name']); ?></td>
                                    <td><?= rupiah(esc($item['price'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?= ($item['stock'] > 0) ? 'success' : 'danger' ?>">
                                            <?= esc($item['stock']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-info select_item" 
                                            data-id="<?= $item['item_id']; ?>" 
                                            data-barcode="<?= esc($item['barcode']); ?>"
                                            data-name="<?= esc($item['name']); ?>" 
                                            data-unit="<?= esc($item['unit_name']); ?>" 
                                            data-stock="<?= $item['stock']; ?>" 
                                            data-price="<?= $item['price']; ?>">
                                            <i class="fas fa-check"></i> Pilih
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Data item tidak ditemukan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pilih Customer -->
<div class="modal fade" id="modal-cus" tabindex="-1" role="dialog" aria-labelledby="modalCusLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCusLabel">Pilih Pelanggan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body table-responsive">
                <table class="table table-sm table-bordered table-striped" id="tabel-cus-modal" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 10%;" class="text-center">No.</th>
                            <th>Nama Customer</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; if (!empty($customers) && is_array($customers)): ?>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td class="text-center"><?= $i++; ?></td>
                                    <td><?= esc($customer['name']); ?></td>
                                    <td><?= esc($customer['phone'] ?? '-'); ?></td>
                                    <td><?= esc($customer['address'] ?? '-'); ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-info select_customer" 
                                            data-id="<?= $customer['customer_id']; ?>"
                                            data-name="<?= esc($customer['name']); ?>">
                                            <i class="fas fa-check"></i> Pilih
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Data customer tidak ditemukan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTable untuk modal item dan customer
        if ($.fn.DataTable.isDataTable('#tabel-items-modal')) {
            $('#tabel-items-modal').DataTable().destroy();
        }
        $('#tabel-items-modal').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false
        });

        if ($.fn.DataTable.isDataTable('#tabel-cus-modal')) {
            $('#tabel-cus-modal').DataTable().destroy();
        }
        $('#tabel-cus-modal').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false
        });

        // 1. Pilih Item dari Modal
        $(document).on('click', '.select_item', function() {
            var id = $(this).data('id');
            var barcode = $(this).data('barcode');
            var name = $(this).data('name');
            var price = $(this).data('price');  
            var unit = $(this).data('unit');
            var stock = $(this).data('stock');

            $('#item_id').val(id);
            $('#barcode').val(barcode);
            $('#price').val(price);
            $('#item_name').val(name);
            $('#unit_name').val(unit);
            $('#stock').val(stock);
            $('#qty').val(1).focus();
            $('#modal-item').modal('hide');
        });

        // 2. Pilih Customer dari Modal
        $(document).on('click', '.select_customer', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            $('#customer_id').val(id);
            $('#customer_name').val(name);
            $('#modal-cus').modal('hide');
        });

        // 3. Helper format Rupiah
        function formatRupiah(number) {
            var reverse = Math.round(number).toString().split('').reverse().join('');
            var ribuan = reverse.match(/\d{1,3}/g);
            return 'Rp. ' + ribuan.join('.').split('').reverse().join('');
        }

        // 4. Hitung Subtotal, Grand Total, dan Kembalian
        function calculateAll() {
            let subtotal = 0;
            $('#cart_table tr').each(function() {
                let rowTotal = $(this).find('.total').text();
                if (rowTotal !== '') {
                    subtotal += parseFloat(rowTotal) || 0;
                }
            });

            $('#sub_total').val(subtotal);

            let discountPercent = parseFloat($('#discount').val()) || 0;
            if (discountPercent > 100) discountPercent = 100;
            if (discountPercent < 0) discountPercent = 0;

            let discountAmount = (discountPercent / 100) * subtotal;
            let grandTotal = Math.max(0, subtotal - discountAmount);

            $('#grand_total').val(grandTotal);
            $('#grand_total2').text(formatRupiah(grandTotal));

            // Hitung kembalian
            let cash = parseFloat($('#cash').val()) || 0;
            let change = cash - grandTotal;
            $('#change').val(change >= 0 ? change : 0);
        }

        $('#discount, #cash').on('input', function() {
            calculateAll();
        });

        // 5. Tambah Item ke Keranjang
        $('#add_cart').click(function(e) {
            e.preventDefault();

            let item_id = $('#item_id').val();
            let item_name = $('#item_name').val();
            let unit_name = $('#unit_name').val();
            let barcode = $('#barcode').val();
            let price = parseFloat($('#price').val()) || 0;
            let qty = parseInt($('#qty').val()) || 1;
            let stock = parseInt($('#stock').val()) || 0;

            if (barcode === '' || item_id === '') {
                alert('Pilih item terlebih dahulu melalui tombol search di samping barcode!');
                return;
            }

            if (qty <= 0) {
                alert('Jumlah quantity minimal 1!');
                return;
            }

            // Cek apakah item sudah ada di tabel cart
            let existingRow = $('#cart_table tr[data-item-id="' + item_id + '"]');
            if (existingRow.length > 0) {
                let currentQty = parseInt(existingRow.find('.qty').text()) || 0;
                let newQty = currentQty + qty;

                if (stock > 0 && newQty > stock) {
                    alert('Stok tidak mencukupi! Stok saat ini: ' + stock);
                    return;
                }

                existingRow.find('.qty').text(newQty);
                let newTotal = price * newQty;
                existingRow.find('.total').text(newTotal);

                // Reset form input item
                $('#formItem')[0].reset();
                $('#item_id').val('');
                calculateAll();
                return;
            }

            if (stock > 0 && qty > stock) {
                alert('Stok tidak mencukupi! Stok saat ini: ' + stock);
                return;
            }

            let no = $('#cart_table tr:not(#empty_row)').length + 1;

            $.ajax({
                url: '<?= base_url('transactions/sales/addCart'); ?>',
                method: 'POST',
                data: {
                    no: no,
                    item_id: item_id,
                    item_name: item_name,
                    unit_name: unit_name,
                    barcode: barcode,
                    price: price,
                    qty: qty
                },
                dataType: 'json',
                success: function(response) {
                    $('#empty_row').remove();
                    $('#cart_table').append(response.output);
                    $('#formItem')[0].reset();
                    $('#item_id').val('');
                    calculateAll();
                },
                error: function() {
                    alert('Gagal menambahkan item ke keranjang');
                }
            });
        });

        // 6. Hapus Item dari Keranjang
        $(document).on('click', '.delete_cart', function() {
            let row = $(this).closest('tr');
            row.remove();

            // Atur ulang nomor urut
            let no = 1;
            $('#cart_table tr').each(function() {
                if ($(this).attr('id') !== 'empty_row') {
                    $(this).find('td:first-child').text(no++);
                }
            });

            if ($('#cart_table tr').length === 0) {
                $('#cart_table').append('<tr id="empty_row"><td colspan="9" class="text-center text-muted py-3">Tidak ada item di keranjang</td></tr>');
            }

            calculateAll();
        });

        // 7. Edit Quantity Item
        $(document).on('click', '.edit_cart', function() {
            let row = $(this).closest('tr');
            let currentQty = row.find('.qty').text().trim();

            row.find('.qty').html(`
                <div class="d-flex align-items-center">
                    <input type="number" value="${currentQty}" class="form-control form-control-sm input_qty" style="width: 70px;" min="1">
                    <button type="button" class="btn btn-xs ml-1 btn-success save_qty">
                        <i class="fas fa-check"></i>
                    </button>
                </div>
            `);
            $(this).hide();
        });

        // Simpan edit quantity
        $(document).on('click', '.save_qty', function() {
            let row = $(this).closest('tr');
            let newQty = parseInt(row.find('.input_qty').val()) || 1;

            if (newQty <= 0) {
                alert('Quantity harus minimal 1');
                return;
            }

            row.find('.qty').text(newQty);
            let price = parseFloat(row.find('.price').text()) || 0;
            let newTotal = price * newQty;
            row.find('.total').text(newTotal);

            row.find('.edit_cart').show();
            calculateAll();
        });

        // 8. Batal / Reset Transaksi
        $('#cancel_payment').click(function() {
            if (confirm('Apakah Anda yakin ingin membatalkan transaksi ini?')) {
                $('#cart_table').html('<tr id="empty_row"><td colspan="9" class="text-center text-muted py-3">Tidak ada item di keranjang</td></tr>');
                $('#formItem')[0].reset();
                $('#item_id').val('');
                $('#customer_id').val('1');
                $('#customer_name').val('Umum');
                $('#sub_total').val('0');
                $('#discount').val('0');
                $('#grand_total').val('0');
                $('#cash').val('0');
                $('#change').val('0');
                $('#note').val('');
                $('#grand_total2').text('Rp. 0');
            }
        });

        // 9. Proses Pembayaran
        $('#process_payment').click(function(e) {
            e.preventDefault();

            let cartRows = $('#cart_table tr:not(#empty_row)');
            if (cartRows.length === 0) {
                alert('Keranjang belanja masih kosong! Tambahkan produk terlebih dahulu.');
                return;
            }

            let grand_total = parseFloat($('#grand_total').val()) || 0;
            let cash = parseFloat($('#cash').val()) || 0;

            if (cash < grand_total) {
                alert('Uang cash (Rp. ' + cash + ') kurang dari Grand Total (Rp. ' + grand_total + ')!');
                $('#cash').focus();
                return;
            }

            let cartItems = [];
            cartRows.each(function() {
                let row = $(this);
                let item = {
                    item_id: row.find('.item_id').val() || row.data('item-id'),
                    item_name: row.find('.item_name').text().trim(),
                    unit_name: row.find('.unit_name').text().trim(),
                    barcode: row.find('.barcode').text().trim(),
                    price: parseFloat(row.find('.price').text()) || 0,
                    qty: parseInt(row.find('.qty').text()) || 1,
                    total: parseFloat(row.find('.total').text()) || 0
                };
                cartItems.push(item);
            });

            let transactionData = {
                customer_id: $('#customer_id').val() || null,
                date: $('#date').val(),
                sub_total: parseFloat($('#sub_total').val()) || 0,
                discount: parseFloat($('#discount').val()) || 0,
                grand_total: grand_total,
                cash: cash,
                remaining: parseFloat($('#change').val()) || 0,
                note: $('#note').val(),
                payment_method: 'Cash',
                status: 'Paid',
                cart_items: cartItems
            };

            $('#process_payment').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

            $.ajax({
                url: '<?= base_url('transactions/sales/processPayment'); ?>',
                method: 'POST',
                data: transactionData,
                dataType: 'json',
                success: function(response) {
                    $('#process_payment').prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Proses Transaksi');
                    if (response.status === 'success') {
                        // Buka popup cetak struk otomatis
                        if (response.transaction_id) {
                            window.open('<?= base_url('transactions/sales/receipt'); ?>/' + response.transaction_id, '_blank', 'width=450,height=600');
                        }
                        alert(response.message || 'Transaksi berhasil diproses!');
                        window.location.reload();
                    } else {
                        alert(response.message || 'Gagal memproses transaksi');
                    }
                },
                error: function() {
                    $('#process_payment').prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Proses Transaksi');
                    alert('Terjadi kesalahan koneksi ke server saat memproses transaksi.');
                }
            });
        });
    });
</script>
