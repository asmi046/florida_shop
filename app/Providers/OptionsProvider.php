<?php

namespace App\Providers;

use App\Support\ProductOptionCatalog;
use App\Support\SiteViewData;
use Illuminate\Support\ServiceProvider;
use View;

class OptionsProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->scoped(SiteViewData::class, fn () => new SiteViewData);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $optionsViews = [
            'about',
            'contacts',
            'policy',
            'policy_accept',
            'components.social-widget',
            'components.mobile-bottom-menu',
            'components.footer-map',
            'components.phone',
            'components.headers.top',
            'components.headers.header-inner',
            'components.footer',
            'components.messanger',
            'components.about-in-main',
        ];

        View::composer($optionsViews, function ($view) {
            $view->with('options', app(SiteViewData::class)->options());
        });

        View::composer(['components.header-category', 'components.footer', 'components.catalog-menu'], function ($view) {
            $view->with('all_cat', app(SiteViewData::class)->mainCategories());
        });

        View::composer('components.catalog-menu', function ($view) {
            $view->with('celebrations', app(SiteViewData::class)->celebrations());
        });

        View::composer('components.tovar-filter', function ($view) {
            $view->with('product_option_types', ProductOptionCatalog::types());
        });
    }
}
