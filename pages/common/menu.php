<?php

const menu = [
    [
        'label' => 'Navigation',
    ],
    [
        'label' => 'Dashboards',
        'icon' => 'uil-home-alt',
        'items' => [
            [
                'label' => 'Countries',
                'href' => '/master-countries'
            ],
            [
                'label' => 'Ecommerce',
                'href' => '/provider-countries'
            ]
        ]
    ],
    [
        'label' => 'Apps'
    ],
    [
        'label' => 'Calendar',
        'icon' => 'uil-home-alt',
        'items' => [
            [
                'label' => 'Countries',
                'href' => '/provider-countries'
            ]
        ]
    ],
    [
        'label' => 'Chat',
        'icon' => 'uil-home-alt',
        'items' => [
            [
                'label' => 'Start import',
                'href' => '/import-geography'
            ],
            [
                'label' => 'History',
                'href' => '/import-history'
            ]
        ]
    ],
    [
        'label' => 'Products',
    ],
    [
        'label' => 'Offers',
        'icon' => 'uil-home-alt',
        'items' => [
            [
                'label' => 'Căutare oferte',
                'href' => '/offer-search'
            ],
            [
                'label' => 'Import plecări',
                'href' => '/import-departures'
            ]
        ]
    ],
    [
        'label' => 'Hotels',
        'icon' => 'uil-home-alt',
        'items' => [
            [
                'label' => 'Import',
                'href' => '/import-hotels'
            ]
        ]
    ]  
    
];

// const menu = [
//     [
//         'label' => 'Geography',
//     ],
//     [
//         'label' => 'Master',
//         'icon' => 'uil-home-alt',
//         'items' => [
//             [
//                 'label' => 'Countries',
//                 'href' => '/master-countries'
//             ],
//             [
//                 'label' => 'Ecommerce',
//                 'href' => '/provider-countries'
//             ]
//         ]
//     ],
//     [
//         'label' => 'Provider',
//         'icon' => 'uil-home-alt',
//         'items' => [
//             [
//                 'label' => 'Countries',
//                 'href' => '/provider-countries'
//             ]
//         ]
//     ],
//     [
//         'label' => 'Import',
//         'icon' => 'uil-home-alt',
//         'items' => [
//             [
//                 'label' => 'Start import',
//                 'href' => '/import-geography'
//             ],
//             [
//                 'label' => 'History',
//                 'href' => '/import-history'
//             ]
//         ]
//     ],
//     [
//         'label' => 'Products',
//     ],
//     [
//         'label' => 'Offers',
//         'icon' => 'uil-home-alt',
//         'items' => [
//             [
//                 'label' => 'Căutare oferte',
//                 'href' => '/offer-search'
//             ],
//             [
//                 'label' => 'Import plecări',
//                 'href' => '/import-departures'
//             ]
//         ]
//     ],
//     [
//         'label' => 'Hotels',
//         'icon' => 'uil-home-alt',
//         'items' => [
//             [
//                 'label' => 'Import',
//                 'href' => '/import-hotels'
//             ]
//         ]
//     ]  
    
// ];
?>

<aside
    class="h-full flex flex-col fixed w top-0 text bg shadow" style="--bg: white; --w: 65; --color: #6c757d; --shadow: 0px 0px 35px 0px rgba(154, 161, 171, 0.15)">
    <a href="/" class="items-center block  sticky top-0">
        <span class="block text-center" style="line-height:70px"><img src="/img/logo-hyper.png" class="h align-middle" style="--h: 5" /></span>
    </a>
    <ul class="sidebar-menu h-auto overflow-auto scrollbar flex-1 list-none ps" style="--ps: 0">
        <?php
        $route = trim(is_string($_GET['route'] ?? null) ? $_GET['route'] : '', '/');
        $activeMenuIndex = null;
        if ($route !== '') {
            foreach (menu as $index => $group) {
                foreach ($group['items'] ?? [] as $child) {
                    $href = trim((string) parse_url($child['href'] ?? '', PHP_URL_PATH), '/');
                    if ($href === $route) {
                        $activeMenuIndex = $index;
                        break 2;
                    }
                }
            }
        }
        ?>
        <?php foreach (menu as $menuIndex => $top): ?>
            <?php $isOpen = $menuIndex === $activeMenuIndex; ?>

            <?php if (!isset($top['items'])): ?>
                <li class="font-bold tracking-wider uppercase px py p text" style="--px: 6.25; --py: 2.5; --pb: 2; --font-size: 11.1px"><?= $top['label'] ?></li>
            <?php else: ?>
                <li class="text" style="--font-size: 0.9375rem">
                    <a
                        class="p pb block items-center cursor-pointer relative text <?= $isOpen ? 'menu-active' : '' ?>"
                        style="--p: 2.5; --pb:2.5"
                        @click="item.open = !item.open"
                        onclick="c(this)"
                        <?php if (isset($top['href'])): ?><?= 'href="' . $top['href'] . '"' ?><?php endif ?>>

                        <i class="<?= $top['icon'] ?> w inline-block align-middle text-center text leading" style="--w:11.25; --font-size:1.2rem; --leading:1.2rem"></i>

                        <span class="align-middle"><?= $top['label'] ?></span>
                        <?php if (isset($top['items'])): ?>
                            <span class="fa-solid fa-angle-right text absolute leading top-1/2 -translate-1/2 <?= $isOpen ? 'rotated' : '' ?>" style="--font-size:0.65rem; --leading:1.2rem; right:15px"></span>
                        <?php endif ?>
                    </a>

                    <!-------------- Subitems ---------->
                    <div class="grid grid-rows transition-all duration" style="--grid-rows:<?= $isOpen ? '1fr' : '0fr' ?>; --duration:300">
                        <ul class="pl mt overflow-hidden" style="--pl:11.25;--mt:-1.25">
                        <?php foreach ($top['items'] ??[] as $item): ?>
                            <?php
                            $itemHref = trim((string) parse_url($item['href'] ?? '', PHP_URL_PATH), '/');
                            $itemIsActive = $isOpen && $route !== '' && $itemHref === $route;
                            ?>
                            <li class="text" style="--font-size: 0.9375rem">
                                <a
                                    class="pt pb pl pr block items-center cursor-pointer relative text <?= $itemIsActive ? 'menu-active' : '' ?>"
                                    <?= $itemIsActive ? 'aria-current="page"' : '' ?>
                                    style="--pt:1.5; --pb:1.5; --pl:3.75; --pr:3.75; --font-size:14.25px"
                                    @click="item.open = !item.open"
                                    onclick="c(this)"
                                    <?php if (isset($item['href'])): ?><?= 'href="' . $item['href'] . '"' ?><?php endif ?>
                                ><?= $item['label'] ?>
                                    <?php if (isset($item['items'])): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="right absolute inline-block w" style="--w: 4; --right: 3.75">
                                            <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z" />
                                        </svg>
                                    <?php endif ?></a>

                                <!-------------- Subitems ---------->

                            </li>
                        <?php endforeach ?>
                        </ul>
                    </div>
                </li>
            <?php endif ?>
        <?php endforeach ?>
    </ul>
</aside>

<style>
    .sidebar-menu a {
        transition: color 0.3s ease;
    }

    .sidebar-menu a:hover {
        color: #727cf5 !important;
    }

    .menu-active {
        color: #727cf5 !important;
    }

    .fa-angle-right {
        transition: rotate 0.2s;
    }

    .fa-angle-right.rotated {
        rotate: 90deg;
    }

</style>

<script>
    const mainLinks = document.getElementsByClassName('$main-link');

    function c(el) {
        const div = el.nextElementSibling;
        if (!div) return;
        const isOpen = div.style.getPropertyValue('--grid-rows') === '1fr';

        div.style.setProperty('--grid-rows', isOpen ? '0fr' : '1fr');
        el.querySelector('.fa-angle-right')?.classList.toggle('rotated', !isOpen);
    }
</script>
