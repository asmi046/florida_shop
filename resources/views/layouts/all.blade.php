<!DOCTYPE html>
<html lang="ru" data-theme="{{ config('theme.active', 'terracotta') }}">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Florida</title>
    <meta name="description" content="@yield('description')">

    @php
        $canonical = url()->current();
        if (request()->has('page') && (int) request('page') > 1) {
            $canonical .= '?page=' . request('page');
        }
    @endphp
    <link rel="canonical" href="{{ $canonical }}" />

    <meta property="og:locale" content="ru_RU" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="@yield('title') | Florida" />
    <meta property="og:description" content="@yield('description')" />
    <meta property="og:url" content="{{ route('home') }}" />
    <meta property="og:site_name" content="Магазин цветов Florida 46" />
    <meta property="og:image" content="@yield('img', asset('img/og-img.jpg'))" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta name="twitter:card" content="summary_large_image" />


    <meta name="format-detection" content="telephone=no">
    <link rel="icon" type="image/png" href="{{ asset('/img/favicons/icon256.png') }}" sizes="256x256">
    <link rel="icon" type="image/png" href="{{ asset('/img/favicons/icon128.png') }}" sizes="128x128">
    <link rel="icon" type="image/png" href="{{ asset('/img/favicons/icon64.png') }}" sizes="64x64">
    <link rel="icon" type="image/png" href="{{ asset('/img/favicons/icon32.png') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('/img/favicons/icon16.png') }}" sizes="16x16">
    <link rel="icon" type="image/svg" href="{{ asset('/img/favicons/logo-mini.svg') }}" sizes="any">

    <meta name="_token" content="{{ csrf_token() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('js/lib/swiper/swiper-bundle.min.css') }}" />


    <script src="//api-maps.yandex.ru/2.1/?lang=ru_RU&coordorder=longlat" type="text/javascript" defer></script>

    <meta name="yandex-verification" content="8e9f290ab57d976f" />
    <meta name="p:domain_verify" content="fa51b2fab9899a9063626b4d9ad124db" />

    {{-- <script src="//cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8"></script> --}}

    <script>
        window.asset = "{{ asset('') }}";
        window.storage = "{{ asset('storage') }}";
    </script>

    @vite(['public/fonts/icons/style.css', 'public/css/main.scss', 'resources/js/app.js', 'public/js/sliders.js', 'public/js/filter.js', 'public/js/map.js', 'public/js/catalog_menu.js', 'public/js/snow.js'])
    @stack('styles')

    @jsonld(jsonld_raw(
    '{
    "@context": "https://schema.org",
    "@type": "Florist",
    "name": "Магазин цветов «Florida»",
    "image": "https://florida46.ru/img/favicons/icon256.png",
    "url": "https://florida46.ru",
    "telephone": "+7 (920) 710 25 55",
    "address": {
    "@type": "PostalAddress",
    "postalCode": "305004",
    "streetAddress": "пр. Победы, 14",
    "addressLocality": "Курск",
    "addressCountry": "RU"
    },
    "openingHours": "24/7",
    "priceRange": "₽₽",
    "sameAs": [
    "https://t.me/florida_kursk",
    "https://vk.com/florida46kursk"
    ]
    }'
    ))

    @isset($product)
        <x-schema-org.product-offer :product="$product"></x-schema-org.product-offer>
    @endisset



</head>

<body>

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        window.dataLayer = window.dataLayer || [];
        (function(m, e, t, r, i, k, a) {
            m[i] = m[i] || function() {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(
                k, a)
        })(window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js', 'ym');

        ym(94073132, 'init', {
            webvisor: true,
            clickmap: true,
            ecommerce: "dataLayerEc",
            referrer: document.referrer,
            url: location.href,
            accurateTrackBounce: true,
            trackLinks: true
        });
        window.dataLayerEc = window.dataLayerEc || [];
    </script>
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/94073132" style="position:absolute; left:-9999px;" alt="" />
        </div>
    </noscript>
    <!-- /Yandex.Metrika counter -->





    @include('allicon')
    <x-catalog-menu></x-catalog-menu>
    <x-mobile-bottom-menu></x-mobile-bottom-menu>



    <div class="wrapper" id="global_app">

        <modal-window rout="/send_consult" redirect="/thencs" hesh="floristConsult" title="Помощь флориста"
            subtitle="Мы свяжемся с Вами в течении 15 минут" showarea="false"></modal-window>
        <modal-window rout="/send_review" redirect="/thencs" hesh="showModalRewiew" title="Оставить отзыв"
            subtitle="Нам важно Ваше мнение! Ваш отзыв поможет нам стать лучьше!" showarea="true"></modal-window>
        <modal-window rout="/send_consult" redirect="/thencs" hesh="showModalNal" title="Уточнить наличие"
            subtitle="Укажите ваше имя и телефон. В течение нескольких минут с вами свяжется наш флорист для уточнения наличия"
            showarea="false"></modal-window>
        <one-click-buy-window></one-click-buy-window>
        <cart-drawer></cart-drawer>



        @yield('content')

        <section>
            <div class="_wrapper text_styles">
                <div class="delivery_comment">
                    <div class="icon">
                        <svg class="sprite_icon">
                            <use xlink:href="#free_delivery_gr"></use>
                        </svg>
                    </div>
                    <div class="text">
                        <p class="free">Бесплатная доставка распространяется на: проспект Победы, Дериглазова, ул.
                            Карла-Маркса</p>
                        <p class="pay">Доставка в другие районы: 150-250 р.</p>
                        <p class="pay">Доставка ко времени: 500 р.</p>
                    </div>
                </div>

                <br>
                <br>
                <h2>Доставка букетов в другие районы Курска</h2>
                <table class="delivery_table">
                    <thead>
                        <tr>
                            <th>Район</th>
                            <th>Стоимость доставки</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Центр + проспект Победы, Дериглазова, ул. Карла-Маркса</td>
                            <td>бесплатно</td>
                        </tr>
                        <tr>
                            <td>Сеймский район (Парковая, Магистральный, Волокно)</td>
                            <td>350 р.</td>
                        </tr>
                        <tr>
                            <td>Северозападный район</td>
                            <td>250 р.</td>
                        </tr>
                        <tr>
                            <td>п. Искра</td>
                            <td>250 р.</td>
                        </tr>
                        <tr>
                            <td>п. Татаренково</td>
                            <td>250 р.</td>
                        </tr>
                        <tr>
                            <td>п. Косиновский</td>
                            <td>250 р.</td>
                        </tr>
                        <tr>
                            <td>КЗТЗ</td>
                            <td>300 р.</td>
                        </tr>
                        <tr>
                            <td>Железнодорожный район</td>
                            <td>300 р.</td>
                        </tr>
                        <tr>
                            <td>Жукова, Халино, Щетинка</td>
                            <td>600 р.</td>
                        </tr>
                        <tr>
                            <td>Духовец, Кислино, Зорино, Лебяжье, Кукуевка, Гремячка</td>
                            <td>600 р.</td>
                        </tr>
                </table>
            </div>
        </section>

        <x-footer-map></x-footer-map>
        <x-footer></x-footer>

        <cookies-warning privacy-policy-link="/policy" cookies-info-link="/cookie"
            privacy-policy-accept-link="/policy_accept"></cookies-warning>
    </div>

    <x-social-widget></x-social-widget>


    <script src="{{ asset('js/lib/swiper/swiper-bundle.min.js') }}"></script>

    @if(config('theme.switcher'))
        <div class="theme-switcher" id="themeSwitcher">
            <div class="theme-switcher__title">
                <span>Цветовая схема</span>
                <button type="button" class="theme-switcher__close" id="themeSwitcherClose" aria-label="Свернуть">&times;</button>
            </div>
            <div class="theme-switcher__list">
                <button type="button" class="theme-switcher__btn" data-set-theme="terracotta">
                    <span class="theme-switcher__dot" style="background:#b85a40"></span> Терракота и шалфей
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="classic">
                    <span class="theme-switcher__dot" style="background:#3171a5"></span> Старая (сине-зелёная)
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="sage">
                    <span class="theme-switcher__dot" style="background:#4f6f5a"></span> Шалфей и карамель
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="cocoa">
                    <span class="theme-switcher__dot" style="background:#7a4b3a"></span> Какао и пудра
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="dusty-rose">
                    <span class="theme-switcher__dot" style="background:#a53d63"></span> Пыльная роза (как Ростов)
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="orchid">
                    <span class="theme-switcher__dot" style="background:#7f0fd6"></span> Орхидея (как Vanda)
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="coral">
                    <span class="theme-switcher__dot" style="background:#f82952"></span> Коралл и золото (Майя)
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="raspberry">
                    <span class="theme-switcher__dot" style="background:#d43084"></span> Малина (как Лепесток)
                </button>
                <button type="button" class="theme-switcher__btn" data-set-theme="wine">
                    <span class="theme-switcher__dot" style="background:#8c2d4b"></span> Винная роза
                </button>
            </div>
        </div>
        <button type="button" class="theme-switcher__toggle" id="themeSwitcherToggle">Тема сайта</button>
        <script>
            (function () {
                var root = document.documentElement;
                var box = document.getElementById('themeSwitcher');
                var toggleBtn = document.getElementById('themeSwitcherToggle');
                var buttons = box.querySelectorAll('[data-set-theme]');

                function syncActive(name) {
                    buttons.forEach(function (b) {
                        b.classList.toggle('theme-switcher__btn--active', b.getAttribute('data-set-theme') === name);
                    });
                }

                var saved = null;
                try { saved = localStorage.getItem('preview_theme'); } catch (e) {}
                if (saved) root.setAttribute('data-theme', saved);
                syncActive(root.getAttribute('data-theme'));

                buttons.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var name = b.getAttribute('data-set-theme');
                        root.setAttribute('data-theme', name);
                        try { localStorage.setItem('preview_theme', name); } catch (e) {}
                        syncActive(name);
                    });
                });

                document.getElementById('themeSwitcherClose').addEventListener('click', function () {
                    box.classList.add('theme-switcher--hidden');
                    toggleBtn.classList.add('theme-switcher__toggle--visible');
                });
                toggleBtn.addEventListener('click', function () {
                    box.classList.remove('theme-switcher--hidden');
                    toggleBtn.classList.remove('theme-switcher__toggle--visible');
                });
            })();
        </script>
    @endif
</body>


</html>
