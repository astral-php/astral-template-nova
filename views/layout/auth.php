<?php

declare(strict_types=1);

$theme = $theme ?? 'green';
$mode = $mode ?? 'light';
$univers = $univers ?? 'premium';
$canvas = $canvas ?? 'pale';
$assetBase = rtrim((string) ($novaAssetBase ?? '/vendor/astral-php/astral-nova-css/dist'), '/');
$loadPremiumFont = ($premiumFont ?? true) === true && $univers === 'premium';
?>
<!doctype html>
<html
    lang="<?= htmlspecialchars((string) ($lang ?? 'fr'), ENT_QUOTES, 'UTF-8') ?>"
    data-nova-univers="<?= htmlspecialchars((string) $univers, ENT_QUOTES, 'UTF-8') ?>"
    data-nova-theme="<?= htmlspecialchars((string) $theme, ENT_QUOTES, 'UTF-8') ?>"
    data-nova-mode="<?= htmlspecialchars((string) $mode, ENT_QUOTES, 'UTF-8') ?>"
    data-nova-canvas="<?= htmlspecialchars((string) $canvas, ENT_QUOTES, 'UTF-8') ?>"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars((string) ($title ?? 'Connexion'), ENT_QUOTES, 'UTF-8') ?></title>
    <?php if ($loadPremiumFont): ?>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <?php endif ?>
    <?php if (($novaEnabled ?? true) === true): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars((string) ($novaCss ?? $assetBase . '/nova.css'), ENT_QUOTES, 'UTF-8') ?>">
    <?php endif ?>
    <?php if (!empty($head)): ?><?= $head ?><?php endif ?>
</head>
<body>
<main class="nova-page nova-auth-layout">
    <section class="nova-card">
        <div class="nova-card-header">
            <h1 class="nova-heading"><?= htmlspecialchars((string) ($brand ?? 'Astral'), ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
        <?= $content ?? '' ?>
    </section>
</main>
<?php if (!empty($novaJs)): ?>
    <script type="module" src="<?= htmlspecialchars((string) $novaJs, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endif ?>
<?php if (!empty($scripts)): ?><?= $scripts ?><?php endif ?>
</body>
</html>
