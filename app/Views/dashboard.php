<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Dashboard <small class="text-muted">| Ringkasan Toko</small></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>"><i class="fas fa-tachometer-alt"></i></a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <!-- Row 1: Small Boxes (Master Data) -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3><?= count_items(); ?></h3>
            <p>Items</p>
          </div>
          <div class="icon">
            <i class="fas fa-shopping-bag"></i>
          </div>
          <a href="<?= base_url('products/items') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3><?= count_suppliers(); ?></h3>
            <p>Suppliers</p>
          </div>
          <div class="icon">
            <i class="fas fa-truck"></i>
          </div>
          <a href="<?= base_url('suppliers') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3><?= count_customers(); ?></h3>
            <p>Customers</p>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
          <a href="<?= base_url('customers') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3><?= count_users(); ?></h3>
            <p>Users</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-plus"></i>
          </div>
          <a href="<?= (session()->get('level') == 1) ? base_url('users') : base_url('transactions/sales') ?>" class="small-box-footer">
            <?= (session()->get('level') == 1) ? 'More info' : 'Kasir POS' ?> <i class="fas fa-arrow-circle-right"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Row 2: Info Boxes (Ringkasan Penjualan & Akses Cepat) -->
    <div class="row">
      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box shadow-sm">
          <span class="info-box-icon bg-primary"><i class="fas fa-receipt"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Transaksi Hari Ini</span>
            <span class="info-box-number"><?= $today_trx ?> Transaksi</span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box shadow-sm">
          <span class="info-box-icon bg-success"><i class="fas fa-cash-register"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Omset Hari Ini</span>
            <span class="info-box-number"><?= rupiah($today_revenue) ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box shadow-sm">
          <span class="info-box-icon bg-info"><i class="fas fa-chart-line"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Omset Bulan Ini</span>
            <span class="info-box-number"><?= rupiah($month_revenue) ?></span>
          </div>
        </div>
      </div>

      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box shadow-sm bg-gradient-light">
          <span class="info-box-icon bg-warning"><i class="fas fa-bolt"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Akses Cepat</span>
            <a href="<?= base_url('transactions/sales') ?>" class="btn btn-sm btn-primary mt-1">
              <i class="fas fa-shopping-cart mr-1"></i> Buka Kasir
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 3: Grafik Penjualan & Peringatan Stok Menipis -->
    <div class="row">
      <div class="col-lg-8">
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-area mr-1"></i> Grafik Penjualan 7 Hari Terakhir</h3>
          </div>
          <div class="card-body">
            <div class="chart">
              <canvas id="salesChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-warning card-outline">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Peringatan Stok Menipis (&le; 10)</h3>
            <div class="card-tools">
              <a href="<?= base_url('trancactions/stocks/in/add') ?>" class="btn btn-tool text-primary" title="Tambah Stok">
                <i class="fas fa-plus"></i> Restock
              </a>
            </div>
          </div>
          <div class="card-body p-0 table-responsive">
            <table class="table table-sm table-striped">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th class="text-center">Sisa Stok</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($low_stock_items)): ?>
                  <?php foreach ($low_stock_items as $item): ?>
                    <tr>
                      <td>
                        <strong><?= esc($item['name']) ?></strong><br>
                        <small class="text-muted"><?= esc($item['barcode']) ?></small>
                      </td>
                      <td class="text-center align-middle">
                        <span class="badge badge-<?= ($item['stock'] <= 3) ? 'danger' : 'warning' ?>">
                          <?= esc($item['stock']) ?> <?= esc($item['unit_name'] ?? '') ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="2" class="text-center text-muted py-3">Semua stok barang aman</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 4: Transaksi Terbaru & Produk Terlaris -->
    <div class="row">
      <div class="col-lg-7">
        <div class="card">
          <div class="card-header border-transparent">
            <h3 class="card-title"><i class="fas fa-history mr-1"></i> Transaksi Penjualan Terbaru</h3>
            <div class="card-tools">
              <a href="<?= base_url('reports/sales') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
          </div>
          <div class="card-body p-0 table-responsive">
            <table class="table table-sm table-striped m-0">
              <thead>
                <tr>
                  <th>Invoice</th>
                  <th>Tanggal</th>
                  <th>Customer</th>
                  <th>Total</th>
                  <th>Kasir</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($recent_sales)): ?>
                  <?php foreach ($recent_sales as $sale): ?>
                    <tr>
                      <td><strong><?= esc($sale['invoice']) ?></strong></td>
                      <td><?= date('d/m/Y', strtotime($sale['date'])) ?></td>
                      <td><?= esc($sale['customer_name'] ?? 'Umum') ?></td>
                      <td class="text-success font-weight-bold"><?= rupiah($sale['final_price']) ?></td>
                      <td><?= esc($sale['user_name'] ?? 'Kasir') ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi penjualan</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card">
          <div class="card-header border-transparent">
            <h3 class="card-title"><i class="fas fa-trophy text-warning mr-1"></i> Produk Terlaris</h3>
          </div>
          <div class="card-body p-0 table-responsive">
            <table class="table table-sm table-striped m-0">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th class="text-center">Terjual</th>
                  <th class="text-right">Total Omset</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($top_items)): ?>
                  <?php foreach ($top_items as $top): ?>
                    <tr>
                      <td><?= esc($top['item_name']) ?></td>
                      <td class="text-center"><span class="badge badge-info"><?= esc($top['total_qty']) ?></span></td>
                      <td class="text-right font-weight-bold"><?= rupiah($top['total_sales']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="3" class="text-center text-muted py-3">Belum ada data penjualan produk</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ChartJS -->
<script src="<?= base_url('assets/plugins/chart.js/Chart.min.js') ?>"></script>
<script>
  $(function () {
    var ctx = document.getElementById('salesChart').getContext('2d');
    var labels = <?= $chart_labels ?>;
    var data = <?= $chart_data ?>;

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Omset Harian (Rp)',
          data: data,
          backgroundColor: 'rgba(0, 123, 255, 0.15)',
          borderColor: 'rgba(0, 123, 255, 1)',
          borderWidth: 2,
          pointRadius: 4,
          pointBackgroundColor: 'rgba(0, 123, 255, 1)',
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        maintainAspectRatio: false,
        responsive: true,
        scales: {
          yAxes: [{
            ticks: {
              beginAtZero: true,
              callback: function(value) {
                return 'Rp ' + Number(value).toLocaleString('id-ID');
              }
            }
          }]
        },
        tooltips: {
          callbacks: {
            label: function(tooltipItem) {
              return 'Omset: Rp ' + Number(tooltipItem.yLabel).toLocaleString('id-ID');
            }
          }
        }
      }
    });
  });
</script>
