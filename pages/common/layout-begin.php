<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="../../css/main.css" rel="stylesheet">
    <link href="../../css/spacing.css" rel="stylesheet">
    <link href="../../css/backgrounds.css" rel="stylesheet">
    <link href="../../css/typography.css" rel="stylesheet">
    <link href="../../css/interactivity.css" rel="stylesheet">
    <link href="../../css/flexbox&grid.css" rel="stylesheet">
    <link href="../../css/sizing.css" rel="stylesheet">
    <link href="../../css/borders.css" rel="stylesheet">
    <link href="../../css/layout.css" rel="stylesheet">
    <link href="../../css/effects.css" rel="stylesheet">
    <link href="../../css/components.css" rel="stylesheet">
    <link href="../../css/utilities.css" rel="stylesheet">
    <link href="../../css/base.css" rel="stylesheet">

    <?php if (isset($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>" defer></script>
        <?php endforeach ?>
    <?php endif ?>
</head>

<body class="background">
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
        <div class="my px font-size color" style="--my: 7; --px: 6; --font-size: 0.9; --color: #4c4c5c">
            <div class="float-right">
                <ol class="flex">
                    <li v-if="bitem1" class="pr breadcrumb-item" style="--pr: 2">
                        <span>Geography</span>
                    </li>

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="16px" fill="#1f1f1f">
                        <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z" />
                    </svg>

                    <li v-if="bitem2" class="pr pl breadcrumb-item" style="--pr: 2; --pl: 2">
                        <span>Catalog</span>
                    </li>

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" width="16px" fill="#1f1f1f">
                        <path d="M504-480 320-664l56-56 240 240-240 240-56-56 184-184Z" />
                    </svg>

                    <li>
                        <span class="pl" style="--pl: 2">Countries</span>
                    </li>
                </ol>
            </div>
            <h4 class="font-size font-bold text-inherit" style="--font-size: 1.1"><?php echo htmlspecialchars($page_title) ?></h4>
        </div>
        <main class="my px font-size color" style="--my: 7; --px: 6; --font-size: 0.9; --color: #4c4c5c">