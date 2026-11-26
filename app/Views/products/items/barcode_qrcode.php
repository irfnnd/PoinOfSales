<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Items <small class="breadcrumb-item active"> Barang</small></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Items</a></li>
                    <li class="breadcrumb-item active">Barcode-QRCode Generate</li>
                </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Barcode Generator <i class="fas fa-barcode"></i></h3>
                <div class="ml-auto">
                    <a href="<?= base_url('products/items') ?>" id="items" class="btn btn-sm btn-warning"
                        style="color: white;">
                        <i class="fas fa-undo"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body" id="printableAreaBarcode">
                <img src="<?= generate_barcode_svg($item['barcode']); ?>" alt="Barcode" style="width: 2in; height: .8in">
                <br>
                <?= esc($item['barcode']); ?><br>
                <?= esc($item['name']); ?>
                Rp.<?= esc($item['price']); ?> <br>
                <a href="<?= site_url('products/items/barcode_print/'.$item['item_id']) ?>" target="_blank" class="btn btn-sm btn-default mt-2">
                    <i class="fas fa-print"></i> Print
                </a>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">QR-Code Generator <i class="fas fa-qrcode"></i></h3>
                <div class="ml-auto">
                </div>
            </div>
            <div class="card-body" id="printableAreaQR">
                <img src="<?= generate_qrcode_svg($item['barcode'], 150); ?>" alt="QR Code" style="width: 1.7in;">
                <br>
                <?= esc($item['barcode']); ?><br>
                <?= esc($item['name'] ?? 'Nama Item'); ?>
                Rp.<?= esc($item['price'] ?? 'Harga Item'); ?> <br>
                <a href="<?= site_url('products/items/qrcode_print/'.$item['item_id']) ?>" target="_blank" class="btn btn-sm btn-default mt-2">
                    <i class="fas fa-print"></i> Print
                </a>
            </div>
        </div>
    </div>
</section>
