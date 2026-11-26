<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Laporan Penjualan (Sales)</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Reports</a></li>
                    <li class="breadcrumb-item active">Sales</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <!-- Filter Card -->
        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filter Periode Penjualan</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('reports/sales') ?>" method="get" class="form-inline">
                    <div class="form-group mb-2 mr-3">
                        <label for="start_date" class="mr-2">Dari Tanggal:</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="<?= esc($start_date) ?>" required>
                    </div>
                    <div class="form-group mb-2 mr-3">
                        <label for="end_date" class="mr-2">Sampai Tanggal:</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="<?= esc($end_date) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary mb-2 mr-2">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    <a href="<?= base_url('reports/sales') ?>" class="btn btn-secondary mb-2">
                        <i class="fas fa-sync-alt mr-1"></i> Reset
                    </a>
                </form>
            </div>
        </div>

        <!-- Ringkasan Box -->
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box shadow-sm">
                    <span class="info-box-icon bg-info"><i class="fas fa-shopping-cart"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Transaksi</span>
                        <span class="info-box-number"><?= count($sales) ?> Transaksi</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box shadow-sm">
                    <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Omset Penjualan</span>
                        <span class="info-box-number"><?= rupiah($totalOmset) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Laporan -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Data Riwayat Penjualan</h3>
            </div>
            <div class="card-body table-responsive">
                <table id="example1" class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="text-center">No.</th>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Total Tagihan</th>
                            <th>Diskon (%)</th>
                            <th>Grand Total</th>
                            <th>Kasir</th>
                            <th style="width: 15%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; if (!empty($sales) && is_array($sales)): ?>
                            <?php foreach ($sales as $s): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?>.</td>
                                    <td><strong><?= esc($s['invoice']) ?></strong></td>
                                    <td><?= date('d-m-Y', strtotime($s['date'])) ?></td>
                                    <td><?= esc($s['customer_name'] ?? 'Umum') ?></td>
                                    <td><?= rupiah($s['total_price']) ?></td>
                                    <td><?= esc($s['discount']) ?>%</td>
                                    <td class="text-success font-weight-bold"><?= rupiah($s['final_price']) ?></td>
                                    <td><?= esc($s['user_name'] ?? 'Kasir') ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-info btn-detail mr-1" data-id="<?= $s['sale_id'] ?>">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </button>
                                        <a href="<?= base_url('transactions/sales/receipt/' . $s['sale_id']) ?>" target="_blank" class="btn btn-xs btn-default">
                                            <i class="fas fa-print mr-1"></i> Struk
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Penjualan -->
<div class="modal fade" id="modal-detail-sale" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Detail Transaksi Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th style="width: 35%;">No. Invoice</th>
                                <td>: <span id="detail_invoice" class="font-weight-bold"></span></td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>: <span id="detail_date"></span></td>
                            </tr>
                            <tr>
                                <th>Customer</th>
                                <td>: <span id="detail_customer"></span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th style="width: 35%;">Kasir</th>
                                <td>: <span id="detail_cashier"></span></td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>: <span id="detail_note">-</span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <h6 class="font-weight-bold mb-2">Item Terjual:</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 5%;" class="text-center">No</th>
                                <th>Nama Produk</th>
                                <th>Satuan</th>
                                <th class="text-right">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="detail_item_table">
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-right">Total Tagihan</th>
                                <th class="text-right" id="detail_subtotal"></th>
                            </tr>
                            <tr>
                                <th colspan="5" class="text-right">Diskon (%)</th>
                                <th class="text-right" id="detail_discount"></th>
                            </tr>
                            <tr class="table-success">
                                <th colspan="5" class="text-right font-weight-bold">Grand Total</th>
                                <th class="text-right font-weight-bold" id="detail_grandtotal"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.btn-detail').click(function() {
            let saleId = $(this).data('id');
            $.ajax({
                url: '<?= base_url('reports/sales/detail'); ?>/' + saleId,
                method: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        let s = res.sale;
                        $('#detail_invoice').text(s.invoice);
                        $('#detail_date').text(s.date);
                        $('#detail_customer').text(s.customer_name || 'Umum');
                        $('#detail_cashier').text(s.user_name || 'Kasir');
                        $('#detail_note').text(s.note || '-');
                        $('#detail_subtotal').text('Rp. ' + Number(s.total_price).toLocaleString('id-ID'));
                        $('#detail_discount').text((s.discount || 0) + '%');
                        $('#detail_grandtotal').text('Rp. ' + Number(s.final_price).toLocaleString('id-ID'));

                        let rows = '';
                        if (res.items && res.items.length > 0) {
                            res.items.forEach(function(item, idx) {
                                rows += `
                                    <tr>
                                        <td class="text-center">${idx + 1}</td>
                                        <td>${item.item_name}</td>
                                        <td>${item.unit_name || '-'}</td>
                                        <td class="text-right">Rp. ${Number(item.price).toLocaleString('id-ID')}</td>
                                        <td class="text-center">${item.quantity}</td>
                                        <td class="text-right">Rp. ${Number(item.total).toLocaleString('id-ID')}</td>
                                    </tr>
                                `;
                            });
                        } else {
                            rows = '<tr><td colspan="6" class="text-center text-muted">Detail item tidak ditemukan</td></tr>';
                        }
                        $('#detail_item_table').html(rows);
                        $('#modal-detail-sale').modal('show');
                    } else {
                        alert(res.message || 'Gagal memuat detail transaksi');
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan memuat data.');
                }
            });
        });
    });
</script>

