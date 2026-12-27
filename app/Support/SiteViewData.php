<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Celebration;
use App\Models\Option;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SiteViewData
{
    private const CACHE_TTL = 3600;

    private const OPTIONS_KEY = 'site_view.options';

    private const MAIN_CATEGORIES_KEY = 'site_view.main_categories';

    private const CELEBRATIONS_KEY = 'site_view.celebrations';

    private ?array $optionsData = null;

    private ?Collection $mainCategoriesData = null;

    private ?Collection $celebrationsData = null;

    /**
     * Пары «название => значение» для настроек сайта в шаблонах.
     */
    public function options(): array
    {
        if ($this->optionsData === null) {
            $this->optionsData = Cache::remember(self::OPTIONS_KEY, self::CACHE_TTL, fn () => Option::query()->pluck('value', 'name')->all()
            );
        }

        return $this->optionsData;
    }

    /**
     * Категории главного меню с текущим фильтром и порядком.
     */
    public function mainCategories(): Collection
    {
        if ($this->mainCategoriesData === null) {
            $this->mainCategoriesData = Cache::remember(self::MAIN_CATEGORIES_KEY, self::CACHE_TTL, fn () => Category::query()->where('in_main', true)->orderBy('order')->get()
            );
        }

        return $this->mainCategoriesData;
    }

    public function celebrations(): Collection
    {
        if ($this->celebrationsData === null) {
            $this->celebrationsData = Cache::remember(self::CELEBRATIONS_KEY, self::CACHE_TTL, fn () => Celebration::query()->get()
            );
        }

        return $this->celebrationsData;
    }

    /**
     * Сбросить кэш данных, общих для публичных Blade-шаблонов.
     */
    public static function flush(): void
    {
        Cache::forget(self::OPTIONS_KEY);
        Cache::forget(self::MAIN_CATEGORIES_KEY);
        Cache::forget(self::CELEBRATIONS_KEY);
    }
}
