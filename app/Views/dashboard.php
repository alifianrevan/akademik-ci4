<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/responsive.css') ?>">
</head>

<body>
    <div class="container container-responsive">
        <div class="page-header">
            <h1 class="page-title"><?= esc($title) ?></h1>
        </div>

        <div class="dashboard stats-grid">
            <?php foreach ($cards as $card): ?>
                <div class="card card-box">
                    <h3 class="stat-label"><?= esc($card['label']) ?></h3>
                    <p class="stat-value"><?= esc((string) $card['jumlah']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>