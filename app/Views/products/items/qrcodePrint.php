<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR-Code Product <?= esc($item['name']); ?></title>
</head>

<body>
    <div style="max-width: 6cm; text-align: center;">
        <img src="<?= generate_qrcode_svg($item['barcode'], 150); ?>" alt="QR Code" style="width: 2.2cm; display: block; margin: 0 auto;">
        <div style="font-size: 0.6em;"><?= esc($item['barcode']); ?></div>
        <div style="font-size: 0.6em;"><?= esc($item['name']); ?> - Rp.<?= esc($item['price']); ?></div>
    </div>
</body>

</html>
