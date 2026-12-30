<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Merquee extends Component
{
    public array $bannerItems = [];

    public function __construct()
    {
        $emojis = [
            'Доставка цветов в Курске' => '💐',
            'Работаем 24/7' => '⏰',
            'Фото букета до отправки' => '📸',
            'Гарантия в течение 48 часов' => '🛡️',
            'Бесплатная доставка' => '🚚',
            'Доставка ко времени' => '⏱️',
            'Мы работаем с 1993 года' => '🌸',
            'Открытка, аквабокс и упаковка' => '🎁',
            'Система лояльности' => '✨',
        ];

        $titles = array_unique(array_column((new MainBannerSlider())->slides, 'title'));

        foreach ($titles as $title) {
            $this->bannerItems[] = [
                'title' => $title,
                'emoji' => $emojis[$title] ?? '💐',
            ];
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.merquee');
    }
}
