<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="../../css/main.css" rel="stylesheet">
    <link href="../../css/unicons.css" rel="stylesheet">
    <link href="../../css/components.css" rel="stylesheet">
    <link href="../../css/spacing.css" rel="stylesheet">
    <link href="../../css/backgrounds.css" rel="stylesheet">
    <link href="../../css/typography.css" rel="stylesheet">
    <link href="../../css/interactivity.css" rel="stylesheet">
    <link href="../../css/flexbox&grid.css" rel="stylesheet">
    <link href="../../css/sizing.css" rel="stylesheet">
    <link href="../../css/borders.css" rel="stylesheet">
    <link href="../../css/layout.css" rel="stylesheet">
    <link href="../../css/effects.css" rel="stylesheet">
    <link href="../../css/utilities.css" rel="stylesheet">
    <link href="../../css/transforms.css" rel="stylesheet">
    <link href="../../css/transitions_and_animations.css" rel="stylesheet">
    <link href="../../css/base.css" rel="stylesheet">
    <link href="/css/admin-profile.css?v=<?= filemtime(__DIR__ . '/../../public/css/admin-profile.css') ?>" rel="stylesheet">

    <link href="../../css/solid.css" rel="stylesheet">
    <link href="../../css/fontawesome.min.css" rel="stylesheet">

    <?php foreach ($styles ?? [] as $style): ?>
        <link href="<?= htmlspecialchars($style, ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
    <?php endforeach; ?>

    <?php if (isset($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>" defer></script>
        <?php endforeach ?>
    <?php endif ?>
</head>

<body class="background leading" style="--leading: 1.5">
    <header class="ml pl sm:ml bg" style="--ml: 65; --pl: 3; --sm-ml: 10; --bg: white">

        <div class="admin-topbar-row flex h items-center" style="--h: 17.5">
            <button class="border-none w bg" style="--w: 15; --bg: transparent">
                <svg class="w color" style="--w: 6;--color: #6c757d" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 18V20H6V18H18ZM21 11V13H3V11H21ZM18 4V6H6V4H18Z"></path>
                </svg>
            </button>
            <?php require __DIR__ . '/user-profile.php'; ?>
        </div>
    </header>
    <?php require 'menu.php' ?>
    <div class="ml" style="--ml: 65">
        <div class="px text flex justify-between" style="--px: 6; --font-size: 0.9rem">
            <h4 class="font-size font-bold" style="--font-size: 18px; line-height:75px"><?php echo htmlspecialchars($layout_title) ?></h4>
            <div>
                <ol class="flex" style="line-height: 75px;">
                    <?php foreach ($breadcrumbs as $k => $item): ?>

                        <li class="breadcrumb-item">
                            <span class="pr pl" style="--pl: 2; <?php if (count($breadcrumbs) > $k + 1): ?>--pr: 2;<?php endif ?> "><?php echo htmlspecialchars($item) ?></span>
                            <?php if (count($breadcrumbs) > $k + 1): ?>
                                <i class="fa-solid fa-angle-right text-xxs"></i>
                            <?php endif ?>
                        </li>
                    <?php endforeach ?>
                </ol>
            </div>
        </div>
        <main class="px font-size text" style="--px: 6; --font-size: 0.9; --color: #4c4c5c">
