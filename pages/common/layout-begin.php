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

    <link href="../../css/solid.css" rel="stylesheet">
    <link href="../../css/fontawesome.min.css" rel="stylesheet">

    <?php if (isset($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>" defer></script>
        <?php endforeach ?>
    <?php endif ?>
</head>

<body class="background leading" style="--leading: 1.5">
    <header class="ml pl sm:ml bg" style="--ml: 65; --pl: 3; --sm-ml: 10; --bg: white">

        <div class="flex h items-center" style="--h: 17.5">
            <button class="border-none w bg" style="--w: 15; --bg: transparent">
                <svg class="w color" style="--w: 6;--color: #6c757d" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 18V20H6V18H18ZM21 11V13H3V11H21ZM18 4V6H6V4H18Z"></path>
                </svg>
            </button>
            <div class="relative">
                <span class="ri-search-line absolute text-xl left leading-9.5 text-[#6c757d]"
                    style="--left: 2.5"></span>
                <input
                    type="search"
                    class="color bg h pl"
                    style="--bg: #f0f3f8; --h: 9.5; --pl: 10; --color: #6c757d"
                    placeholder="Search..." />
                <button class="bg color py px rounded-[0.15rem]"
                    style="--bg: #727cf5; --py: 2; --px: 4; --color: white">
                    Search
                </button>
            </div>
        </div>
    </header>
    <?php require 'menu.php' ?>
    <div class="ml" style="--ml: 65">
        <div class="my px text" style="--my: 7; --px: 6; --font-size: 0.9rem; --color: #4c4c5c">
            <div class="float-right">
                <ol class="flex">
                    <?php foreach ($breadcrumbs as $k => $item): ?>

                        <li class="breadcrumb-item">
                            <span class="pr pl" style="--pl: 2; <?php if (count($breadcrumbs) > $k + 1): ?>--pr: 2;<?php endif ?> "><?php echo htmlspecialchars($item) ?></span>
                        </li>

                        <?php if (count($breadcrumbs) > $k + 1): ?>
                            <svg style="width: 1em;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#1f1f1f">
                                <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z" />
                            </svg>
                        <?php endif ?>

                    <?php endforeach ?>
                </ol>
            </div>
            <h4 class="font-size font-bold text-inherit" style="--font-size: 18px"><?php echo htmlspecialchars($layout_title) ?></h4>
        </div>
        <main class="my px font-size text" style="--my: 7; --px: 6; --font-size: 0.9; --color: #4c4c5c">