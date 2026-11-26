<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Product <?= esc($item['name']); ?></title>
</head>

<body>
    <div style="min-width: 2cm; max-width: 3cm; text-align: center;">
        <img src="<?= generate_barcode_svg($item['barcode']); ?>" alt="Barcode" style="width: 2.3cm; height: 1.3cm; display: block; margin: 0 auto;">
        <div style="font-size: 0.6em;"><?= esc($item['barcode']); ?></div>
        <div style="font-size: 0.6em;"><?= esc($item['name']); ?> - Rp.<?= esc($item['price']); ?></div>
    </div>
</body>

</html>
