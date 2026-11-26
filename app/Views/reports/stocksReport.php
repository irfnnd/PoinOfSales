<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Laporan Mutasi Stok (Stocks)</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Reports</a></li>
                    <li class="breadcrumb-item active">Stocks</li>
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
                <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filter Mutasi Stok</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('reports/stocks') ?>" method="get" class="form-inline">
                    <div class="form-group mb-2 mr-3">
                        <label for="type" class="mr-2">Tipe:</label>
                        <select name="type" id="type" class="form-control">
                            <option value="">-- Semua Tipe --</option>
                            <option value="in" <?= ($type === 'in') ? 'selected' : '' ?>>Stock In (Masuk)</option>
                            <option value="out" <?= ($type === 'out') ? 'selected' : '' ?>>Stock Out (Keluar)</option>
                        </select>
                    </div>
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
                    <a href="<?= base_url('reports/stocks') ?>" class="btn btn-secondary mb-2">
                        <i class="fas fa-sync-alt mr-1"></i> Reset
                    </a>
                </form>
            </div>
        </div>

        <!-- Tabel Laporan Stok -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Mutasi Stok Barang</h3>
            </div>
            <div class="card-body table-responsive">
                <table id="example1" class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="text-center">No.</th>
                            <th>Tanggal</th>
                            <th>Barcode</th>
                            <th>Nama Item</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Jumlah (Qty)</th>
                            <th>Supplier / Rekanan</th>
                            <th>Keterangan / Detail</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; if (!empty($stocks) && is_array($stocks)): ?>
                            <?php foreach ($stocks as $st): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?>.</td>
                                    <td><?= date('d-m-Y', strtotime($st['date'])) ?></td>
                                    <td><?= esc($st['barcode']) ?></td>
                                    <td><?= esc($st['item_name']) ?></td>
                                    <td class="text-center">
                                        <?php if (strtolower($st['type']) == 'in'): ?>
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-arrow-down mr-1"></i> In</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger px-2 py-1"><i class="fas fa-arrow-up mr-1"></i> Out</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center font-weight-bold"><?= esc($st['qty']) ?></td>
                                    <td><?= esc($st['supplier_name'] ?? '-') ?></td>
                                    <td><?= esc($st['detail'] ?? '-') ?></td>
                                    <td><?= esc($st['user_name'] ?? 'User') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

