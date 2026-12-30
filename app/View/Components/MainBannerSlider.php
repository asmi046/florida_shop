<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MainBannerSlider extends Component
{
    public array $slides = [];

    public function __construct()
    {
        $images = [
            'img/slides/bn_1.webp',
            'img/slides/bn_2.webp',
            'img/slides/bn_3.webp',
            'img/slides/bn_4.webp',
            'img/slides/bn_5.webp',
            'img/slides/bn_6.webp',
        ];
        shuffle($images);

        $items = [
            [
                'title' => 'Доставка цветов в Курске',
                'subtitle' => 'Круглосуточно, с гарантией 48 часов на любой букет',
                'image' => 'img/slides/bn_0.webp',
            ],
            [
                'title' => 'Новогодние и Рождественские композиции из цветов',
                'subtitle' => 'Доставим новогоднюю композицию в любую точку города.',
                'image' => 'img/slides/bn_0.webp',
                'url' => '/catalog/novogodnie-buketi-v-kurske',
            ],
            [
                'title' => 'Работаем 24/7',
                'subtitle' => 'Салон и доставка круглосуточно. Заказ в 2 ночи на 8 утра — обычная история',
            ],
            [
                'title' => 'Фото букета до отправки',
                'subtitle' => 'Сначала вы видите фото и говорите «да» — потом он едет получателю',
            ],
            [
                'title' => 'Гарантия в течение 48 часов',
                'subtitle' => 'Не понравился букет — заменим за 48 часов, без споров',
            ],
            [
                'title' => 'Бесплатная доставка',
                'subtitle' => 'Победы, центр, Дериглазова, К. Маркса, СЗ. В другие районы — с небольшой доплатой',
            ],
            [
                'title' => 'Доставка ко времени',
                'subtitle' => '500 ₽ — не «когда-нибудь», а к 9:00 на работу',
            ],
            [
                'title' => 'Мы работаем с 1993 года',
                'subtitle' => 'За эти годы мы смогли найти надёжные плантации и поставщиков',
            ],
            [
                'title' => 'Открытка, аквабокс и упаковка',
                'subtitle' => 'Транспортировочная коробка, памятка по уходу и средство для продления жизни букета в каждом заказе — бесплатно',
            ],
            [
                'title' => 'Система лояльности',
                'subtitle' => 'С каждой покупки копятся бонусы, которыми можно оплачивать 30% заказа',
            ],
        ];

        foreach ($items as $index => $item) {
            $this->slides[] = $item + ['image' => $images[$index % count($images)]];
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.main-banner-slider');
    }
}
