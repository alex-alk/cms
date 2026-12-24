<?php

const menu = [
    [
        'label' => 'Navigation',
    ],
    [
        'label' => 'Dashboard',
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
        'label' => 'Apps',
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
    class="h-full flex flex-col fixed w top text bg shadow" style="--top:0; --bg: white; --w: 65; --color: #6c757d; --shadow: 0px 0px 35px 0px rgba(154, 161, 171, 0.15)">
    <a href="/" class="items-center block">
        <span class="block text-center" style="line-height:70px"><img src="/img/logo-hyper.png" class="h align-middle" style="--h: 5" /></span>
    </a>
    <ul class="h-auto overflow-auto scrollbar flex-1 list-none ps" style="--ps: 0">
        <?php foreach (menu as $top): ?>

            <?php if (!isset($top['items'])): ?>
                <li class="font-bold tracking-wider uppercase px py p text" style="--px: 6.25; --py: 2.5; --pb: 2; --font-size: 11.1px"><?= $top['label'] ?></li>
            <?php else: ?>
                <li class="text" style="--font-size: 0.9375rem">
                    <a
                        class="p pb block items-center cursor-pointer relative text font-medium"
                        style="--p: 2.5; --pb:2.5; --color:#727cf5"
                        @click="item.open = !item.open"
                        onclick="c(this)"
                        <?php if (isset($top['href'])): ?><?= 'href="' . $top['href'] . '"' ?><?php endif ?>>

                        <i class="<?= $top['icon'] ?> w inline-block align-middle text-center text leading" style="--w:11.25; --font-size:1.2rem; --leading:1.2rem"></i>

                        <span class="align-middle"><?= $top['label'] ?></span>
                        <?php if (isset($top['items'])): ?>
                            <span class="fa-solid fa-angle-right"></span>
                        <?php endif ?>
                    </a>

                    <!-------------- Subitems ---------->
                    <div class="grid grid-rows transition-all duration" style="--grid-rows:0fr; --duration:300">
                        <ul class="pl mt overflow-hidden" style="--pl:11.25;--mt:-1.25">
                        <?php foreach ($top['items'] ??[] as $item): ?>
                            <li class="text" style="--font-size: 0.9375rem">
                                <a
                                    class="pt pb pl pr block items-center cursor-pointer relative text"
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




                <?php foreach ([] as $item): ?>
                    <li class="text" style="--font-size: 0.9375rem">
                        <a
                            class="p pb flex items-center cursor-pointer relative"
                            style="--p: 2.5; --pb:2.5;"
                            @click="item.open = !item.open"
                            onclick="c(this)"
                            <?php if (isset($item['href'])): ?><?= 'href="' . $item['href'] . '"' ?><?php endif ?>>

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w mr ml" style="--w: 5; --mr: 3; --ml: 3">
                                <path d="M6.23509 6.45329C4.85101 7.89148 4 9.84636 4 12C4 16.4183 7.58172 20 12 20C13.0808 20 14.1116 19.7857 15.0521 19.3972C15.1671 18.6467 14.9148 17.9266 14.8116 17.6746C14.582 17.115 13.8241 16.1582 12.5589 14.8308C12.2212 14.4758 12.2429 14.2035 12.3636 13.3943L12.3775 13.3029C12.4595 12.7486 12.5971 12.4209 14.4622 12.1248C15.4097 11.9746 15.6589 12.3533 16.0043 12.8777C16.0425 12.9358 16.0807 12.9928 16.1198 13.0499C16.4479 13.5297 16.691 13.6394 17.0582 13.8064C17.2227 13.881 17.428 13.9751 17.7031 14.1314C18.3551 14.504 18.3551 14.9247 18.3551 15.8472V15.9518C18.3551 16.3434 18.3168 16.6872 18.2566 16.9859C19.3478 15.6185 20 13.8854 20 12C20 8.70089 18.003 5.8682 15.1519 4.64482C14.5987 5.01813 13.8398 5.54726 13.575 5.91C13.4396 6.09538 13.2482 7.04166 12.6257 7.11976C12.4626 7.14023 12.2438 7.12589 12.012 7.11097C11.3905 7.07058 10.5402 7.01606 10.268 7.75495C10.0952 8.2232 10.0648 9.49445 10.6239 10.1543C10.7134 10.2597 10.7307 10.4547 10.6699 10.6735C10.59 10.9608 10.4286 11.1356 10.3783 11.1717C10.2819 11.1163 10.0896 10.8931 9.95938 10.7412C9.64554 10.3765 9.25405 9.92233 8.74797 9.78176C8.56395 9.73083 8.36166 9.68867 8.16548 9.64736C7.6164 9.53227 6.99443 9.40134 6.84992 9.09302C6.74442 8.8672 6.74488 8.55621 6.74529 8.22764C6.74529 7.8112 6.74529 7.34029 6.54129 6.88256C6.46246 6.70541 6.35689 6.56446 6.23509 6.45329ZM12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22Z"></path>
                            </svg>

                            <span><?= $item['label'] ?></span>
                            <?php if (isset($item['items'])): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="right absolute inline-block w" style="--w: 4; --right: 3.75">
                                    <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z" />
                                </svg>
                            <?php endif ?>
                        </a>

                        <!-------------- Subitems ---------->

                    </li>
                <?php endforeach ?>




            <?php endif ?>
        <?php endforeach ?>
    </ul>
</aside>

<script>
    const mainLinks = document.getElementsByClassName('$main-link');

    function c(el) {
        const div = el.nextElementSibling;
        const isOpen = div.style.getPropertyValue('--grid-rows') === '1fr';

        div.style.setProperty('--grid-rows', isOpen ? '0fr' : '1fr');
    }
</script>
