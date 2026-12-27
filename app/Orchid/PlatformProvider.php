<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;

class PlatformProvider extends OrchidServiceProvider
{
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * @return Menu[]
     */
    public function registerMainMenu(): array
    {
        return [

            Menu::make('Отзывы о магазине')
                ->icon('like')
                ->route('platform.revews')
                ->title('Контент сайта'),

            Menu::make('Категории товара')
                ->icon('list')
                ->route('platform.category'),

            Menu::make('Праздники')
                ->icon('star')
                ->route('platform.celebration'),

            Menu::make('Товары')
                ->icon('grid')
                ->route('platform.product'),

            Menu::make('Теги')
                ->icon('grid')
                ->route('platform.product-tags.list'),

            Menu::make('Параметры товаров')
                ->icon('layers')
                ->route('platform.product-options.list'),

            Menu::make('Блог')
                ->icon('pencil')
                ->route('platform.blog'),

            Menu::make('Опции сайта')
                ->icon('settings')
                ->route('platform.options')
                ->title('Настройки сайта'),

            Menu::make(__('Users'))
                ->icon('user')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access rights')),

            Menu::make(__('Roles'))
                ->icon('lock')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles'),
        ];
    }

    /**
     * @return Menu[]
     */
    public function registerProfileMenu(): array
    {
        return [
            Menu::make('Profile')
                ->route('platform.profile')
                ->icon('user'),
        ];
    }

    /**
     * @return ItemPermission[]
     */
    public function registerPermissions(): array
    {
        return [
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
